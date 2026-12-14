# e-Barangay

PHP + MySQL (PDO) web app (Web-Based Document Request and Resident Record Management):
residents request documents online, the Clerk reviews them, the Captain
approves/rejects, and the Administrator manages accounts and document types.

## Setup (XAMPP)
1. Start Apache and MySQL.
2. Run `sql/schema.sql` in phpMyAdmin.
3. Copy this whole `ebarangay` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/ebarangay/register.php` and create a resident account.
5. In phpMyAdmin, open the `users` table and change that row's `role` column
   to `clerk`, `captain`, or `admin` as needed to test each role (or register
   a few accounts and set one of each role).
6. Open `http://localhost/ebarangay/login.php`.

## Roles
- **Resident** - register, request a document, track status
- **Barangay Clerk** - review pending requests, forward or return them
- **Barangay Captain** - approve or reject requests forwarded by the Clerk
- **System Administrator** - manage document types & fees, view the audit log
