# School Management Hub

Multi-tenant School Management System built with Laravel 11, Bootstrap 5 CDN, and SQLite.

## Architecture

### Multi-Tenancy
- All school data is scoped per school via `school_id` on every major table.
- `app/Traits/SchoolScoped.php` — global scope automatically applied to all scoped models. Bypassed for `super_admin` role. Auto-assigns `school_id` on create.
- Super admin has `school_id = NULL` and sees all schools from the Hub.

### Roles
| Role | Description |
|------|-------------|
| `super_admin` | Hub administrator — manages all schools |
| `principal` | School principal — full school access |
| `headteacher` | Head teacher — academic/staff access |
| `bursar` | Finance officer — fees/payments |
| `teacher` | Classroom teacher — attendance/marks |
| `student` | Student portal |
| `parent` | Parent portal |

### Routes
- `/` — redirects to dashboard or hub based on role
- `/login` — shared login page
- `/dashboard` — school-level dashboard (all roles except super_admin)
- `/hub/dashboard` — super admin hub dashboard
- `/hub/schools` — CRUD for all schools
- `/hub/users` — view all users across schools
- `/admin/*` — school management routes (students, staff, attendance, exams, fees, etc.)

### Key Files
```
app/
  Models/
    School.php              — School model with relations
    User.php                — User with school() relation and isSuperAdmin()
    AcademicYear.php        — Uses SchoolScoped
    Term.php                — Uses SchoolScoped
    ClassLevel.php          — Uses SchoolScoped
    Subject.php             — Uses SchoolScoped
    Student.php             — Uses SchoolScoped
    Staff.php               — Uses SchoolScoped
    Exam.php                — Uses SchoolScoped
    ExamResult.php          — Uses SchoolScoped
    FeeStructure.php        — Uses SchoolScoped
    FeePayment.php          — Uses SchoolScoped
    Announcement.php        — Uses SchoolScoped
    Timetable.php           — Uses SchoolScoped
  Traits/
    SchoolScoped.php        — Multi-tenant global scope trait
  Http/Controllers/
    SuperAdmin/
      DashboardController   — Hub overview stats
      SchoolController      — School CRUD + toggle status + add user + impersonate
      UserController        — All users across schools
    Admin/                  — School-level controllers (scoped)
    DashboardController     — School dashboard

resources/views/
  layouts/
    super-admin.blade.php   — Dark sidebar hub layout
    app.blade.php           — School management layout
  super-admin/
    dashboard.blade.php
    schools/{index,create,show,edit,create-user}.blade.php
    users/index.blade.php
  (all admin views for school management)

database/
  migrations/               — 25 migrations (schools, school_id on all tables)
  seeders/DatabaseSeeder    — Seeds 2 schools with users + academic data
```

## Seed Credentials

### Super Admin Hub
| Email | Password | Role |
|-------|----------|------|
| hub@schoolhub.ug | hub@admin123 | super_admin |

### Kampala Senior Secondary School
| Email | Password | Role |
|-------|----------|------|
| principal@kampalaschool.ug | principal123 | principal |
| bursar@kampalaschool.ug | bursar123 | bursar |
| teacher@kampalaschool.ug | teacher123 | teacher |

### Entebbe High School
| Email | Password | Role |
|-------|----------|------|
| headteacher@entebbehs.ug | headteacher123 | headteacher |
| bursar@entebbehs.ug | bursar456 | bursar |

## Development

```bash
cd school-management-system
php artisan migrate:fresh --seed --force  # Reset DB with seed data
php artisan serve --host=0.0.0.0 --port=5000
```

## Tech Stack
- Laravel 11
- Spatie Laravel Permission (roles)
- Bootstrap 5 CDN
- Bootstrap Icons CDN
- SQLite (database/database.sqlite)
