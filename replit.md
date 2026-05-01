# School Management System (SMS)

## Overview
A production-ready School Management System built with PHP 8.2 + Laravel 11, Bootstrap 5 CDN (no npm/Vite compilation), and SQLite. Designed for the Ugandan education context with MTN/Airtel Mobile Money support, term-based academic system, UNEB grading (Division I–IV), and multi-role access.

## Project Location
All source code lives in `/home/runner/workspace/school-management-system/`.

## Architecture

### Stack
- **Backend**: PHP 8.2, Laravel 11
- **Frontend**: Bootstrap 5.3.3 CDN + Bootstrap Icons 1.11.3 CDN (no build step)
- **Database**: SQLite (`database/database.sqlite`)
- **Auth / Roles**: Laravel Breeze (blade) + Spatie Laravel Permission
- **PDF**: barryvdh/laravel-dompdf
- **Excel**: maatwebsite/excel

### User Roles
- `admin` — Full system access
- `bursar` — Fee management
- `teacher` — Attendance, exam results, timetable
- `student` — View own records
- `parent` — View child records

### Key Models (22 tables)
users, school_settings, academic_years, terms, class_levels, subjects, students, staff, class_subject, student_class, student_attendances, staff_attendances, exams, exam_results, fee_structures, fee_payments, announcements, timetables, audit_logs + spatie permission tables

## Running the App
Workflow: `Start application`
Command: `cd school-management-system && php artisan serve --host=0.0.0.0 --port=5000`
URL: http://localhost:5000

## Default Login Credentials
- Admin: `admin@school.ug` / `admin123`
- Teacher: `teacher@school.ug` / `teacher123`
- Bursar: `bursar@school.ug` / `bursar123`

## Re-seed Database
```bash
cd school-management-system && php artisan migrate:fresh --seed --force
```

## Routes (70+ registered)
- `/dashboard` — Admin dashboard with stats
- `/admin/students` — Student CRUD
- `/admin/staff` — Staff CRUD
- `/admin/attendance` — Mark and report student/staff attendance
- `/admin/exams` — Exam management
- `/admin/exam-results` — Enter results, view report cards
- `/admin/fee-structures` — Define fees per class per term
- `/admin/fee-payments` — Record payments, print receipts (MTN/Airtel Money supported)
- `/admin/announcements` — Post announcements to different audiences
- `/admin/classes` — Class levels with subject assignment
- `/admin/subjects` — Subject management
- `/admin/academic-years` — Academic years
- `/admin/terms` — Terms
- `/admin/timetables` — Weekly timetable per class
- `/admin/reports` — Financial, attendance, performance reports
- `/admin/settings` — School information settings
- `/admin/users` — System user management
- `/profile` — User profile & password

## Features
- Ugandan context: UGX currency, MTN/Airtel Mobile Money payment methods
- UNEB grading: Division I (≤12 pts) through Division IV (≤36 pts), Ungraded
- Term-based (3 terms per academic year)
- Print receipts and report cards
- Audit log tracking
- Responsive Bootstrap 5 sidebar layout
- Role-based access control via Spatie
