-- Create rides table
CREATE TABLE IF NOT EXISTS rides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    driver_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    pickup_address TEXT NOT NULL,
    destination_address TEXT NOT NULL,
    pickup_latitude DECIMAL(10, 8),
    pickup_longitude DECIMAL(11, 8),
    destination_latitude DECIMAL(10, 8),
    destination_longitude DECIMAL(11, 8),
    scheduled_at DATETIME NOT NULL,
    started_at DATETIME,
    completed_at DATETIME,
    actual_distance DECIMAL(8, 2), -- in kilometers
    estimated_distance DECIMAL(8, 2), -- in kilometers
    estimated_duration INT, -- in minutes
    actual_duration INT, -- in minutes
    base_fare DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    distance_fare DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    time_fare DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    surge_multiplier DECIMAL(3, 2) NOT NULL DEFAULT 1.00,
    total_fare DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    commission_rate DECIMAL(5, 4) NOT NULL DEFAULT 0.2000, -- 20% commission
    driver_earnings DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    ride_status_id INT NOT NULL DEFAULT 1,
    cancellation_reason TEXT,
    special_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE RESTRICT,
    FOREIGN KEY (ride_status_id) REFERENCES ride_status(id) ON DELETE RESTRICT,
    INDEX idx_customer_id (customer_id),
    INDEX idx_driver_id (driver_id),
    INDEX idx_vehicle_id (vehicle_id),
    INDEX idx_ride_status_id (ride_status_id),
    INDEX idx_scheduled_at (scheduled_at),
    INDEX idx_created_at (created_at),
    INDEX idx_total_fare (total_fare)
) ENGINE=InnoDB;