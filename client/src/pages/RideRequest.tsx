import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import * as yup from 'yup';
import { MapPin, CreditCard, DollarSign } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import { apiClient } from '../utils/api';
import Alert from '../components/Alert';

const schema = yup.object({
  pickupLocation: yup.string().required('Pickup location is required'),
  dropoffLocation: yup.string().required('Destination is required'),
  paymentMethod: yup.string().oneOf(['card', 'cash']).required('Payment method is required'),
});

type FormData = yup.InferType<typeof schema>;

const RideRequest: React.FC = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');
  const [fareEstimate, setFareEstimate] = useState<number | null>(null);

  const {
    register,
    handleSubmit,
    watch,
    formState: { errors },
  } = useForm<FormData>({
    resolver: yupResolver(schema),
  });

  const selectedPaymentMethod = watch('paymentMethod');

  // Mock fare calculation (in a real app, this would be done by the backend)
  const calculateFare = (pickup: string, dropoff: string) => {
    if (pickup && dropoff) {
      // Simple mock calculation - in reality this would use distance API
      const baseFare = 5.00;
      const distance = Math.random() * 10 + 1; // 1-11 km mock
      const fare = baseFare + (distance * 1.5);
      setFareEstimate(parseFloat(fare.toFixed(2)));
    }
  };

  const onSubmit = async (data: FormData) => {
    setIsLoading(true);
    setError('');

    try {
      const response = await apiClient.post('/rides', {
        ...data,
        passengerId: user?.id,
      });

      if (response.data.success) {
        const ride = response.data.data;
        
        if (data.paymentMethod === 'card') {
          navigate(`/payment/${ride.id}`);
        } else {
          // For cash payments, ride is confirmed immediately
          navigate(`/review/${ride.id}`);
        }
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to request ride. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  React.useEffect(() => {
    const subscription = watch((value, { name }) => {
      if (name === 'pickupLocation' || name === 'dropoffLocation') {
        calculateFare(value.pickupLocation || '', value.dropoffLocation || '');
      }
    });
    return () => subscription.unsubscribe();
  }, [watch]);

  return (
    <div className="max-w-2xl mx-auto">
      <div className="card">
        <h1 className="text-2xl font-bold text-gray-900 mb-6">Request a Ride</h1>

        <Alert type="error" message={error} show={!!error} />

        <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
          <div>
            <label htmlFor="pickupLocation" className="block text-sm font-medium text-gray-700 mb-2">
              <MapPin className="inline w-4 h-4 mr-1" />
              Pickup Location
            </label>
            <input
              {...register('pickupLocation')}
              type="text"
              className={`input-field ${errors.pickupLocation ? 'border-red-500' : ''}`}
              placeholder="Enter pickup address"
            />
            {errors.pickupLocation && (
              <p className="mt-1 text-sm text-red-600">{errors.pickupLocation.message}</p>
            )}
          </div>

          <div>
            <label htmlFor="dropoffLocation" className="block text-sm font-medium text-gray-700 mb-2">
              <MapPin className="inline w-4 h-4 mr-1" />
              Destination
            </label>
            <input
              {...register('dropoffLocation')}
              type="text"
              className={`input-field ${errors.dropoffLocation ? 'border-red-500' : ''}`}
              placeholder="Enter destination address"
            />
            {errors.dropoffLocation && (
              <p className="mt-1 text-sm text-red-600">{errors.dropoffLocation.message}</p>
            )}
          </div>

          {fareEstimate && (
            <div className="bg-primary-50 p-4 rounded-lg">
              <h3 className="text-lg font-semibold text-primary-900 mb-2">Estimated Fare</h3>
              <p className="text-2xl font-bold text-primary-600">${fareEstimate.toFixed(2)}</p>
              <p className="text-sm text-primary-700">Final fare may vary based on traffic and route</p>
            </div>
          )}

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-3">
              Payment Method
            </label>
            <div className="grid grid-cols-2 gap-4">
              <label className="relative">
                <input
                  {...register('paymentMethod')}
                  type="radio"
                  value="card"
                  className="sr-only"
                />
                <div className={`border-2 rounded-lg p-4 cursor-pointer transition-all ${
                  selectedPaymentMethod === 'card'
                    ? 'border-primary-600 bg-primary-50'
                    : 'border-gray-300 hover:border-gray-400'
                }`}>
                  <CreditCard className="w-8 h-8 text-primary-600 mx-auto mb-2" />
                  <p className="text-center font-medium">Card</p>
                  <p className="text-sm text-gray-600 text-center">Pay with card</p>
                </div>
              </label>

              <label className="relative">
                <input
                  {...register('paymentMethod')}
                  type="radio"
                  value="cash"
                  className="sr-only"
                />
                <div className={`border-2 rounded-lg p-4 cursor-pointer transition-all ${
                  selectedPaymentMethod === 'cash'
                    ? 'border-primary-600 bg-primary-50'
                    : 'border-gray-300 hover:border-gray-400'
                }`}>
                  <DollarSign className="w-8 h-8 text-primary-600 mx-auto mb-2" />
                  <p className="text-center font-medium">Cash</p>
                  <p className="text-sm text-gray-600 text-center">Pay driver directly</p>
                </div>
              </label>
            </div>
            {errors.paymentMethod && (
              <p className="mt-1 text-sm text-red-600">{errors.paymentMethod.message}</p>
            )}
          </div>

          <div className="flex gap-4">
            <button
              type="button"
              onClick={() => navigate('/')}
              className="btn-secondary flex-1"
            >
              Cancel
            </button>
            <button
              type="submit"
              disabled={isLoading || !selectedPaymentMethod}
              className="btn-primary flex-1"
            >
              {isLoading ? 'Requesting...' : 'Request Ride'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

export default RideRequest;
