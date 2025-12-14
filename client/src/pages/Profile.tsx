import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { Star, Car, Clock, MapPin, Edit, Camera, ArrowLeft } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import { apiClient } from '../utils/api';
import Alert from '../components/Alert';

interface RideHistory {
  id: string;
  pickupLocation: { address: string };
  dropoffLocation: { address: string };
  fare: number;
  status: string;
  createdAt: string;
  completedAt?: string;
  driver?: {
    name: string;
    rating: number;
  };
  passenger?: {
    name: string;
    rating: number;
  };
}

interface UserReview {
  id: string;
  rating: number;
  comment: string;
  createdAt: string;
  reviewer: {
    name: string;
    role: string;
  };
}

interface ProfileStats {
  totalRides: number;
  averageRating: number;
  totalReviews: number;
  completedRides: number;
  cancelledRides: number;
}

const Profile: React.FC = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  
  const [rides, setRides] = useState<RideHistory[]>([]);
  const [reviews, setReviews] = useState<UserReview[]>([]);
  const [stats, setStats] = useState<ProfileStats | null>(null);
  const [activeTab, setActiveTab] = useState<'rides' | 'reviews'>('rides');
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetchProfileData();
  }, []);

  const fetchProfileData = async () => {
    try {
      setIsLoading(true);
      
      // Fetch rides and reviews in parallel
      const [ridesResponse, reviewsResponse, statsResponse] = await Promise.all([
        apiClient.get('/rides/user/history'),
        apiClient.get('/reviews/user'),
        apiClient.get('/users/stats'),
      ]);

      if (ridesResponse.data.success) {
        setRides(ridesResponse.data.data);
      }

      if (reviewsResponse.data.success) {
        setReviews(reviewsResponse.data.data);
      }

      if (statsResponse.data.success) {
        setStats(statsResponse.data.data);
      }
    } catch (error: any) {
      setError(error.response?.data?.message || 'Failed to load profile data');
    } finally {
      setIsLoading(false);
    }
  };

  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });
  };

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'completed':
        return 'text-green-600 bg-green-50';
      case 'cancelled':
        return 'text-red-600 bg-red-50';
      case 'in_progress':
        return 'text-blue-600 bg-blue-50';
      default:
        return 'text-gray-600 bg-gray-50';
    }
  };

  const renderStars = (rating: number, size: 'sm' | 'md' = 'sm') => {
    const starSize = size === 'sm' ? 'w-4 h-4' : 'w-5 h-5';
    return (
      <div className="flex">
        {Array.from({ length: 5 }, (_, index) => (
          <Star
            key={index}
            className={`${starSize} ${
              index < rating ? 'text-yellow-400' : 'text-gray-300'
            }`}
            fill={index < rating ? 'currentColor' : 'none'}
          />
        ))}
      </div>
    );
  };

  if (isLoading) {
    return (
      <div className="flex items-center justify-center min-h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
      </div>
    );
  }

  return (
    <div className="max-w-4xl mx-auto space-y-6">
      {/* Back Button */}
      <button
        onClick={() => navigate('/')}
        className="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors"
      >
        <ArrowLeft size={20} />
        Back to Home
      </button>

      <Alert type="error" message={error} show={!!error} />

      {/* Profile Header */}
      <div className="card">
        <div className="flex flex-col md:flex-row items-center gap-6">
          <div className="relative">
            <div className="w-24 h-24 bg-primary-600 rounded-full flex items-center justify-center text-white text-3xl font-bold">
              {user?.name.charAt(0).toUpperCase()}
            </div>
            <button className="absolute -bottom-2 -right-2 bg-white border-2 border-gray-200 rounded-full p-2 hover:bg-gray-50 transition-colors">
              <Camera size={16} />
            </button>
          </div>

          <div className="text-center md:text-left flex-1">
            <h1 className="text-2xl font-bold text-gray-900 mb-1">{user?.name}</h1>
            <p className="text-gray-600 mb-2">{user?.email}</p>
            <p className="text-sm text-gray-500 mb-3 capitalize">{user?.role}</p>
            
            {stats && (
              <div className="flex flex-wrap justify-center md:justify-start gap-6">
                <div className="text-center">
                  <div className="text-2xl font-bold text-primary-600">{stats.totalRides}</div>
                  <div className="text-sm text-gray-600">Total Rides</div>
                </div>
                <div className="text-center">
                  <div className="text-2xl font-bold text-primary-600">{stats.averageRating.toFixed(1)}</div>
                  <div className="text-sm text-gray-600">Average Rating</div>
                </div>
                <div className="text-center">
                  <div className="text-2xl font-bold text-primary-600">{stats.totalReviews}</div>
                  <div className="text-sm text-gray-600">Reviews</div>
                </div>
              </div>
            )}
          </div>

          <button className="btn-secondary flex items-center gap-2">
            <Edit size={16} />
            Edit Profile
          </button>
        </div>
      </div>

      {/* Tab Navigation */}
      <div className="bg-white rounded-lg shadow-sm border">
        <div className="flex">
          <button
            onClick={() => setActiveTab('rides')}
            className={`flex-1 py-3 px-4 text-center font-medium transition-colors ${
              activeTab === 'rides'
                ? 'bg-primary-50 text-primary-600 border-b-2 border-primary-600'
                : 'text-gray-600 hover:text-gray-900'
            }`}
          >
            <Car className="inline w-4 h-4 mr-2" />
            Ride History ({rides.length})
          </button>
          <button
            onClick={() => setActiveTab('reviews')}
            className={`flex-1 py-3 px-4 text-center font-medium transition-colors ${
              activeTab === 'reviews'
                ? 'bg-primary-50 text-primary-600 border-b-2 border-primary-600'
                : 'text-gray-600 hover:text-gray-900'
            }`}
          >
            <Star className="inline w-4 h-4 mr-2" />
            Reviews ({reviews.length})
          </button>
        </div>
      </div>

      {/* Content */}
      <div className="card">
        {activeTab === 'rides' ? (
          <div className="space-y-4">
            {rides.length === 0 ? (
              <div className="text-center py-8">
                <Car className="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <p className="text-gray-600">No ride history yet</p>
                {user?.role === 'passenger' && (
                  <button
                    onClick={() => navigate('/request-ride')}
                    className="btn-primary mt-4"
                  >
                    Request Your First Ride
                  </button>
                )}
              </div>
            ) : (
              rides.map((ride) => (
                <div key={ride.id} className="border rounded-lg p-4 hover:shadow-md transition-shadow">
                  <div className="flex justify-between items-start mb-3">
                    <div className="flex-1">
                      <div className="flex items-center gap-2 mb-2">
                        <MapPin size={16} className="text-gray-400" />
                        <span className="text-sm font-medium text-gray-900">
                          {ride.pickupLocation.address}
                        </span>
                      </div>
                      <div className="flex items-center gap-2 mb-3">
                        <MapPin size={16} className="text-gray-400" />
                        <span className="text-sm text-gray-600">
                          {ride.dropoffLocation.address}
                        </span>
                      </div>
                      <div className="flex items-center gap-4 text-sm text-gray-600">
                        <div className="flex items-center gap-1">
                          <Clock size={14} />
                          {formatDate(ride.createdAt)}
                        </div>
                        {ride.completedAt && (
                          <div className="text-xs">
                            Completed: {formatDate(ride.completedAt)}
                          </div>
                        )}
                      </div>
                    </div>

                    <div className="text-right">
                      <div className="text-lg font-semibold text-gray-900 mb-1">
                        ${ride.fare.toFixed(2)}
                      </div>
                      <span className={`inline-block px-2 py-1 text-xs font-medium rounded-full ${getStatusColor(ride.status)}`}>
                        {ride.status.replace('_', ' ').toUpperCase()}
                      </span>
                    </div>
                  </div>

                  {/* Person involved in the ride */}
                  {(ride.driver || ride.passenger) && (
                    <div className="pt-3 border-t flex justify-between items-center">
                      <div>
                        <p className="text-sm text-gray-600">
                          {user?.role === 'passenger' ? 'Driver:' : 'Passenger:'}
                        </p>
                        <div className="flex items-center gap-2">
                          <span className="font-medium">
                            {user?.role === 'passenger' ? ride.driver?.name : ride.passenger?.name}
                          </span>
                          {renderStars(user?.role === 'passenger' ? ride.driver?.rating || 0 : ride.passenger?.rating || 0)}
                          <span className="text-sm text-gray-600">
                            ({(user?.role === 'passenger' ? ride.driver?.rating || 0 : ride.passenger?.rating || 0).toFixed(1)})
                          </span>
                        </div>
                      </div>
                      
                      <div className="flex gap-2">
                        {ride.status === 'completed' && (
                          <button
                            onClick={() => navigate(`/review/${ride.id}`)}
                            className="text-xs btn-secondary px-3 py-1"
                          >
                            {user?.role === 'passenger' ? 'Rate Driver' : 'Rate Passenger'}
                          </button>
                        )}
                        <button
                          onClick={() => navigate(`/payment/${ride.id}`)}
                          className="text-xs btn-primary px-3 py-1"
                        >
                          Receipt
                        </button>
                      </div>
                    </div>
                  )}
                </div>
              ))
            )}
          </div>
        ) : (
          <div className="space-y-4">
            {reviews.length === 0 ? (
              <div className="text-center py-8">
                <Star className="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <p className="text-gray-600">No reviews yet</p>
                <p className="text-sm text-gray-500 mt-1">Complete a ride to start receiving reviews</p>
              </div>
            ) : (
              reviews.map((review) => (
                <div key={review.id} className="border rounded-lg p-4">
                  <div className="flex justify-between items-start mb-3">
                    <div>
                      <div className="flex items-center gap-2 mb-1">
                        <span className="font-medium text-gray-900">
                          {review.reviewer.name}
                        </span>
                        <span className="text-sm text-gray-500 capitalize">
                          ({review.reviewer.role})
                        </span>
                      </div>
                      <div className="flex items-center gap-1">
                        {renderStars(review.rating)}
                        <span className="text-sm text-gray-600 ml-2">
                          {review.rating}/5
                        </span>
                      </div>
                    </div>
                    <div className="text-sm text-gray-500">
                      {formatDate(review.createdAt)}
                    </div>
                  </div>
                  
                  {review.comment && (
                    <p className="text-gray-700 text-sm bg-gray-50 rounded-lg p-3">
                      "{review.comment}"
                    </p>
                  )}
                </div>
              ))
            )}
          </div>
        )}
      </div>

      {/* Rating Distribution */}
      {stats && stats.totalReviews > 0 && (
        <div className="card">
          <h2 className="text-lg font-semibold text-gray-900 mb-4">Rating Distribution</h2>
          <div className="space-y-2">
            {Array.from({ length: 5 }, (_, index) => {
              const starValue = 5 - index;
              const count = reviews.filter(r => r.rating === starValue).length;
              const percentage = stats.totalReviews > 0 ? (count / stats.totalReviews) * 100 : 0;
              
              return (
                <div key={starValue} className="flex items-center gap-3">
                  <div className="flex items-center gap-1 w-20">
                    <span className="text-sm text-gray-600">{starValue}</span>
                    <Star className="w-4 h-4 text-yellow-400" fill="currentColor" />
                  </div>
                  <div className="flex-1 bg-gray-200 rounded-full h-2">
                    <div
                      className="bg-yellow-400 h-2 rounded-full transition-all duration-300"
                      style={{ width: `${percentage}%` }}
                    />
                  </div>
                  <span className="text-sm text-gray-600 w-8">{count}</span>
                </div>
              );
            })}
          </div>
        </div>
      )}
    </div>
  );
};

export default Profile;
