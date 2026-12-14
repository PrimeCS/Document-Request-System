-- ============================================================
-- e-Barangay sample data
-- Run AFTER sql/schema.sql.  All names and emails are fictional.
-- Every account uses the password:  Password1
-- ============================================================
USE ebarangay_db;

-- ---------- Users ----------
INSERT INTO users (first_name, last_name, birthdate, address, purok, mobile_number, email, username, password_hash, role, is_verified) VALUES
('Juan', 'Dela Cruz', NULL, NULL, NULL, NULL, 'juan@example.com', 'juan', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 1),
('Maria', 'Santos', '1990-05-12', 'Block 4 Lot 7', 'Purok 2', '09171234567', 'maria@example.com', 'maria', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 1),
('Pedro', 'Reyes', '1985-11-03', 'Block 1 Lot 3', 'Purok 1', '09181234567', 'pedro@example.com', 'pedro', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 0),
('Liza', 'Garcia', '1998-02-27', 'Block 2 Lot 9', 'Purok 3', '09191234567', 'liza@example.com', 'liza', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 1),
('Mark', 'Villanueva', '1982-09-15', 'Block 6 Lot 1', 'Purok 4', '09201234567', 'mark@example.com', 'mark', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 1),
('Grace', 'Ramos', '2001-07-30', 'Block 3 Lot 5', 'Purok 2', '09211234567', 'grace@example.com', 'grace', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'resident', 1),
('Carla', 'Mendoza', NULL, NULL, NULL, NULL, 'clerk@example.com', 'clerk', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'clerk', 1),
('Ramon', 'Bautista', NULL, NULL, NULL, NULL, 'captain@example.com', 'captain', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'captain', 1),
('Ana', 'Lopez', NULL, NULL, NULL, NULL, 'admin@example.com', 'admin', '$2y$10$2Kfpx/Gdowb4ZCbPDfnKueBEKQtgIFrWqmUN10NEK42J4BfIgLFzK', 'admin', 1);

-- ---------- Requests ----------
INSERT INTO requests (reference_no, resident_id, type_id, purpose, status, remark, created_at) VALUES
('REQ-20261208-0412', (SELECT user_id FROM users WHERE username='juan'), 1, 'Employment requirement', 'Pending', NULL, '2026-12-08 09:15:00'),
('REQ-20261209-1190', (SELECT user_id FROM users WHERE username='juan'), 2, 'Bank account opening', 'For Approval', NULL, '2026-12-09 10:40:00'),
('REQ-20261210-2231', (SELECT user_id FROM users WHERE username='juan'), 3, 'Scholarship application', 'Approved', NULL, '2026-12-10 14:02:00'),
('REQ-20261209-3340', (SELECT user_id FROM users WHERE username='maria'), 1, 'Travel abroad', 'Returned', 'Please attach a clearer copy of your valid ID.', '2026-12-09 16:20:00'),
('REQ-20261212-5521', (SELECT user_id FROM users WHERE username='maria'), 2, 'School enrollment', 'Pending', NULL, '2026-12-12 11:05:00'),
('REQ-20261203-0875', (SELECT user_id FROM users WHERE username='liza'), 1, 'Job application', 'Ready for Release', NULL, '2026-12-03 08:30:00'),
('REQ-20261202-7710', (SELECT user_id FROM users WHERE username='liza'), 3, 'Medical assistance', 'Released', NULL, '2026-12-02 13:45:00'),
('REQ-20261201-0098', (SELECT user_id FROM users WHERE username='mark'), 2, 'Business permit requirement', 'Released', NULL, '2026-12-01 09:10:00'),
('REQ-20261204-4410', (SELECT user_id FROM users WHERE username='mark'), 1, 'Loan application', 'Rejected', 'Proof of residency is incomplete.', '2026-12-04 15:00:00'),
('REQ-20261211-6603', (SELECT user_id FROM users WHERE username='grace'), 3, 'Educational assistance', 'For Approval', NULL, '2026-12-11 10:15:00'),
('REQ-20261213-2084', (SELECT user_id FROM users WHERE username='grace'), 1, 'Government ID application', 'Pending', NULL, '2026-12-13 09:50:00'),
('REQ-20261211-9012', (SELECT user_id FROM users WHERE username='maria'), 3, 'Medical assistance', 'Approved', NULL, '2026-12-11 08:55:00');

-- ---------- Status history (who changed what, and when) ----------
INSERT INTO request_status_log (request_id, status, changed_by, changed_at) VALUES
((SELECT request_id FROM requests WHERE reference_no='REQ-20261208-0412'), 'Pending', (SELECT user_id FROM users WHERE username='juan'), '2026-12-08 09:15:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261209-1190'), 'Pending', (SELECT user_id FROM users WHERE username='juan'), '2026-12-09 10:40:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261209-1190'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-09 12:40:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261210-2231'), 'Pending', (SELECT user_id FROM users WHERE username='juan'), '2026-12-10 14:02:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261210-2231'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-10 16:02:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261210-2231'), 'Approved', (SELECT user_id FROM users WHERE username='captain'), '2026-12-11 10:02:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261209-3340'), 'Pending', (SELECT user_id FROM users WHERE username='maria'), '2026-12-09 16:20:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261209-3340'), 'Returned', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-09 19:20:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261212-5521'), 'Pending', (SELECT user_id FROM users WHERE username='maria'), '2026-12-12 11:05:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261203-0875'), 'Pending', (SELECT user_id FROM users WHERE username='liza'), '2026-12-03 08:30:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261203-0875'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-03 10:30:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261203-0875'), 'Approved', (SELECT user_id FROM users WHERE username='captain'), '2026-12-04 04:30:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261203-0875'), 'Ready for Release', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-04 10:30:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261202-7710'), 'Pending', (SELECT user_id FROM users WHERE username='liza'), '2026-12-02 13:45:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261202-7710'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-02 15:45:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261202-7710'), 'Approved', (SELECT user_id FROM users WHERE username='captain'), '2026-12-03 09:45:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261202-7710'), 'Ready for Release', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-03 15:45:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261202-7710'), 'Released', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-04 13:45:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 'Pending', (SELECT user_id FROM users WHERE username='mark'), '2026-12-01 09:10:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-01 11:10:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 'Approved', (SELECT user_id FROM users WHERE username='captain'), '2026-12-02 05:10:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 'Ready for Release', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-02 11:10:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 'Released', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-03 09:10:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261204-4410'), 'Pending', (SELECT user_id FROM users WHERE username='mark'), '2026-12-04 15:00:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261204-4410'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-04 17:00:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261204-4410'), 'Rejected', (SELECT user_id FROM users WHERE username='captain'), '2026-12-05 13:00:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261211-6603'), 'Pending', (SELECT user_id FROM users WHERE username='grace'), '2026-12-11 10:15:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261211-6603'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-11 12:15:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261213-2084'), 'Pending', (SELECT user_id FROM users WHERE username='grace'), '2026-12-13 09:50:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261211-9012'), 'Pending', (SELECT user_id FROM users WHERE username='maria'), '2026-12-11 08:55:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261211-9012'), 'For Approval', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-11 10:55:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261211-9012'), 'Approved', (SELECT user_id FROM users WHERE username='captain'), '2026-12-12 04:55:00');

-- ---------- Payments (Certificate of Indigency is free, so it has none) ----------
INSERT INTO payments (request_id, amount, or_number, recorded_by, recorded_at) VALUES
((SELECT request_id FROM requests WHERE reference_no='REQ-20261203-0875'), 50.00, 'OR-2026-0001', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-04 10:05:00'),
((SELECT request_id FROM requests WHERE reference_no='REQ-20261201-0098'), 50.00, 'OR-2026-0002', (SELECT user_id FROM users WHERE username='clerk'), '2026-12-02 11:30:00');

-- ---------- Audit log ----------
INSERT INTO audit_log (user_id, action, created_at) VALUES
((SELECT user_id FROM users WHERE username='admin'), 'Document type added: Certificate of Indigency', '2026-12-01 08:00:00'),
((SELECT user_id FROM users WHERE username='maria'), 'Resident updated own profile', '2026-12-05 19:12:00'),
((SELECT user_id FROM users WHERE username='clerk'), 'Resident account verified: liza', '2026-12-02 09:30:00'),
((SELECT user_id FROM users WHERE username='clerk'), 'Payment recorded: OR-2026-0002', '2026-12-02 11:30:00'),
((SELECT user_id FROM users WHERE username='captain'), 'Request REQ-20261210-2231 approved', '2026-12-11 10:02:00'),
((SELECT user_id FROM users WHERE username='captain'), 'Request REQ-20261204-4410 rejected', '2026-12-05 13:00:00'),
((SELECT user_id FROM users WHERE username='clerk'), 'Request REQ-20261209-3340 returned to resident', '2026-12-09 19:20:00'),
((SELECT user_id FROM users WHERE username='grace'), 'Resident updated own profile', '2026-12-11 10:00:00'),
((SELECT user_id FROM users WHERE username='admin'), 'Document type fee reviewed', '2026-12-12 08:15:00');
