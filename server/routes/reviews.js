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

// Create a new review
router.post('/', authenticateToken, (req, res) => {
  try {
    const { rideId, reviewerId, revieweeId, rating, comment, reviewerRole } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Validation
    if (!rideId || !revieweeId || !rating || !reviewerRole) {
      return res.status(400).json({
        success: false,
        message: 'Ride ID, reviewee ID, rating, and reviewer role are required'
      });
    }

    if (rating < 1 || rating > 5) {
      return res.status(400).json({
        success: false,
        message: 'Rating must be between 1 and 5'
      });
    }

    if (!['passenger', 'driver'].includes(reviewerRole)) {
      return res.status(400).json({
        success: false,
        message: 'Reviewer role must be passenger or driver'
      });
    }

    // Verify the user is the reviewer
    if (reviewerId !== userId) {
      return res.status(403).json({
        success: false,
        message: 'Not authorized to create this review'
      });
    }

    // Check if ride exists and user is involved
    db.get(
      'SELECT * FROM rides WHERE id = ? AND (passenger_id = ? OR driver_id = ?)',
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
            message: 'Ride not found or user not involved'
          });
        }

        // Check if user has already reviewed this ride
        db.get(
          'SELECT id FROM reviews WHERE ride_id = ? AND reviewer_id = ?',
          [rideId, userId],
          (err, existingReview) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Database error'
              });
            }

            if (existingReview) {
              return res.status(409).json({
                success: false,
                message: 'You have already reviewed this ride'
              });
            }

            // Create the review
            db.run(
              'INSERT INTO reviews (ride_id, reviewer_id, reviewee_id, rating, comment, reviewer_role) VALUES (?, ?, ?, ?, ?, ?)',
              [rideId, reviewerId, revieweeId, rating, comment || '', reviewerRole],
              function(err) {
                if (err) {
                  return res.status(500).json({
                    success: false,
                    message: 'Failed to create review'
                  });
                }

                const reviewId = this.lastID;

                // Get the created review with user details
                db.get(
                  `SELECT r.*, 
                          reviewer.name as reviewer_name, reviewer.role as reviewer_role,
                          reviewee.name as reviewee_name, reviewee.role as reviewee_role
                   FROM reviews r
                   JOIN users reviewer ON r.reviewer_id = reviewer.id
                   JOIN users reviewee ON r.reviewee_id = reviewee.id
                   WHERE r.id = ?`,
                  [reviewId],
                  (err, review) => {
                    if (err) {
                      return res.status(500).json({
                        success: false,
                        message: 'Failed to fetch review details'
                      });
                    }

                    // Update reviewee's average rating
                    db.all(
                      'SELECT rating FROM reviews WHERE reviewee_id = ?',
                      [revieweeId],
                      (err, ratings) => {
                        if (!err && ratings.length > 0) {
                          const averageRating = ratings.reduce((sum, r) => sum + r.rating, 0) / ratings.length;
                          
                          db.run(
                            'UPDATE users SET rating = ? WHERE id = ?',
                            [averageRating, revieweeId]
                          );
                        }

                        res.status(201).json({
                          success: true,
                          data: {
                            id: review.id,
                            rideId: review.ride_id,
                            reviewerId: review.reviewer_id,
                            revieweeId: review.reviewee_id,
                            rating: review.rating,
                            comment: review.comment,
                            reviewerRole: review.reviewer_role,
                            createdAt: review.created_at,
                            reviewer: {
                              name: review.reviewer_name,
                              role: review.reviewer_role
                            },
                            reviewee: {
                              name: review.reviewee_name,
                              role: review.reviewee_role
                            }
                          },
                          message: 'Review created successfully'
                        });
                      }
                    );
                  }
                );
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

// Get reviews for a user
router.get('/user', authenticateToken, (req, res) => {
  try {
    const userId = req.user.userId;
    const db = req.app.locals.db;

    db.all(
      `SELECT r.*, 
              reviewer.name as reviewer_name, reviewer.role as reviewer_role
       FROM reviews r
       JOIN users reviewer ON r.reviewer_id = reviewer.id
       WHERE r.reviewee_id = ?
       ORDER BY r.created_at DESC`,
      [userId],
      (err, reviews) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        const formattedReviews = reviews.map(review => ({
          id: review.id,
          rating: review.rating,
          comment: review.comment,
          createdAt: review.created_at,
          reviewer: {
            name: review.reviewer_name,
            role: review.reviewer_role
          }
        }));

        res.json({
          success: true,
          data: formattedReviews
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

// Get review for a specific ride and user
router.get('/ride/:rideId/user/:userId', authenticateToken, (req, res) => {
  try {
    const { rideId, userId } = req.params;
    const currentUserId = req.user.userId;
    const db = req.app.locals.db;

    // Check if current user can view this review (must be involved in the ride)
    db.get(
      'SELECT id FROM rides WHERE id = ? AND (passenger_id = ? OR driver_id = ?)',
      [rideId, currentUserId, currentUserId],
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

        // Get the review
        db.get(
          `SELECT r.*, 
                  reviewer.name as reviewer_name, reviewer.role as reviewer_role
           FROM reviews r
           JOIN users reviewer ON r.reviewer_id = reviewer.id
           WHERE r.ride_id = ? AND r.reviewer_id = ?`,
          [rideId, userId],
          (err, review) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Database error'
              });
            }

            if (!review) {
              return res.status(404).json({
                success: false,
                message: 'Review not found'
              });
            }

            res.json({
              success: true,
              data: {
                id: review.id,
                rideId: review.ride_id,
                reviewerId: review.reviewer_id,
                revieweeId: review.reviewee_id,
                rating: review.rating,
                comment: review.comment,
                reviewerRole: review.reviewer_role,
                createdAt: review.created_at,
                reviewer: {
                  name: review.reviewer_name,
                  role: review.reviewer_role
                }
              }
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

// Update a review
router.put('/:reviewId', authenticateToken, (req, res) => {
  try {
    const { reviewId } = req.params;
    const { rating, comment } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    if (!rating || rating < 1 || rating > 5) {
      return res.status(400).json({
        success: false,
        message: 'Valid rating is required (1-5)'
      });
    }

    // Check if user owns this review
    db.get('SELECT * FROM reviews WHERE id = ? AND reviewer_id = ?', [reviewId, userId], (err, review) => {
      if (err) {
        return res.status(500).json({
          success: false,
          message: 'Database error'
        });
      }

      if (!review) {
        return res.status(404).json({
          success: false,
          message: 'Review not found or not owned by user'
        });
      }

      // Update the review
      db.run(
        'UPDATE reviews SET rating = ?, comment = ? WHERE id = ?',
        [rating, comment || '', reviewId],
        function(err) {
          if (err) {
            return res.status(500).json({
              success: false,
              message: 'Failed to update review'
            });
          }

          // Recalculate average rating for reviewee
          db.all(
            'SELECT rating FROM reviews WHERE reviewee_id = ?',
            [review.reviewee_id],
            (err, ratings) => {
              if (!err && ratings.length > 0) {
                const averageRating = ratings.reduce((sum, r) => sum + r.rating, 0) / ratings.length;
                
                db.run(
                  'UPDATE users SET rating = ? WHERE id = ?',
                  [averageRating, review.reviewee_id]
                );
              }

              res.json({
                success: true,
                message: 'Review updated successfully'
              });
            }
          );
        }
      );
    });
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Delete a review
router.delete('/:reviewId', authenticateToken, (req, res) => {
  try {
    const { reviewId } = req.params;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Check if user owns this review
    db.get('SELECT * FROM reviews WHERE id = ? AND reviewer_id = ?', [reviewId, userId], (err, review) => {
      if (err) {
        return res.status(500).json({
          success: false,
          message: 'Database error'
        });
      }

      if (!review) {
        return res.status(404).json({
          success: false,
          message: 'Review not found or not owned by user'
        });
      }

      // Delete the review
      db.run('DELETE FROM reviews WHERE id = ?', [reviewId], function(err) {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Failed to delete review'
          });
        }

        // Recalculate average rating for reviewee
        db.all(
          'SELECT rating FROM reviews WHERE reviewee_id = ?',
          [review.reviewee_id],
          (err, ratings) => {
            if (!err && ratings.length > 0) {
              const averageRating = ratings.reduce((sum, r) => sum + r.rating, 0) / ratings.length;
              
              db.run(
                'UPDATE users SET rating = ? WHERE id = ?',
                [averageRating, review.reviewee_id]
              );
            } else if (!err) {
              // No reviews left, set rating to 0
              db.run(
                'UPDATE users SET rating = 0 WHERE id = ?',
                [review.reviewee_id]
              );
            }

            res.json({
              success: true,
              message: 'Review deleted successfully'
            });
          }
        );
      });
    });
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

module.exports = router;
