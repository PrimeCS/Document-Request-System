DROP DATABASE IF EXISTS ebarangay_db;
CREATE DATABASE ebarangay_db CHARACTER SET utf8mb4;
USE ebarangay_db;

CREATE TABLE users (
    user_id         INT AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(50)  NOT NULL,
    last_name       VARCHAR(50)  NOT NULL,
    birthdate       DATE         NULL,
    address         VARCHAR(255) NULL,
    purok           VARCHAR(50)  NULL,
    mobile_number   VARCHAR(20)  NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    role            ENUM('resident','clerk','captain','admin') NOT NULL DEFAULT 'resident',
    id_photo        VARCHAR(255) NULL,
    is_verified     TINYINT(1)   NOT NULL DEFAULT 0,
    is_active       TINYINT(1)   NOT NULL DEFAULT 1,
    failed_attempts INT          NOT NULL DEFAULT 0,
    locked_until    DATETIME     NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE document_types (
    type_id        INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100) NOT NULL,
    fee            DECIMAL(8,2) NOT NULL DEFAULT 0,
    required_files VARCHAR(255) NOT NULL,
    is_active      TINYINT(1)   NOT NULL DEFAULT 1
);

CREATE TABLE requests (
    request_id      INT AUTO_INCREMENT PRIMARY KEY,
    reference_no    VARCHAR(30)  NOT NULL UNIQUE,
    resident_id     INT          NOT NULL,
    type_id         INT          NOT NULL,
    purpose         VARCHAR(255) NOT NULL,
    file_path       VARCHAR(255) NULL,
    status          ENUM('Pending','Returned','For Approval','Approved','Rejected','Ready for Release','Released')
                    NOT NULL DEFAULT 'Pending',
    remark          VARCHAR(255) NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (resident_id) REFERENCES users(user_id),
    FOREIGN KEY (type_id) REFERENCES document_types(type_id)
);

CREATE TABLE request_status_log (
    log_id      INT AUTO_INCREMENT PRIMARY KEY,
    request_id  INT      NOT NULL,
    status      VARCHAR(30) NOT NULL,
    changed_by  INT      NULL,
    changed_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(request_id),
    FOREIGN KEY (changed_by) REFERENCES users(user_id)
);

CREATE TABLE payments (
    payment_id  INT AUTO_INCREMENT PRIMARY KEY,
    request_id  INT UNIQUE NOT NULL,
    amount      DECIMAL(8,2) NOT NULL,
    or_number   VARCHAR(50)  NOT NULL,
    recorded_by INT NULL,
    recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(request_id),
    FOREIGN KEY (recorded_by) REFERENCES users(user_id)
);

CREATE TABLE audit_log (
    log_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NULL,
    action     VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

INSERT INTO document_types (name, fee, required_files) VALUES
    ('Barangay Clearance', 50.00, 'Valid ID'),
    ('Certificate of Residency', 50.00, 'Valid ID, Proof of Address'),
    ('Certificate of Indigency', 0.00, 'Valid ID');

-- No default admin row here on purpose: register a resident account
-- through register.php (so you get a real password hash), then in
-- phpMyAdmin change that one row's `role` column to 'admin'.
