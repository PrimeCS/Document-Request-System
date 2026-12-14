# e-Barangay: Web-Based Document Request and Resident Record Management System

Residents request barangay documents online instead of lining up at the hall. The Clerk reviews each request, the Captain approves or rejects it, and the Administrator manages document types and fees.

**Built with:** PHP 8, MySQL (PDO), HTML, CSS, JavaScript

---

## Roles and modules

| Role | Modules |
|---|---|
| Resident | Register and Login, My Profile, Request a Document, My Requests |
| Barangay Clerk | Review Requests (forward or return) |
| Barangay Captain | Approval Queue (approve or reject) |
| System Administrator | Document Types & Fees, Audit Log |

Documents residents can request: Barangay Clearance, Certificate of Residency, Certificate of Indigency.

**Status flow**

```
Pending --> For Approval --> Approved
   |              |
   v              v
Returned       Rejected
```

## Security features

- Passwords hashed with `password_hash` (8+ characters, upper, lower, number)
- Account lock for 15 minutes after 5 failed logins
- Session timeout after 30 minutes of inactivity
- Role-based page access (`require_role()`)
- PDO prepared statements on all queries
- Upload limit: PDF, JPG, PNG, up to 5 MB
- Status changes saved with user and time

---

## Installation (XAMPP)

1. Start **Apache** and **MySQL**.
2. In phpMyAdmin, run `sql/schema.sql`, then `sql/sample_users.sql`.
3. Copy the `ebarangay` folder to `C:\xampp\htdocs\`.
4. Make sure `uploads/requests/` exists inside it.
5. Open <http://localhost/ebarangay/login.php>.

> `schema.sql` begins with `DROP DATABASE IF EXISTS`. Running it again erases all data.

Database settings are in `config/db.php` (default XAMPP: `root`, no password, database `ebarangay_db`).

## Test accounts

Password for every account: **`Password1`**

| Username | Role |
|---|---|
| `juan` | Resident (3 requests) |
| `maria` | Resident (2 requests) |
| `pedro` | Resident (not verified) |
| `clerk` | Barangay Clerk |
| `captain` | Barangay Captain |
| `admin` | System Administrator |

---

## Project structure

```
ebarangay/
  login.php  logout.php  register.php
  config/    auth.php  db.php  layout.php  security.php
  resident/  index  request  requests  profile
  clerk/     index  requests
  captain/   index  approvals
  admin/     index  document_types  audit_log
  sql/       schema.sql  sample_users.sql
  uploads/requests/
```

Tables: `users`, `document_types`, `requests`, `request_status_log`, `payments`, `audit_log`

## Limitations

- No pages yet for resident verification, user account management, payments, document release, or notifications.
- To verify a resident for now, run: `UPDATE users SET is_verified = 1 WHERE username = 'pedro';`
- The audit log records only profile and password changes.
- Uploaded files are inside the web folder and should be protected before real use.
- School project; not security-audited.

## Data privacy

Designed around role-based access and hashed passwords to support the Data Privacy Act of 2012 (RA 10173) and faster public service under RA 11032.
