const express = require('express');
const jwt = require('jsonwebtoken');
const stripe = require('stripe')(process.env.STRIPE_SECRET_KEY || 'sk_test_dummy');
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

// Create payment intent for card payments
router.post('/create-intent', authenticateToken, async (req, res) => {
  try {
    const { rideId, amount } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    if (!rideId || !amount) {
      return res.status(400).json({
        success: false,
        message: 'Ride ID and amount are required'
      });
    }

    // Verify the ride belongs to this user
    db.get(
      'SELECT * FROM rides WHERE id = ? AND passenger_id = ?',
      [rideId, userId],
      async (err, ride) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        if (!ride) {
          return res.status(404).json({
            success: false,
            message: 'Ride not found'
          });
        }

        try {
          // Create Stripe payment intent
          const paymentIntent = await stripe.paymentIntents.create({
            amount: Math.round(amount), // amount in cents
            currency: 'usd',
            automatic_payment_methods: {
              enabled: true,
            },
            metadata: {
              rideId: rideId.toString(),
              userId: userId.toString(),
            },
          });

          // Store payment record in database
          db.run(
            'INSERT INTO payments (ride_id, user_id, amount, stripe_payment_intent_id, payment_method) VALUES (?, ?, ?, ?, ?)',
            [rideId, userId, amount / 100, paymentIntent.id, 'card'],
            function(err) {
              if (err) {
                return res.status(500).json({
                  success: false,
                  message: 'Failed to create payment record'
                });
              }

              res.json({
                success: true,
                data: {
                  clientSecret: paymentIntent.client_secret,
                  paymentIntentId: paymentIntent.id
                }
              });
            }
          );
        } catch (stripeError) {
          res.status(500).json({
            success: false,
            message: 'Payment processing failed',
            error: stripeError.message
          });
        }
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Confirm payment and update ride status
router.post('/confirm', authenticateToken, async (req, res) => {
  try {
    const { rideId, paymentIntentId } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    if (!rideId || !paymentIntentId) {
      return res.status(400).json({
        success: false,
        message: 'Ride ID and payment intent ID are required'
      });
    }

    try {
      // Verify payment with Stripe
      const paymentIntent = await stripe.paymentIntents.retrieve(paymentIntentId);

      if (paymentIntent.status === 'succeeded') {
        // Update payment record
        db.run(
          'UPDATE payments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE stripe_payment_intent_id = ? AND ride_id = ?',
          ['succeeded', paymentIntentId, rideId],
          function(err) {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Failed to update payment record'
              });
            }

            // Update ride payment status
            db.run(
              'UPDATE rides SET payment_status = ? WHERE id = ?',
              ['completed', rideId],
              function(err) {
                if (err) {
                  return res.status(500).json({
                    success: false,
                    message: 'Failed to update ride payment status'
                  });
                }

                res.json({
                  success: true,
                  message: 'Payment confirmed successfully'
                });
              }
            );
          }
        );
      } else {
        res.status(400).json({
          success: false,
          message: 'Payment not completed',
          status: paymentIntent.status
        });
      }
    } catch (stripeError) {
      res.status(500).json({
        success: false,
        message: 'Payment verification failed',
        error: stripeError.message
      });
    }
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Handle cash payments
router.post('/cash', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    if (!rideId) {
      return res.status(400).json({
        success: false,
        message: 'Ride ID is required'
      });
    }

    // Verify the ride belongs to this user
    db.get(
      'SELECT * FROM rides WHERE id = ? AND passenger_id = ?',
      [rideId, userId],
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
            message: 'Ride not found'
          });
        }

        if (ride.payment_method !== 'cash') {
          return res.status(400).json({
            success: false,
            message: 'This ride is not set up for cash payment'
          });
        }

        // Create payment record for cash
        db.run(
          'INSERT INTO payments (ride_id, user_id, amount, payment_method, status) VALUES (?, ?, ?, ?, ?)',
          [rideId, userId, ride.fare, 'cash', 'succeeded'],
          function(err) {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Failed to create payment record'
              });
            }

            // Update ride payment status
            db.run(
              'UPDATE rides SET payment_status = ? WHERE id = ?',
              ['completed', rideId],
              function(err) {
                if (err) {
                  return res.status(500).json({
                    success: false,
                    message: 'Failed to update ride payment status'
                  });
                }

                res.json({
                  success: true,
                  message: 'Cash payment recorded successfully'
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

// Get payment details for a ride
router.get('/ride/:rideId', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.params;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    db.get(
      `SELECT p.*, r.fare, r.payment_method, r.payment_status 
       FROM payments p
       JOIN rides r ON p.ride_id = r.id
       WHERE p.ride_id = ? AND p.user_id = ?`,
      [rideId, userId],
      (err, payment) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        if (!payment) {
          return res.status(404).json({
            success: false,
            message: 'Payment not found'
          });
        }

        res.json({
          success: true,
          data: {
            id: payment.id,
            rideId: payment.ride_id,
            amount: payment.amount,
            currency: payment.currency,
            status: payment.status,
            paymentMethod: payment.payment_method,
            stripePaymentIntentId: payment.stripe_payment_intent_id,
            createdAt: payment.created_at,
            updatedAt: payment.updated_at
          }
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

// Webhook endpoint for Stripe events (for production)
router.post('/webhook', express.raw({type: 'application/json'}), (req, res) => {
  const sig = req.headers['stripe-signature'];
  const endpointSecret = process.env.STRIPE_WEBHOOK_SECRET;

  let event;

  try {
    event = stripe.webhooks.constructEvent(req.body, sig, endpointSecret);
  } catch (err) {
    console.log(`Webhook signature verification failed.`, err.message);
    return res.status(400).send(`Webhook Error: ${err.message}`);
  }

  // Handle the event
  switch (event.type) {
    case 'payment_intent.succeeded':
      const paymentIntent = event.data.object;
      console.log('Payment succeeded:', paymentIntent.id);
      
      // Update payment status in database
      const db = req.app.locals.db;
      db.run(
        'UPDATE payments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE stripe_payment_intent_id = ?',
        ['succeeded', paymentIntent.id]
      );
      
      // Update ride payment status
      if (paymentIntent.metadata.rideId) {
        db.run(
          'UPDATE rides SET payment_status = ? WHERE id = ?',
          ['completed', paymentIntent.metadata.rideId]
        );
      }
      break;
    
    case 'payment_intent.payment_failed':
      const failedPayment = event.data.object;
      console.log('Payment failed:', failedPayment.id);
      
      // Update payment status in database
      const failedDb = req.app.locals.db;
      failedDb.run(
        'UPDATE payments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE stripe_payment_intent_id = ?',
        ['failed', failedPayment.id]
      );
      break;
    
    default:
      console.log(`Unhandled event type ${event.type}`);
  }

  res.json({received: true});
});

module.exports = router;
