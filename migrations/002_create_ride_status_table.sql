-- Create ride_status table
CREATE TABLE IF NOT EXISTS ride_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status_name (status_name)
) ENGINE=InnoDB;

-- Insert default ride status values
INSERT IGNORE INTO ride_status (status_name, description) VALUES 
('pending', 'Ride has been requested but not yet assigned'),
('confirmed', 'Ride has been confirmed with a driver'),
('in_progress', 'Ride is currently in progress'),
('completed', 'Ride has been completed successfully'),
('cancelled', 'Ride has been cancelled'),
('no_show', 'Customer did not show up for the ride');