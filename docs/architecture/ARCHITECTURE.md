# Architecture — SHARK TECHNOLOGY University Management System

**Document status:** Initial Architecture Baseline
**Product:** SHARK TECHNOLOGY University Management System
**Architecture type:** Modular Laravel Monolith
**Current framework:** Laravel 12.72.0
**Current PHP version:** PHP 8.4.24
**Database:** PostgreSQL supported; SQLite and MySQL drivers also configured.

---

## 1. Purpose

This document describes the existing technical architecture of the university management system and defines the architectural direction for its evolution into a commercial product owned by SHARK TECHNOLOGY.

It distinguishes between:

- Existing and verified implementation.
- Approved architectural decisions.
- Planned capabilities that have not yet been implemented.
- Areas requiring further technical inspection.

This document must not be interpreted as confirmation that planned features already exist.

## 2. Architectural Principles

The product architecture follows these principles:

1. One maintainable application codebase.
2. Independent installation for each customer university.
3. Independent database and configuration for every installation.
4. No shared multi-university database architecture.
5. No `tenant_id`-based multi-tenancy.
6. Modular business capabilities within a Laravel monolith.
7. Preserve existing functionality and data integrity.
8. Support customer-specific university branding and settings.
9. Separate product identity from customer university identity.
10. Protect intellectual property and enforce licensing agreements.

## 3. Current Technology Stack

| Component | Current implementation |
|---|---|
| Backend | Laravel 12.72.0 |
| Runtime | PHP 8.4.24 |
| Database | PostgreSQL supported |
| Other database drivers | SQLite, MySQL |
| Frontend | Vite and Tailwind CSS 4 |
| QR codes | endroid/qr-code |
| Excel | maatwebsite/excel |
| PDF | omaralalwi/gpdf |
| Backup | spatie/laravel-backup |
| Testing | PHPUnit 11 |
| Code formatting | Laravel Pint |

The exact frontend JavaScript framework and all frontend dependencies require separate verification.

## 4. Application Structure

The application currently follows Laravel's conventional structure.

### 4.1 Main directories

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
- `public`
- `resources`
- `routes`
- `storage`
- `tests`

### 4.2 Controllers

Controllers are organized by business area:

- Admin
- Auth
- Finance
- Registrar
- Reports
- Results
- Student

There are also application-level controllers for landing pages, admissions, dashboards, profiles, and student ID verification.

### 4.3 Models

The currently identified active models include:

- User
- Student
- Program
- Course
- Semester
- Batch
- Registration
- Result
- Attendance
- Invoice
- InvoiceItem
- Payment
- FeeSchedule
- FeeItem
- Setting
- AuditLog
- FinanceManagerAssignment
- StudentIdCard
- StudentIdCardReplacementRequest
- AdmissionApplication
- AdmissionApplicationEmailLog

The model list is based on the inspected project files. Relationships, database constraints, and all model behaviors require further inspection.

## 5. Business Modules

The existing application includes functionality in these areas:

### 5.1 Authentication and Access Control

- Login and logout.
- Password recovery and reset.
- Role-based middleware.
- Active-user verification.
- Student password-change workflow.
- Login rate limiting.

Existing roles include:

- admin
- registrar_manager
- registrar
- finance
- results_manager
- results
- student
- security_manager
- security_officer

### 5.2 University Administration

- User management.
- Semester management.
- University settings.
- Finance manager assignment.

### 5.3 Academic Management

- Programs.
- Courses.
- Batches.
- Students.
- Registrations.
- Attendance.
- Academic results.
- Result publishing.

### 5.4 Financial Management

- Fee schedules.
- Fee items.
- Invoices.
- Invoice items.
- Payments.
- Receipts.
- Finance employee workflows.
- Financial reporting.

### 5.5 Admissions

- Public admission application.
- Application document handling.
- Employee review.
- Application acceptance and rejection.
- Admission-related email logging.

### 5.6 Student Services

- Student portal.
- Student financial information.
- Results.
- Student ID cards.
- ID card verification.
- ID card replacement requests.

### 5.7 Reporting

- General statistics.
- Semester registration reports.
- Revenue reports.
- Student financial reports.
- Student transcripts.
- PDF and Excel exports.

The exact behavior and authorization rules of each feature must be verified during subsequent module inspections.

## 6. Database Architecture

The application uses Laravel migrations to manage its database schema.

The inspected project contains 33 migration files.

The current database configuration supports:

- PostgreSQL.
- MySQL.
- SQLite.

PostgreSQL is the intended primary database for the commercial product.

Each customer university must have its own independent database.

### 6.1 Data isolation

The approved deployment model requires:

- One university per installation.
- One independent database per installation.
- Independent environment configuration.
- Independent storage and backup arrangements.

The product must not introduce a shared database containing multiple universities or require a `tenant_id` column to separate university records.

### 6.2 Data integrity

Future changes must preserve existing student, academic, financial, and administrative records.

Database migrations must be reviewed for:

- Backward compatibility.
- Existing data preservation.
- Foreign key integrity.
- Safe upgrade procedures.
- Rollback implications.

## 7. Services and Dependency Registration

The current application includes these services:

- SettingsService
- FileNumberService
- GPAService
- AuditService
- FinanceManagerService
- PdfReportService
- StudentIdCardService
- AdmissionApplicationEmailService

The `SettingsServiceProvider` registers the following services as singletons:

- SettingsService
- FileNumberService
- GPAService
- AuditService

It also registers the `Settings` facade alias.

The `AppServiceProvider` configures login rate limiting.

The application registers two service providers through `bootstrap/providers.php`:

- AppServiceProvider
- SettingsServiceProvider

The existing SettingsService is the approved foundation for future university customization. A separate settings engine must not be introduced without a documented architectural reason.

## 8. Middleware and Request Processing

The current middleware registration includes:

- Trusted proxy configuration.
- SessionCookieDiagnostic.
- SetLocale.
- Role middleware.
- Active-user middleware.
- Finance manager middleware.

The middleware aliases currently include:

| Alias | Middleware |
|---|---|
| role | EnsureUserRole |
| active | EnsureActiveUser |
| finance.manager | EnsureFinanceManager |

`SetLocale` is appended to the web middleware group.

`SessionCookieDiagnostic` is currently registered globally for diagnostic purposes. Its long-term production status must be reviewed separately.

## 9. Configuration Architecture

The inspected configuration files establish the following defaults:

| Area | Default |
|---|---|
| Database | SQLite |
| Session driver | Database |
| Session lifetime | 120 minutes |
| Session encryption | Disabled |
| Session SameSite | lax |
| Filesystem disk | Local |
| Cache store | Database |
| Mailer | Log |

These are code defaults, not confirmation of the effective environment configuration.

Customer installations must be independently configurable through environment variables and the university settings system.

Secrets and infrastructure credentials must remain outside source-controlled application code.

## 10. University Identity and Product Identity

The product must maintain two separate identities.

### 10.1 Product identity

The following identity is fixed:

**SHARK TECHNOLOGY University Management System**

The product name and intellectual property belong to SHARK TECHNOLOGY.

The customer must not be able to replace the product's legal identity through ordinary university settings.

### 10.2 University identity

Each customer university may configure:

- Arabic university name.
- English university name.
- University logo.
- Address.
- Contact phone.
- Contact email.
- Supported language.
- University appearance and colors.

The phrase `Powered by SHARK TECHNOLOGY` must appear in appropriate product locations.

## 11. Settings Architecture

The approved settings design uses one comprehensive university settings page divided into independent sections.

Each section has its own save operation.

The planned sections are:

1. University identity.
2. Appearance and colors.
3. Language and display direction.
4. Academic settings.
5. Financial settings.
6. GPA settings.
7. Record numbering.

The implementation must extend the existing SettingsService and preserve existing setting keys and compatibility.

The settings design must support changing a university name and logo without modifying application source code.

## 12. Deployment Architecture

### 12.1 Primary deployment model

The primary commercial model is an independently deployed installation for each customer university.

Each installation has:

- Its own application deployment.
- Its own database.
- Its own environment configuration.
- Its own university identity.
- Its own licensing configuration.
- Its own backup and recovery process.

### 12.2 Optional hosted deployment

An optional SHARK-hosted subscription may be offered in the future.

This option must preserve data isolation between customer universities.

It does not replace the independently installed model as the primary architecture.

## 13. Licensing Architecture

The approved commercial model is:

- Permanent usage license.
- One-time purchase fee.
- Optional annual support and updates.
- Separate license for each university.
- University-specific enabled modules.
- No right to resell or redistribute the product to other universities.

The planned technical licensing design includes:

- Unique installation identifier.
- University license information.
- Enabled module list.
- Digital signature verification.
- Public-key verification within the installation.
- Private signing key retained by SHARK TECHNOLOGY.
- Local verification without requiring permanent internet connectivity.

The legal agreement must protect intellectual property and prohibit unauthorized redistribution.

Digital signature verification does not guarantee that a customer possessing the complete source code cannot modify or remove the verification mechanism. This limitation must be acknowledged in the licensing strategy.

Licensing implementation is a future phase and must not be described as currently operational.

## 14. Future Modules

The approved roadmap includes:

- Certificate application and issuance management.
- Electronic learning platform.
- Commercial licensing management.
- Customer installation management.
- Version and update management.
- Backup and recovery improvements.
- Optional hosted subscription deployment.

These capabilities must be introduced without unnecessarily disrupting existing modules.

## 15. Testing and Quality Assurance

The inspected project currently includes PHPUnit tests covering:

- Example feature and unit tests.
- Student authentication.
- User controller security.
- User role behavior.

The existing tests are a starting point, not proof of complete system coverage.

Future development must progressively introduce:

- Module-level feature tests.
- Authorization tests.
- Database integrity tests.
- Migration and upgrade tests.
- Licensing tests.
- University customization tests.
- Regression tests for existing workflows.

## 16. Architecture Constraints

The following constraints are mandatory:

1. Do not introduce multi-tenancy into the primary independent-installation architecture.
2. Do not add `tenant_id` or shared multi-university data isolation without explicit architectural approval.
3. Do not replace the existing application with a new system.
4. Do not remove existing working features without approval.
5. Do not change the existing brand colors unless explicitly requested.
6. Do not replace SettingsService with a separate settings engine.
7. Do not expose customer secrets in source code.
8. Do not compromise existing academic or financial records.
9. Do not claim planned features are implemented.
10. Document every architectural change.

## 17. Verification Status

This baseline is based on the project inspection completed on 16 December 2026.

Verified:

- Laravel and PHP versions.
- Main application directories.
- Identified controllers, models, services, middleware, and providers.
- 33 migration files.
- 171 application routes.
- Direct Composer dependencies.
- Main configuration defaults.
- Existing service provider registration.
- Existing middleware registration.

Not yet fully verified:

- All database relationships and constraints.
- Detailed controller authorization behavior.
- Complete frontend framework and component architecture.
- Full settings key inventory and persistence behavior.
- Actual production environment configuration.
- Complete backup and restore procedures.
- Existing automated test coverage.
- Detailed licensing implementation, which is planned rather than existing.

These areas must be inspected before making implementation decisions that depend on them.

---

**Document owner:** SHARK TECHNOLOGY
**Document purpose:** Technical architecture baseline and future development reference.
