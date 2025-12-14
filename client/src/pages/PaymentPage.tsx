import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { loadStripe } from '@stripe/stripe-js';
import {
  Elements,
  CardElement,
  useStripe,
  useElements,
} from '@stripe/react-stripe-js';
import { CreditCard, Lock, ArrowLeft } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import { apiClient } from '../utils/api';
import Alert from '../components/Alert';

// Initialize Stripe with your publishable key
const stripePromise = loadStripe(import.meta.env.VITE_STRIPE_PUBLISHABLE_KEY || 'pk_test_dummy');

interface RideDetails {
  id: string;
  pickupLocation: { address: string };
  dropoffLocation: { address: string };
  fare: number;
  distance: number;
  duration: number;
}

const PaymentForm: React.FC = () => {
  const { rideId } = useParams<{ rideId: string }>();
  const { user } = useAuth();
  const navigate = useNavigate();
  const stripe = useStripe();
  const elements = useElements();
  
  const [ride, setRide] = useState<RideDetails | null>(null);
  const [isLoading, setIsLoading] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  useEffect(() => {
    fetchRideDetails();
  }, [rideId]);

  const fetchRideDetails = async () => {
    try {
      const response = await apiClient.get(`/rides/${rideId}`);
      if (response.data.success) {
        setRide(response.data.data);
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to load ride details');
    } finally {
      setIsLoading(false);
    }
  };

  const handleCardPayment = async (event: React.FormEvent) => {
    event.preventDefault();
    
    if (!stripe || !elements) {
      return;
    }

    setProcessing(true);
    setError('');

    const cardElement = elements.getElement(CardElement);

    if (!cardElement) {
      setError('Card information is incomplete');
      setProcessing(false);
      return;
    }

    try {
      // Create payment intent on the backend
      const { data: { clientSecret } } = await apiClient.post('/payments/create-intent', {
        rideId,
        amount: Math.round(ride!.fare * 100), // Convert to cents
      });

      // Confirm payment with Stripe
      const { error: stripeError, paymentIntent } = await stripe.confirmCardPayment(
        clientSecret,
        {
          payment_method: {
            card: cardElement,
            billing_details: {
              name: user?.name,
              email: user?.email,
            },
          },
        }
      );

      if (stripeError) {
        setError(stripeError.message || 'Payment failed');
      } else if (paymentIntent?.status === 'succeeded') {
        setSuccess('Payment successful! Processing...');
        
        // Update payment status on the backend
        await apiClient.post('/payments/confirm', {
          rideId,
          paymentIntentId: paymentIntent.id,
        });

        // Redirect to review page
        setTimeout(() => {
          navigate(`/review/${rideId}`);
        }, 2000);
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Payment processing failed');
    } finally {
      setProcessing(false);
    }
  };

  const handleCashPayment = async () => {
    setProcessing(true);
    setError('');

    try {
      await apiClient.post('/payments/cash', { rideId });
      setSuccess('Cash payment recorded! Redirecting...');
      
      setTimeout(() => {
        navigate(`/review/${rideId}`);
      }, 2000);
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to record cash payment');
    } finally {
      setProcessing(false);
    }
  };

  const cardElementOptions = {
    style: {
      base: {
        fontSize: '16px',
        color: '#424770',
        '::placeholder': {
          color: '#aab7c4',
        },
      },
      invalid: {
        color: '#9e2146',
      },
    },
  };

  if (isLoading) {
    return (
      <div className="flex items-center justify-center min-h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
      </div>
    );
  }

  if (!ride) {
    return (
      <div className="text-center py-8">
        <p className="text-gray-600">Ride not found</p>
        <button
          onClick={() => navigate('/')}
          className="btn-primary mt-4"
        >
          Back to Home
        </button>
      </div>
    );
  }

  return (
    <div className="max-w-2xl mx-auto">
      <div className="card">
        <div className="flex items-center gap-4 mb-6">
          <button
            onClick={() => navigate(`/ride-request`)}
            className="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <ArrowLeft size={20} />
          </button>
          <h1 className="text-2xl font-bold text-gray-900">Complete Payment</h1>
        </div>

        <Alert type="error" message={error} show={!!error} />
        <Alert type="success" message={success} show={!!success} />

        {/* Ride Summary */}
        <div className="bg-gray-50 rounded-lg p-6 mb-6">
          <h2 className="text-lg font-semibold text-gray-900 mb-4">Ride Summary</h2>
          <div className="space-y-3">
            <div className="flex justify-between">
              <span className="text-gray-600">From:</span>
              <span className="text-gray-900">{ride.pickupLocation.address}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">To:</span>
              <span className="text-gray-900">{ride.dropoffLocation.address}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Distance:</span>
              <span className="text-gray-900">{ride.distance.toFixed(1)} km</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Duration:</span>
              <span className="text-gray-900">{Math.round(ride.duration)} min</span>
            </div>
            <div className="border-t pt-3 flex justify-between text-lg font-semibold">
              <span>Total Fare:</span>
              <span className="text-primary-600">${ride.fare.toFixed(2)}</span>
            </div>
          </div>
        </div>

        {/* Payment Methods */}
        <div className="space-y-6">
          {/* Card Payment */}
          <div className="border rounded-lg p-6">
            <div className="flex items-center gap-3 mb-4">
              <CreditCard className="text-primary-600" size={24} />
              <h3 className="text-lg font-semibold text-gray-900">Pay with Card</h3>
              <Lock className="text-green-600" size={16} />
            </div>
            
            <form onSubmit={handleCardPayment} className="space-y-4">
              <div className="p-3 border rounded-lg bg-white">
                <CardElement options={cardElementOptions} />
              </div>
              
              <button
                type="submit"
                disabled={!stripe || processing}
                className="w-full btn-primary disabled:opacity-50"
              >
                {processing ? 'Processing...' : `Pay $${ride.fare.toFixed(2)}`}
              </button>
            </form>
            
            <p className="text-xs text-gray-500 mt-2 flex items-center gap-1">
              <Lock size={12} />
              Your payment information is secure and encrypted
            </p>
          </div>

          {/* Divider */}
          <div className="relative">
            <div className="absolute inset-0 flex items-center">
              <div className="w-full border-t border-gray-300" />
            </div>
            <div className="relative flex justify-center text-sm">
              <span className="px-2 bg-white text-gray-500">or</span>
            </div>
          </div>

          {/* Cash Payment */}
          <div className="border rounded-lg p-6">
            <h3 className="text-lg font-semibold text-gray-900 mb-2">Pay with Cash</h3>
            <p className="text-gray-600 mb-4">
              Pay the driver directly in cash when you reach your destination.
            </p>
            <button
              onClick={handleCashPayment}
              disabled={processing}
              className="w-full btn-secondary disabled:opacity-50"
            >
              {processing ? 'Processing...' : 'Pay with Cash'}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

const PaymentPage: React.FC = () => {
  return (
    <Elements stripe={stripePromise}>
      <PaymentForm />
    </Elements>
  );
};

export default PaymentPage;
