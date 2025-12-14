# Ride Sharing App - Payments & Reviews UI MVP

A full-stack ride sharing application with integrated payment processing (Stripe) and review system for both passengers and drivers.

## Features

### Core Functionality
- **User Authentication**: Register and login system with JWT tokens
- **Role-based Access**: Separate interfaces for passengers and drivers
- **Ride Management**: Request, accept, track, and complete rides
- **Payment Processing**: Integrated Stripe checkout with card and cash payment options
- **Review System**: Bidirectional rating system (passenger ↔ driver)
- **Responsive Design**: Mobile-first UI with Tailwind CSS

### Payment Features
- Stripe Elements integration for secure card payments
- Mock Stripe Checkout-style flow
- Payment intent creation and confirmation
- Cash payment fallback
- Payment status tracking
- Receipt generation

### Review Features
- 5-star rating system with comments
- Post-ride review submission
- Average rating calculation
- Review display on profile pages
- Review editing and deletion
- Rating distribution visualization

### UI/UX Features
- **Responsive Navigation**: Collapsible mobile menu
- **Form Validation**: Client-side validation with react-hook-form and Yup
- **Loading States**: Spinner components during API calls
- **Error Handling**: Comprehensive error messages and alerts
- **Accessibility**: ARIA labels and semantic HTML
- **Animations**: Smooth transitions and feedback

## Tech Stack

### Frontend
- **React 18** with TypeScript
- **Vite** for build tooling
- **React Router** for navigation
- **Tailwind CSS** for styling
- **React Hook Form** for form management
- **Stripe Elements** for payment processing
- **Lucide React** for icons
- **Axios** for API calls

### Backend
- **Node.js** with Express
- **SQLite** database with sqlite3
- **JWT** for authentication
- **bcryptjs** for password hashing
- **Stripe** SDK for payments
- **CORS** for cross-origin requests

## Project Structure

```
/home/engine/project
├── client/                 # React frontend
│   ├── src/
│   │   ├── components/     # Reusable UI components
│   │   ├── pages/          # Page components
│   │   ├── context/        # React context providers
│   │   ├── hooks/          # Custom hooks
│   │   ├── utils/          # Utility functions
│   │   └── types/          # TypeScript type definitions
│   ├── package.json
│   └── vite.config.ts
├── server/                 # Express backend
│   ├── routes/             # API route handlers
│   ├── middleware/         # Custom middleware
│   ├── config/             # Configuration files
│   ├── utils/              # Utility functions
│   ├── index.js            # Main server file
│   └── package.json
├── .env                    # Environment variables
└── README.md
```

## Setup Instructions

### Prerequisites
- Node.js (v16 or higher)
- npm or yarn
- Stripe account (for payment processing)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ride-sharing-app
   ```

2. **Install dependencies**
   ```bash
   npm run install-all
   ```

3. **Set up environment variables**
   ```bash
   cp .env.example .env
   ```
   Update the `.env` file with your Stripe API keys:
   ```
   STRIPE_PUBLISHABLE_KEY=pk_test_your_key_here
   STRIPE_SECRET_KEY=sk_test_your_key_here
   VITE_STRIPE_PUBLISHABLE_KEY=pk_test_your_key_here
   ```

4. **Start the development servers**
   ```bash
   npm run dev
   ```
   This will start both the client (port 3000) and server (port 5000).

### Stripe Setup

1. Create a [Stripe account](https://stripe.com)
2. Get your test API keys from the Stripe Dashboard
3. Replace the dummy keys in `.env` with your actual test keys
4. For production, set up webhooks to handle payment events

## API Endpoints

### Authentication
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `GET /api/auth/me` - Get current user

### Rides
- `POST /api/rides` - Create ride request
- `GET /api/rides/:rideId` - Get ride details
- `GET /api/rides/user/history` - Get user's ride history
- `PATCH /api/rides/:rideId/status` - Update ride status
- `POST /api/rides/:rideId/accept` - Accept ride (driver only)

### Payments
- `POST /api/payments/create-intent` - Create Stripe payment intent
- `POST /api/payments/confirm` - Confirm payment
- `POST /api/payments/cash` - Record cash payment
- `GET /api/payments/ride/:rideId` - Get payment details

### Reviews
- `POST /api/reviews` - Create review
- `GET /api/reviews/user` - Get user's received reviews
- `GET /api/reviews/ride/:rideId/user/:userId` - Get specific review
- `PUT /api/reviews/:reviewId` - Update review
- `DELETE /api/reviews/:reviewId` - Delete review

### Users
- `GET /api/users/profile` - Get user profile
- `PUT /api/users/profile` - Update user profile
- `GET /api/users/stats` - Get user statistics
- `GET /api/users/drivers` - Get available drivers

## Database Schema

### Users
- `id`, `email`, `password`, `name`, `phone`, `role`, `avatar`, `rating`, `total_rides`, `created_at`

### Rides
- `id`, `passenger_id`, `driver_id`, `pickup_lat`, `pickup_lng`, `pickup_address`, `dropoff_lat`, `dropoff_lng`, `dropoff_address`, `status`, `fare`, `distance`, `duration`, `payment_method`, `payment_status`, `created_at`, `completed_at`

### Payments
- `id`, `ride_id`, `user_id`, `amount`, `currency`, `status`, `stripe_payment_intent_id`, `payment_method`, `created_at`, `updated_at`

### Reviews
- `id`, `ride_id`, `reviewer_id`, `reviewee_id`, `rating`, `comment`, `reviewer_role`, `created_at`

## Usage Flow

### Passenger Flow
1. Register/login as passenger
2. Request ride with pickup/dropoff locations
3. Choose payment method (card/cash)
4. For card payments: Complete Stripe checkout
5. Complete ride
6. Submit review for driver

### Driver Flow
1. Register/login as driver
2. Accept ride requests
3. Complete ride
4. Submit review for passenger

## Features Implemented

### ✅ Payment Integration
- Stripe Elements for secure card payments
- Payment intent creation and confirmation
- Cash payment fallback option
- Payment status tracking
- Receipt confirmation UI

### ✅ Review System
- Bidirectional rating (1-5 stars)
- Comment system with character limits
- Average rating calculation
- Review display on profiles
- Edit/delete functionality

### ✅ Responsive UI
- Mobile-first design with Tailwind CSS
- Collapsible navigation menu
- Flex/Grid layouts
- Loading states and animations
- Form validation feedback

### ✅ Client-side Validation
- React Hook Form integration
- Yup schema validation
- Real-time validation feedback
- Error message display

### ✅ Production Ready Features
- Environment configuration
- Error handling and logging
- Database indexing
- Security best practices
- Modular code architecture

## Development

The application is set up for easy development with hot reload, API proxy configuration, and comprehensive error handling.

For production deployment, ensure you:
1. Set proper environment variables
2. Configure Stripe webhooks
3. Set up proper database migrations
4. Implement rate limiting
5. Add monitoring and logging

## License

MIT License - feel free to use this code for your own projects.
