CREATE DATABASE IF NOT EXISTS db_csms;
USE db_csms;

-- 1. Customer Table
CREATE TABLE customer (
    customer_id VARCHAR(20) PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    address TEXT NOT NULL
);

-- 2. Employee Table
CREATE TABLE employee (
    employee_id VARCHAR(20) PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    employee_phone VARCHAR(20) NOT NULL,
    employee_email VARCHAR(100),
    designation VARCHAR(50) NOT NULL
);

-- 3. Shipment Table
CREATE TABLE shipment (
    shipment_id VARCHAR(20) PRIMARY KEY,
    tracking_number VARCHAR(50) NOT NULL UNIQUE,
    sender_id VARCHAR(20) NOT NULL,
    receiver_id VARCHAR(20) NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    shipment_date DATE NOT NULL,
    shipping_fee DECIMAL(10, 2) NOT NULL,
    shipment_status VARCHAR(30) NOT NULL,
    shipment_employee VARCHAR(20) NOT NULL,
    FOREIGN KEY (sender_id) REFERENCES customer(customer_id) ON UPDATE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES customer(customer_id) ON UPDATE CASCADE,
    FOREIGN KEY (shipment_employee) REFERENCES employee(employee_id) ON UPDATE CASCADE
);

-- 4. Shipment Item Table
CREATE TABLE shipment_item (
    item_id VARCHAR(20) PRIMARY KEY,
    item_shipment_id VARCHAR(20) NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    item_description TEXT,
    quantity INT NOT NULL,
    item_weight DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (item_shipment_id) REFERENCES shipment(shipment_id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 5. Payment Table
CREATE TABLE payment (
    payment_id VARCHAR(20) PRIMARY KEY,
    payment_shipment_id VARCHAR(20) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(30) NOT NULL,
    payment_shipping_fee DECIMAL(10, 2) NOT NULL,
    additional_charges DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    discount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(30) NOT NULL,
    FOREIGN KEY (payment_shipment_id) REFERENCES shipment(shipment_id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 6. Delivery Table
CREATE TABLE delivery (
    delivery_id VARCHAR(20) PRIMARY KEY,
    delivery_shipment_id VARCHAR(20) NOT NULL,
    delivery_employee_id VARCHAR(20) NOT NULL,
    delivery_date DATE,
    delivery_status VARCHAR(30) NOT NULL,
    received_by VARCHAR(100),
    FOREIGN KEY (delivery_shipment_id) REFERENCES shipment(shipment_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (delivery_employee_id) REFERENCES employee(employee_id) ON UPDATE CASCADE
);