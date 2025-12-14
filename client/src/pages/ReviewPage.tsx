import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import * as yup from 'yup';
import { Star, ArrowLeft, CheckCircle } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import { apiClient } from '../utils/api';
import Alert from '../components/Alert';

const schema = yup.object({
  rating: yup.number().min(1, 'Please select a rating').max(5, 'Rating cannot exceed 5 stars').required('Rating is required'),
  comment: yup.string().max(500, 'Comment cannot exceed 500 characters'),
});

type FormData = yup.InferType<typeof schema>;

interface RideDetails {
  id: string;
  driverId?: string;
  passengerId: string;
  pickupLocation: { address: string };
  dropoffLocation: { address: string };
  fare: number;
  completedAt: string;
  driver?: {
    id: string;
    name: string;
    rating: number;
    avatar?: string;
  };
  passenger?: {
    id: string;
    name: string;
    rating: number;
    avatar?: string;
  };
}

const ReviewPage: React.FC = () => {
  const { rideId } = useParams<{ rideId: string }>();
  const { user } = useAuth();
  const navigate = useNavigate();
  
  const [ride, setRide] = useState<RideDetails | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState(false);
  const [existingReview, setExistingReview] = useState<any>(null);

  const {
    register,
    handleSubmit,
    setValue,
    watch,
    formState: { errors },
  } = useForm<FormData>({
    resolver: yupResolver(schema),
  });

  const watchedRating = watch('rating');

  useEffect(() => {
    fetchRideDetails();
  }, [rideId]);

  const fetchRideDetails = async () => {
    try {
      const response = await apiClient.get(`/rides/${rideId}`);
      if (response.data.success) {
        setRide(response.data.data);
        
        // Check if user has already submitted a review
        const reviewResponse = await apiClient.get(`/reviews/ride/${rideId}/user/${user?.id}`);
        if (reviewResponse.data.success && reviewResponse.data.data) {
          setExistingReview(reviewResponse.data.data);
          setValue('rating', reviewResponse.data.data.rating);
          setValue('comment', reviewResponse.data.data.comment);
        }
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to load ride details');
    } finally {
      setIsLoading(false);
    }
  };

  const onSubmit = async (data: FormData) => {
    if (!ride || !user) return;

    setIsSubmitting(true);
    setError('');

    try {
      const revieweeId = user.role === 'passenger' ? ride.driver?.id : ride.passenger?.id;
      
      if (!revieweeId) {
        throw new Error('Unable to identify the person to review');
      }

      const reviewData = {
        rideId: ride.id,
        reviewerId: user.id,
        revieweeId,
        rating: data.rating,
        comment: data.comment,
        reviewerRole: user.role,
      };

      const response = await apiClient.post('/reviews', reviewData);

      if (response.data.success) {
        setSuccess(true);
        setTimeout(() => {
          navigate('/profile');
        }, 3000);
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to submit review');
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleRatingClick = (rating: number) => {
    setValue('rating', rating);
  };

  const renderStars = () => {
    return Array.from({ length: 5 }, (_, index) => {
      const starValue = index + 1;
      const isActive = starValue <= (watchedRating || 0);
      
      return (
        <button
          key={starValue}
          type="button"
          onClick={() => handleRatingClick(starValue)}
          className={`transition-colors ${
            isActive ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-200'
          }`}
        >
          <Star size={32} fill={isActive ? 'currentColor' : 'none'} />
        </button>
      );
    });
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

  if (success) {
    return (
      <div className="max-w-md mx-auto text-center">
        <div className="card">
          <CheckCircle className="w-16 h-16 text-green-600 mx-auto mb-4" />
          <h2 className="text-2xl font-bold text-gray-900 mb-2">Review Submitted!</h2>
          <p className="text-gray-600 mb-4">
            Thank you for your feedback. It helps us maintain quality service.
          </p>
          <p className="text-sm text-gray-500">Redirecting to your profile...</p>
        </div>
      </div>
    );
  }

  const isPassengerReviewingDriver = user?.role === 'passenger';
  const personToReview = isPassengerReviewingDriver ? ride.driver : ride.passenger;

  return (
    <div className="max-w-2xl mx-auto">
      <div className="card">
        <div className="flex items-center gap-4 mb-6">
          <button
            onClick={() => navigate('/profile')}
            className="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <ArrowLeft size={20} />
          </button>
          <h1 className="text-2xl font-bold text-gray-900">
            {existingReview ? 'Edit Your Review' : 'Rate Your Ride'}
          </h1>
        </div>

        <Alert type="error" message={error} show={!!error} />

        {/* Ride Summary */}
        <div className="bg-gray-50 rounded-lg p-6 mb-6">
          <h2 className="text-lg font-semibold text-gray-900 mb-4">Ride Details</h2>
          <div className="space-y-2">
            <div className="flex justify-between text-sm">
              <span className="text-gray-600">From:</span>
              <span className="text-gray-900">{ride.pickupLocation.address}</span>
            </div>
            <div className="flex justify-between text-sm">
              <span className="text-gray-600">To:</span>
              <span className="text-gray-900">{ride.dropoffLocation.address}</span>
            </div>
            <div className="flex justify-between text-sm">
              <span className="text-gray-600">Fare:</span>
              <span className="text-gray-900">${ride.fare.toFixed(2)}</span>
            </div>
            <div className="flex justify-between text-sm">
              <span className="text-gray-600">Date:</span>
              <span className="text-gray-900">
                {new Date(ride.completedAt).toLocaleDateString()}
              </span>
            </div>
          </div>
        </div>

        {/* Person Being Reviewed */}
        {personToReview && (
          <div className="flex items-center gap-4 mb-6 p-4 border rounded-lg">
            <div className="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white font-semibold">
              {personToReview.name.charAt(0).toUpperCase()}
            </div>
            <div>
              <h3 className="font-semibold text-gray-900">{personToReview.name}</h3>
              <div className="flex items-center gap-1">
                <Star className="w-4 h-4 text-yellow-400" fill="currentColor" />
                <span className="text-sm text-gray-600">{personToReview.rating.toFixed(1)}</span>
                <span className="text-sm text-gray-500">
                  ({isPassengerReviewingDriver ? 'Driver' : 'Passenger'})
                </span>
              </div>
            </div>
          </div>
        )}

        {/* Review Form */}
        {existingReview ? (
          <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-3">
                Your Rating
              </label>
              <div className="flex gap-2">
                {renderStars()}
              </div>
              {errors.rating && (
                <p className="mt-1 text-sm text-red-600">{errors.rating.message}</p>
              )}
            </div>

            <div>
              <label htmlFor="comment" className="block text-sm font-medium text-gray-700 mb-2">
                Additional Comments (Optional)
              </label>
              <textarea
                {...register('comment')}
                rows={4}
                className={`input-field ${errors.comment ? 'border-red-500' : ''}`}
                placeholder="Share details about your experience..."
                maxLength={500}
              />
              {errors.comment && (
                <p className="mt-1 text-sm text-red-600">{errors.comment.message}</p>
              )}
            </div>

            <div className="flex gap-4">
              <button
                type="button"
                onClick={() => navigate('/profile')}
                className="btn-secondary flex-1"
              >
                Cancel
              </button>
              <button
                type="submit"
                disabled={isSubmitting}
                className="btn-primary flex-1"
              >
                {isSubmitting ? 'Updating...' : 'Update Review'}
              </button>
            </div>
          </form>
        ) : (
          <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-3">
                How would you rate your {isPassengerReviewingDriver ? 'driver' : 'passenger'}?
              </label>
              <div className="flex gap-2">
                {renderStars()}
              </div>
              {errors.rating && (
                <p className="mt-1 text-sm text-red-600">{errors.rating.message}</p>
              )}
              {watchedRating && (
                <p className="mt-1 text-sm text-gray-600">
                  {watchedRating} out of 5 stars
                </p>
              )}
            </div>

            <div>
              <label htmlFor="comment" className="block text-sm font-medium text-gray-700 mb-2">
                Tell us more about your experience (Optional)
              </label>
              <textarea
                {...register('comment')}
                rows={4}
                className={`input-field ${errors.comment ? 'border-red-500' : ''}`}
                placeholder="What made your ride great? Any suggestions for improvement?"
                maxLength={500}
              />
              <div className="flex justify-between mt-1">
                {errors.comment && (
                  <p className="text-sm text-red-600">{errors.comment.message}</p>
                )}
                <p className="text-sm text-gray-500 ml-auto">
                  {watch('comment')?.length || 0}/500 characters
                </p>
              </div>
            </div>

            <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <p className="text-sm text-blue-800">
                <strong>Tips for helpful reviews:</strong>
              </p>
              <ul className="text-sm text-blue-700 mt-2 space-y-1">
                <li>• Be specific about the service quality</li>
                <li>• Mention punctuality and professionalism</li>
                <li>• Share what went well or could be improved</li>
              </ul>
            </div>

            <div className="flex gap-4">
              <button
                type="button"
                onClick={() => navigate('/profile')}
                className="btn-secondary flex-1"
              >
                Skip for Now
              </button>
              <button
                type="submit"
                disabled={isSubmitting || !watchedRating}
                className="btn-primary flex-1"
              >
                {isSubmitting ? 'Submitting...' : 'Submit Review'}
              </button>
            </div>
          </form>
        )}
      </div>
    </div>
  );
};

export default ReviewPage;
