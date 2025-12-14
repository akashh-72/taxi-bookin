const express = require('express');
const jwt = require('jsonwebtoken');
const router = express.Router();

// Middleware to authenticate token
const authenticateToken = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1];

  if (!token) {
    return res.status(401).json({
      success: false,
      message: 'Access token required'
    });
  }

  jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key', (err, user) => {
    if (err) {
      return res.status(403).json({
        success: false,
        message: 'Invalid or expired token'
      });
    }
    req.user = user;
    next();
  });
};

// Get user profile
router.get('/profile', authenticateToken, (req, res) => {
  try {
    const userId = req.user.userId;
    const db = req.app.locals.db;

    db.get(
      'SELECT id, email, name, phone, role, avatar, rating, total_rides, created_at FROM users WHERE id = ?',
      [userId],
      (err, user) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        if (!user) {
          return res.status(404).json({
            success: false,
            message: 'User not found'
          });
        }

        res.json({
          success: true,
          data: user
        });
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Update user profile
router.put('/profile', authenticateToken, (req, res) => {
  try {
    const userId = req.user.userId;
    const { name, phone, avatar } = req.body;
    const db = req.app.locals.db;

    const updates = [];
    const values = [];

    if (name) {
      updates.push('name = ?');
      values.push(name);
    }

    if (phone) {
      updates.push('phone = ?');
      values.push(phone);
    }

    if (avatar) {
      updates.push('avatar = ?');
      values.push(avatar);
    }

    if (updates.length === 0) {
      return res.status(400).json({
        success: false,
        message: 'No valid fields to update'
      });
    }

    values.push(userId);

    db.run(
      `UPDATE users SET ${updates.join(', ')} WHERE id = ?`,
      values,
      function(err) {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Failed to update profile'
          });
        }

        if (this.changes === 0) {
          return res.status(404).json({
            success: false,
            message: 'User not found'
          });
        }

        // Get updated user data
        db.get(
          'SELECT id, email, name, phone, role, avatar, rating, total_rides, created_at FROM users WHERE id = ?',
          [userId],
          (err, user) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Failed to fetch updated user data'
              });
            }

            res.json({
              success: true,
              data: user,
              message: 'Profile updated successfully'
            });
          }
        );
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Get user statistics
router.get('/stats', authenticateToken, (req, res) => {
  try {
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Get ride statistics
    db.all(
      `SELECT 
        COUNT(*) as total_rides,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_rides,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_rides
       FROM rides 
       WHERE passenger_id = ? OR driver_id = ?`,
      [userId, userId],
      (err, rideStats) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        const stats = rideStats[0] || { total_rides: 0, completed_rides: 0, cancelled_rides: 0 };

        // Get review statistics
        db.get(
          'SELECT COUNT(*) as total_reviews FROM reviews WHERE reviewee_id = ?',
          [userId],
          (err, reviewStats) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Database error'
              });
            }

            // Get user's average rating
            db.get(
              'SELECT rating FROM users WHERE id = ?',
              [userId],
              (err, user) => {
                if (err) {
                  return res.status(500).json({
                    success: false,
                    message: 'Database error'
                  });
                }

                res.json({
                  success: true,
                  data: {
                    totalRides: stats.total_rides || 0,
                    completedRides: stats.completed_rides || 0,
                    cancelledRides: stats.cancelled_rides || 0,
                    totalReviews: reviewStats.total_reviews || 0,
                    averageRating: user?.rating || 0
                  }
                });
              }
            );
          }
        );
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Get available drivers (for passengers to see)
router.get('/drivers', authenticateToken, (req, res) => {
  try {
    const db = req.app.locals.db;

    db.all(
      'SELECT id, name, rating, total_rides FROM users WHERE role = ? AND rating >= ? ORDER BY rating DESC LIMIT 20',
      ['driver', 4.0],
      (err, drivers) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        res.json({
          success: true,
          data: drivers
        });
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Get driver details for a specific ride
router.get('/driver/:rideId', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.params;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Check if user is involved in this ride
    db.get(
      'SELECT driver_id FROM rides WHERE id = ? AND (passenger_id = ? OR driver_id = ?)',
      [rideId, userId, userId],
      (err, ride) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        if (!ride) {
          return res.status(404).json({
            success: false,
            message: 'Ride not found or access denied'
          });
        }

        if (!ride.driver_id) {
          return res.status(404).json({
            success: false,
            message: 'No driver assigned to this ride'
          });
        }

        // Get driver details
        db.get(
          'SELECT id, name, phone, rating, total_rides FROM users WHERE id = ?',
          [ride.driver_id],
          (err, driver) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Database error'
              });
            }

            if (!driver) {
              return res.status(404).json({
                success: false,
                message: 'Driver not found'
              });
            }

            res.json({
              success: true,
              data: driver
            });
          }
        );
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

module.exports = router;
