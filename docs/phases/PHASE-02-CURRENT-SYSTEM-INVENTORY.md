# Phase 02 — Current System Inventory
## SHARK TECHNOLOGY University Management System

**Status:** Documentation in progress
**Project:** SHARK TECHNOLOGY University Management System
**Framework:** Laravel 12.72.0
**PHP:** 8.4.24
**Database support:** PostgreSQL / MySQL / SQLite
**Development path:** `D:\Herd\university-system-next`
**Git branch:** `next-phase`

---

## 1. Purpose

This document records the existing system structure before further product development.

Its purpose is to:
- Establish an inventory of existing modules and components.
- Document the current database structure and model relationships.
- Identify existing services and responsibilities.
- Record technical observations and areas requiring further testing.
- Protect existing functionality during future development.

This is an inspection and documentation phase. It does not authorize destructive changes, database migrations, or replacement of existing functionality.

## 2. Technology Stack

| Component | Current implementation |
|---|---|
| Backend | Laravel 12.72.0 |
| PHP | 8.4.24 |
| Database | PostgreSQL supported |
| Frontend build | Vite |
| CSS framework | Tailwind CSS 4 |
| PDF generation | GPDF |
| Excel | Laravel Excel |
| QR codes | Endroid QR Code |
| Backup | Spatie Laravel Backup |
| Testing | PHPUnit 11 |

## 3. Application Structure

The application follows a Laravel modular monolith structure.

Main directories:

- `app/Enums`
- `app/Exports`
- `app/Facades`
- `app/Http`
- `app/Mail`
- `app/Models`
- `app/Providers`
- `app/Services`
- `bootstrap`
- `config`
- `database`
- `docs`
- `lang`
- `resources`
- `routes`
- `storage`
- `tests`

The project currently contains dedicated controller directories for:

- Admin
- Auth
- Finance
- Registrar
- Reports
- Results
- Student

## 4. Existing Functional Modules

The following modules and functional areas have been identified from the existing routes, controllers, models, and services.

### 4.1 Administration
- User management.
- Semester management.
- University settings.
- Finance manager assignment and revocation.
- User activation and deactivation.
- Password reset administration.

### 4.2 Admissions
- Public admission application.
- Application submission.
- Application review.
- Acceptance and rejection.
- Document access.
- Admission email logging and retry functionality.

### 4.3 Academic Structure
- Programs.
- Courses.
- Academic semesters.
- Student batches.
- Fee schedules and fee items.

### 4.4 Student Registration
- Student records.
- Student registration.
- Course registration.
- Student lookup.
- Student account creation workflow.
- Student batch assignment.

### 4.5 Finance
- Invoices.
- Invoice items.
- Payments.
- Receipts.
- Student financial lookup.
- Finance employee dashboard.
- Finance manager authorization.
- Fee schedule management.

### 4.6 Results
- Result entry and management.
- Result publication and unpublication.
- Result sheets.
- GPA calculations.

### 4.7 Attendance
- Student attendance records.
- Course and semester association.
- Recording user association.

### 4.8 Student Services
- Student portal.
- Password change.
- Student ID cards.
- Public ID card verification.
- ID card replacement requests.

### 4.9 Reports
- General statistics.
- Semester registrations.
- Revenue reports.
- Student financial reports.
- Student transcripts.
- PDF and Excel exports.

**Note:** This inventory identifies existing functional areas. It does not certify that every workflow has been fully tested.

## 5. Existing Services

The project contains the following eight service classes:

| Service | Identified responsibility |
|---|---|
| `SettingsService` | University settings, defaults, caching and persistence |
| `FileNumberService` | Student, invoice and receipt numbering |
| `GPAService` | Academic calculations |
| `AuditService` | Audit logging |
| `FinanceManagerService` | Finance manager assignment and revocation |
| `AdmissionApplicationEmailService` | Admission email tracking and retry |
| `StudentIdCardService` | Student ID card issuance and replacement review |
| `PdfReportService` | PDF report generation |

### Service observations

1. `SettingsService` already exists and must be extended rather than replaced.
2. `FileNumberService` uses database transactions and row locking for sequence generation. Concurrency behavior still requires testing.
3. `GPAService` currently contains a fixed letter-grade scale that may require future university-specific configuration.
4. `AuditService` provides both optional logging and mandatory logging methods.
5. `FinanceManagerService` enforces a single finance manager assignment using a mutex mechanism.
6. Admission email processing records sending status, attempts, and failures.
7. Student ID card issuance and replacement use transactions and record locking.
8. PDF generation is implemented through GPDF.

## 6. Existing Database Structure

The migrations directory contains 33 migration files.

The identified database tables are grouped below.

### 6.1 System and Infrastructure

- `users`
- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`

### 6.2 University Settings

- `settings`

### 6.3 Academic Structure

- `programs`
- `semesters`
- `courses`
- `batches`

### 6.4 Students and Registration

- `students`
- `registrations`
- `attendances`

### 6.5 Academic Results

- `results`

### 6.6 Finance

- `invoices`
- `invoice_items`
- `payments`
- `fee_schedules`
- `fee_items`

### 6.7 Administration and Audit

- `audit_logs`
- `finance_manager_mutex`
- `finance_manager_assignments`

### 6.8 Admissions

- `admission_applications`
- `admission_application_email_logs`

### 6.9 Student ID Cards

- `student_id_cards`
- `student_id_card_replacement_requests`

## 7. Database Relationships

The inspected Eloquent models expose the following main relationships.

### 7.1 Academic Relationships

- Program has many courses.
- Program has many students.
- Program has many batches.
- Batch belongs to a program.
- Batch has many students.
- Course belongs to a program.
- Course has many registrations.
- Semester has many registrations.
- Semester has many invoices.

### 7.2 Student Relationships

- Student belongs to a user (optional).
- Student belongs to a program.
- Student belongs to a batch.
- Student has many registrations.
- Student has many invoices.
- Student has many attendance records.
- Student has many ID cards.
- Student has many ID card replacement requests.
- Student results are accessed through registrations.

### 7.3 Registration and Results

- Registration belongs to a student.
- Registration belongs to a course.
- Registration belongs to a semester.
- Registration has one result.
- Result belongs to a registration.

### 7.4 Finance Relationships

- Invoice belongs to a student.
- Invoice belongs to a semester.
- Invoice has many payments.
- Invoice has many invoice items.
- Invoice item belongs to a fee item.
- Fee item belongs to a fee schedule.
- Fee schedule belongs to a batch.
- Payment belongs to an invoice.
- Payment belongs to its receiving user.

### 7.5 Admissions Relationships

- Admission application belongs to a program.
- Admission application belongs to a batch.
- Admission application belongs to the user who decided its status.
- Admission application has many email logs.
- Email log belongs to its admission application.

### 7.6 ID Card Relationships

- ID card belongs to a student.
- ID card belongs to a semester.
- ID card belongs to its approver.
- ID card has replacement requests.
- Replacement request belongs to a student.
- Replacement request references existing and pending cards.
- Replacement request can reference a newly issued replacement card.

### 7.7 Administration Relationships

- User has one student record.
- User has many payments received.
- User has many audit logs.
- User has one finance manager assignment.
- Finance manager assignment references its assigned user and assigning user.

## 8. Database Constraints and Integrity

The migration inspection identified:

- Unique email addresses for users.
- Unique program codes.
- Unique semester codes.
- Unique student numbers.
- Unique registration combinations of student, course, and semester.
- Unique result per registration.
- Unique invoice numbers.
- Unique settings keys.
- Unique student ID card tokens.
- Unique attendance per student, course, and date.
- Unique finance manager assignment per user.
- Foreign key relationships between major academic, financial, and administrative tables.
- Indexes on frequently queried fields, including statuses, identifiers, and dates.

The actual production database schema and data have not been independently compared with all migration definitions in this phase.

## 9. Important Existing Business Rules

The following existing decisions must be preserved unless explicitly approved for change:

- Students may exist without a linked user account.
- The finance manager assignment is restricted to one active assignment.
- Fee schedules are associated with student batches.
- Invoice items reference fee items.
- Student ID cards have semester and status associations.
- Replacement requests require administrative review.
- Registration uniqueness is enforced at the database level.
- Audit logging supports mandatory recording for sensitive operations.

## 10. Technical Observations Requiring Further Validation

The following items are observations, not confirmed defects.

| Area | Observation | Required validation |
|---|---|---|
| Course results | `Course::results()` uses default `HasManyThrough` keys | Test generated SQL and returned records |
| Student results | Uses explicitly defined through keys | Verify with representative data |
| Batch invoices | Uses `HasManyThrough` through students | Verify correct batch invoice retrieval |
| GPA | Letter-grade scale is fixed in code | Review university customization requirements |
| File numbering | Uses transactions and row locks | Test concurrent number generation |
| Audit logging | Optional and mandatory logging methods exist | Review sensitive operation callers |
| Email | Admission email processing is synchronous in the inspected service | Review production delivery requirements |
| Settings | Existing caching and defaults are implemented | Verify independent section saving and legacy compatibility |
| ID cards | Uses locking and status transitions | Test issuance and replacement workflows |

## 11. Product Architecture Constraints

The product must retain the following approved architecture:

- One maintainable codebase.
- Independent installation for each customer university.
- Separate database and configuration per university.
- No shared multi-tenant database model.
- No `tenant_id` requirement.
- University-specific branding and settings.
- License-controlled modules.
- Permanent usage license per university.
- Optional annual support and update subscription.
- SHARK TECHNOLOGY retains product intellectual property and distribution rights.
- Local license verification must not require a permanent internet connection.

The current codebase is the starting point for this architecture. Not all future licensing and customization capabilities are implemented yet.

## 12. Known Project Limitations

The following must not be assumed to exist without further inspection:

- Complete licensing and activation system.
- Centralized product update mechanism.
- Customer installation management.
- Full university branding customization.
- Configurable grading scales.
- Complete electronic learning platform.
- Certificate application and issuance platform.
- Fully automated deployment and upgrade process.

## 13. Safety and Preservation Rules

During future development:

1. Do not remove existing application functionality without explicit approval.
2. Do not delete existing backup directories or backup files.
3. Do not run destructive database operations without explicit approval.
4. Do not change production data during inspection.
5. Preserve existing settings and database compatibility.
6. Test changes before considering them complete.
7. Document every development phase.
8. Keep the original repository and the isolated development copy separate.

## 14. Phase Completion Criteria

This inventory phase documents the inspected application structure, services, migrations, and Eloquent relationships.

It does not constitute full functional, security, performance, or production-readiness certification.

Further testing is required before declaring individual modules complete.

---

**Document:** PHASE-02-CURRENT-SYSTEM-INVENTORY.md
**Product:** SHARK TECHNOLOGY University Management System
**Owner:** SHARK TECHNOLOGY
