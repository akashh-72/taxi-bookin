<?php
/**
 * Payment Controller
 */

namespace Controllers;

class PaymentController extends Controller {
    public function index() {
        // Mock payment data
        $payments = [
            [
                'id' => 1,
                'ride_id' => 1,
                'amount' => 25.50,
                'payment_method' => 'Credit Card',
                'payment_status' => 'completed',
                'transaction_id' => 'txn_123456',
                'created_at' => '2024-01-15 11:16:00'
            ],
            [
                'id' => 2,
                'ride_id' => 2,
                'amount' => 15.75,
                'payment_method' => 'PayPal',
                'payment_status' => 'pending',
                'transaction_id' => 'txn_789012',
                'created_at' => '2024-01-15 15:00:00'
            ]
        ];
        
        return $this->view('payments/index', [
            'payments' => $payments,
            'title' => 'Payments'
        ]);
    }

    public function show($id) {
        // Mock payment data
        $payment = [
            'id' => $id,
            'ride_id' => 1,
            'ride_details' => 'John Doe - 123 Main St to 456 Oak Ave',
            'amount' => 25.50,
            'payment_method' => 'Credit Card',
            'payment_status' => 'completed',
            'transaction_id' => 'txn_123456',
            'created_at' => '2024-01-15 11:16:00',
            'processed_at' => '2024-01-15 11:16:30'
        ];
        
        return $this->view('payments/show', [
            'payment' => $payment,
            'title' => 'Payment Details'
        ]);
    }

    public function create() {
        return $this->view('payments/create', [
            'title' => 'Create Payment'
        ]);
    }

    public function store() {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Payment created successfully!');
        redirect('/payments');
    }

    public function edit($id) {
        return $this->view('payments/edit', [
            'payment_id' => $id,
            'title' => 'Edit Payment'
        ]);
    }

    public function update($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Payment updated successfully!');
        redirect('/payments');
    }

    public function delete($id) {
        if (!csrf_verify($_POST['csrf_token'] ?? '')) {
            return $this->json(['error' => 'Invalid CSRF token'], 400);
        }
        
        flash('success', 'Payment deleted successfully!');
        redirect('/payments');
    }
}