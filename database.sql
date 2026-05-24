CREATE DATABASE IF NOT EXISTS zest_tours;

USE zest_tours;


CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);


CREATE TABLE office_boys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE entries (

    id INT AUTO_INCREMENT PRIMARY KEY,

    staff_id INT NOT NULL,

    client_name VARCHAR(255) NOT NULL,

    location VARCHAR(255) NOT NULL,

    work_type VARCHAR(100) NOT NULL,

    payment_mode VARCHAR(100) DEFAULT NULL,

    status ENUM(
        'pending',
        'assigned',
        'out',
        'completed'
    ) DEFAULT 'pending',

    assigned_to INT DEFAULT NULL,

    out_time TIME DEFAULT NULL,

    in_time TIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id) REFERENCES staff(id),

    FOREIGN KEY (assigned_to) REFERENCES office_boys(id)
);


INSERT INTO staff (name) VALUES
('Adee'),
('Swapnali'),
('Sachin');
('Sanjay');

INSERT INTO office_boys (name) VALUES
('Rohan'),
('Raj'),
('Vijay'),
('Karan'),
('Rahul');

INSERT INTO entries (
    staff_id,
    client_name,
    location,
    work_type,
    payment_mode,
    status
)

VALUES

(1, 'ABC Company', 'Mumbai', 'Payment', 'Cheque', 'pending'),
(2, 'XYZ Pvt Ltd', 'Pune', 'Delivery', NULL, 'pending'),
(3, 'LMN Corporation', 'Delhi', 'Components', NULL, 'pending'),
(4, 'OPQ Enterprises', 'Bangalore', 'Payment', 'Credit Card', 'pending');