<?php
/**
 * Review Controller
 */

namespace Controllers;

class ReviewController extends Controller {
    public function index() {
        // Mock review data
        $reviews = [
            [
                'id' => 1,
                'ride_id' => 1,
                'reviewer_name' => 'John Doe',
                'reviewed_name' => 'Jane Smith',
                'rating' => 5,
                'comment' => 'Great driver, very professional!',
                'created_at' => '2024-01-15 11:30:00'
            ],
            [
                'id' => 2,
                'ride_id' => 1,
                'reviewer_name' => 'Jane Smith',
                'reviewed_name' => 'John Doe',
                'rating' => 4,
                'comment' => 'Nice passenger, easy to work with.',
                'created_at' => '2024-01-15 12:00:00'
            ]
        ];
        
        return $this->view('reviews/index', [
            'reviews' => $reviews,
            'title' => 'Reviews'
        ]);
    }

    public function show($id) {
        // Mock review data
        $review = [
            'id' => $id,
            'ride_id' => 1,
            'ride_details' => 'John Doe - 123 Main St to 456 Oak Ave',
            'reviewer' => [
                'name' => 'John Doe',
                'email' => 'john@example.com'
            ],
            'reviewed' => [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com'
            ],
            'rating' => 5,
            'comment' => 'Great driver, very professional!',
            'created_at' => '2024-01-15 11:30:00'
        ];
        
        return $this->view('reviews/show', [
            'review' => $review,
            'title' => 'Review Details'
        ]);
    }

    public function create() {
        return $this->view('reviews/create', [
            'title' => 'Create Review'
        ]);
    }

    public function store() {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Review created successfully!');
        redirect('/reviews');
    }

    public function edit($id) {
        return $this->view('reviews/edit', [
            'review_id' => $id,
            'title' => 'Edit Review'
        ]);
    }

    public function update($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Review updated successfully!');
        redirect('/reviews');
    }

    public function delete($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Review deleted successfully!');
        redirect('/reviews');
    }
}