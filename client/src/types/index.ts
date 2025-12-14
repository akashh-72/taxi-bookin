export interface User {
  id: string;
  email: string;
  name: string;
  phone: string;
  role: 'passenger' | 'driver';
  avatar?: string;
  rating: number;
  totalRides: number;
  createdAt: string;
}

export interface Ride {
  id: string;
  passengerId: string;
  driverId?: string;
  pickupLocation: Location;
  dropoffLocation: Location;
  status: 'requested' | 'accepted' | 'in_progress' | 'completed' | 'cancelled';
  fare: number;
  distance: number;
  duration: number;
  paymentMethod: 'card' | 'cash';
  paymentStatus: 'pending' | 'completed' | 'failed';
  createdAt: string;
  completedAt?: string;
}

export interface Location {
  lat: number;
  lng: number;
  address: string;
}

export interface Payment {
  id: string;
  rideId: string;
  userId: string;
  amount: number;
  currency: string;
  status: 'pending' | 'processing' | 'succeeded' | 'failed';
  stripePaymentIntentId?: string;
  paymentMethod: 'card' | 'cash';
  createdAt: string;
  updatedAt: string;
}

export interface Review {
  id: string;
  rideId: string;
  reviewerId: string;
  revieweeId: string;
  rating: number;
  comment: string;
  reviewerRole: 'passenger' | 'driver';
  createdAt: string;
}

export interface AuthContextType {
  user: User | null;
  login: (email: string, password: string) => Promise<void>;
  register: (userData: RegisterData) => Promise<void>;
  logout: () => void;
  isLoading: boolean;
}

export interface RegisterData {
  email: string;
  password: string;
  name: string;
  phone: string;
  role: 'passenger' | 'driver';
}

export interface PaymentFormData {
  cardNumber: string;
  expiryDate: string;
  cvv: string;
  nameOnCard: string;
}

export interface ReviewFormData {
  rating: number;
  comment: string;
}

export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  error?: string;
  message?: string;
}
