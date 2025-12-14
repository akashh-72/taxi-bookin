import React, { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Menu, X, User, Car, LogOut } from 'lucide-react';
import { useAuth } from '../context/AuthContext';

const Navbar: React.FC = () => {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const { user, logout } = useAuth();
  const location = useLocation();

  const isActive = (path: string) => {
    return location.pathname === path;
  };

  const handleLogout = () => {
    logout();
    setIsMenuOpen(false);
  };

  return (
    <nav className="bg-white shadow-lg">
      <div className="container mx-auto px-4">
        <div className="flex justify-between items-center py-4">
          {/* Logo */}
          <Link to="/" className="text-2xl font-bold text-primary-600">
            RideShare
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden md:flex items-center space-x-8">
            {user ? (
              <>
                <Link
                  to="/"
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Home
                </Link>
                {user.role === 'passenger' && (
                  <Link
                    to="/request-ride"
                    className={`text-gray-600 hover:text-primary-600 transition-colors ${
                      isActive('/request-ride') ? 'text-primary-600 font-medium' : ''
                    }`}
                  >
                    Request Ride
                  </Link>
                )}
                <Link
                  to="/profile"
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/profile') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Profile
                </Link>
                <button
                  onClick={handleLogout}
                  className="text-gray-600 hover:text-primary-600 transition-colors flex items-center gap-1"
                >
                  <LogOut size={16} />
                  Logout
                </button>
              </>
            ) : (
              <>
                <Link
                  to="/login"
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/login') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Login
                </Link>
                <Link
                  to="/register"
                  className="btn-primary"
                >
                  Sign Up
                </Link>
              </>
            )}
          </div>

          {/* Mobile menu button */}
          <div className="md:hidden">
            <button
              onClick={() => setIsMenuOpen(!isMenuOpen)}
              className="text-gray-600 hover:text-primary-600"
            >
              {isMenuOpen ? <X size={24} /> : <Menu size={24} />}
            </button>
          </div>
        </div>

        {/* Mobile Navigation */}
        {isMenuOpen && (
          <div className="md:hidden py-4 border-t">
            {user ? (
              <div className="flex flex-col space-y-4">
                <Link
                  to="/"
                  onClick={() => setIsMenuOpen(false)}
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Home
                </Link>
                {user.role === 'passenger' && (
                  <Link
                    to="/request-ride"
                    onClick={() => setIsMenuOpen(false)}
                    className={`text-gray-600 hover:text-primary-600 transition-colors ${
                      isActive('/request-ride') ? 'text-primary-600 font-medium' : ''
                    }`}
                  >
                    Request Ride
                  </Link>
                )}
                <Link
                  to="/profile"
                  onClick={() => setIsMenuOpen(false)}
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/profile') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Profile
                </Link>
                <button
                  onClick={handleLogout}
                  className="text-gray-600 hover:text-primary-600 transition-colors flex items-center gap-1 text-left"
                >
                  <LogOut size={16} />
                  Logout
                </button>
              </div>
            ) : (
              <div className="flex flex-col space-y-4">
                <Link
                  to="/login"
                  onClick={() => setIsMenuOpen(false)}
                  className={`text-gray-600 hover:text-primary-600 transition-colors ${
                    isActive('/login') ? 'text-primary-600 font-medium' : ''
                  }`}
                >
                  Login
                </Link>
                <Link
                  to="/register"
                  onClick={() => setIsMenuOpen(false)}
                  className="btn-primary text-center"
                >
                  Sign Up
                </Link>
              </div>
            )}
          </div>
        )}
      </div>
    </nav>
  );
};

export default Navbar;
