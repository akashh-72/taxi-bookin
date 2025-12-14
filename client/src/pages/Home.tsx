import React from 'react';
import { Link } from 'react-router-dom';
import { Car, Users, Star, Shield } from 'lucide-react';
import { useAuth } from '../context/AuthContext';

const Home: React.FC = () => {
  const { user } = useAuth();

  return (
    <div className="space-y-12">
      {/* Hero Section */}
      <section className="text-center py-12">
        <h1 className="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
          Your ride,{' '}
          <span className="text-primary-600">on demand</span>
        </h1>
        <p className="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
          Request a ride or become a driver. Safe, reliable, and affordable transportation for everyone.
        </p>
        {!user ? (
          <div className="space-x-4">
            <Link to="/register" className="btn-primary text-lg px-8 py-3">
              Get Started
            </Link>
            <Link to="/login" className="btn-secondary text-lg px-8 py-3">
              Sign In
            </Link>
          </div>
        ) : (
          <div className="space-x-4">
            {user.role === 'passenger' ? (
              <Link to="/request-ride" className="btn-primary text-lg px-8 py-3">
                Request a Ride
              </Link>
            ) : (
              <Link to="/profile" className="btn-primary text-lg px-8 py-3">
                View Profile
              </Link>
            )}
          </div>
        )}
      </section>

      {/* Features Section */}
      <section className="grid grid-cols-1 md:grid-cols-3 gap-8 py-12">
        <div className="text-center p-6">
          <div className="inline-flex items-center justify-center w-16 h-16 bg-primary-100 text-primary-600 rounded-full mb-4">
            <Car size={32} />
          </div>
          <h3 className="text-xl font-semibold text-gray-900 mb-2">Fast & Reliable</h3>
          <p className="text-gray-600">
            Get picked up in minutes by nearby drivers. Real-time tracking and updates.
          </p>
        </div>

        <div className="text-center p-6">
          <div className="inline-flex items-center justify-center w-16 h-16 bg-primary-100 text-primary-600 rounded-full mb-4">
            <Shield size={32} />
          </div>
          <h3 className="text-xl font-semibold text-gray-900 mb-2">Safe & Secure</h3>
          <p className="text-gray-600">
            All drivers are verified and background-checked. Secure payments and 24/7 support.
          </p>
        </div>

        <div className="text-center p-6">
          <div className="inline-flex items-center justify-center w-16 h-16 bg-primary-100 text-primary-600 rounded-full mb-4">
            <Star size={32} />
          </div>
          <h3 className="text-xl font-semibold text-gray-900 mb-2">Highly Rated</h3>
          <p className="text-gray-600">
            Rate your experience and read reviews from other riders. Quality service guaranteed.
          </p>
        </div>
      </section>

      {/* How It Works Section */}
      <section className="bg-white rounded-lg shadow-md p-8">
        <h2 className="text-3xl font-bold text-center text-gray-900 mb-8">How It Works</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <h3 className="text-xl font-semibold text-gray-900 mb-4">For Passengers</h3>
            <ul className="space-y-3">
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                <span>Enter your pickup and destination locations</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">2</div>
                <span>Choose your preferred payment method</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">3</div>
                <span>Track your driver in real-time</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">4</div>
                <span>Rate and review your experience</span>
              </li>
            </ul>
          </div>

          <div>
            <h3 className="text-xl font-semibold text-gray-900 mb-4">For Drivers</h3>
            <ul className="space-y-3">
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                <span>Complete driver verification process</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">2</div>
                <span>Accept ride requests in your area</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">3</div>
                <span>Navigate using integrated GPS</span>
              </li>
              <li className="flex items-start gap-3">
                <div className="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-sm font-medium">4</div>
                <span>Earn money and build your rating</span>
              </li>
            </ul>
          </div>
        </div>
      </section>

      {/* Stats Section */}
      <section className="grid grid-cols-2 md:grid-cols-4 gap-8 text-center py-12">
        <div>
          <div className="text-3xl font-bold text-primary-600 mb-2">10K+</div>
          <div className="text-gray-600">Active Drivers</div>
        </div>
        <div>
          <div className="text-3xl font-bold text-primary-600 mb-2">50K+</div>
          <div className="text-gray-600">Happy Riders</div>
        </div>
        <div>
          <div className="text-3xl font-bold text-primary-600 mb-2">100K+</div>
          <div className="text-gray-600">Completed Rides</div>
        </div>
        <div>
          <div className="text-3xl font-bold text-primary-600 mb-2">4.9</div>
          <div className="text-gray-600">Average Rating</div>
        </div>
      </section>
    </div>
  );
};

export default Home;
