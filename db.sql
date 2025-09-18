-- Step 1: Create the Database
CREATE DATABASE UHMS;
USE UHMS;

-- Step 2: Create the User Table
CREATE TABLE users (
    UID INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,             -- Unique Email
    phone_number VARCHAR(15),
    address TEXT,
    about TEXT,
    password VARCHAR(255) NOT NULL,                 -- For secure storage (hashed)
    isAdmin BOOLEAN DEFAULT FALSE,                  -- Admin status
    display_picture MEDIUMTEXT                      -- Base64 image string
);

-- Step 3: Create the Halls Table
CREATE TABLE halls (
    HID INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key
    hall_name VARCHAR(100) NOT NULL,
    about_hall TEXT,
    seat_capacity INT NOT NULL,                     -- Seat Capacity
    cost_of_hall DECIMAL(10, 2) NOT NULL,           -- Cost of hall per booking
    obligatory_fee DECIMAL(10, 2) DEFAULT 0.00,     -- Optional obligatory fee
    caution_fee DECIMAL(10, 2) DEFAULT 0.00         -- Optional caution fee
);

-- Step 4: Create the Booking Table
CREATE TABLE bookings (
    booking_id CHAR(8) PRIMARY KEY,                 -- Primary Key: Fixed 8 chars
    UID INT,                                        -- Secondary Key from users table
    HID INT NOT NULL,                               -- Secondary Key from halls table
    booker_name VARCHAR(100) NOT NULL,              -- Name of the booker
    phone VARCHAR(15),
    email VARCHAR(100),
    address TEXT,
    event_name VARCHAR(150) NOT NULL,              -- Event Name
    event_description TEXT,
    start_date DATE NOT NULL,                      -- Event Start Date
    end_date DATE DEFAULT NULL,                    -- Optional End Date
    time_of_event TIME NOT NULL,                   -- Time of event
    facilities_required TEXT,                      -- List of facilities
    approval_status BOOLEAN DEFAULT FALSE,         -- Approval status (pending by default)
    payment_status BOOLEAN DEFAULT FALSE,          -- Payment status (unpaid by default)
    FOREIGN KEY (UID) REFERENCES users(UID) ON DELETE SET NULL,  -- Nullable foreign key
    FOREIGN KEY (HID) REFERENCES halls(HID) ON DELETE CASCADE    -- Mandatory foreign key
);
