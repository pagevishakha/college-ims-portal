# Mini College IMS Portal

A simplified college information management portal where students submit
achievements (internships, certificates, competitions, paper publications) and
faculty review, approve, or reject them with remarks.

Built for the Department Internship final project.

---

## Project Overview

Mini College IMS Portal is a role-based web application with three roles —
**Student**, **Faculty**, and **Admin** — each with a dedicated login portal and
dashboard. It's built on **Laravel**, **Livewire 3**, **Tailwind CSS**, and
**MySQL**, with a fully reactive UI (no full page reloads for search, filters,
approvals, or tab switching).

- **Student** — registers, manages their profile, submits achievements with a
  supporting file, and tracks review status with faculty remarks.
- **Faculty** — reviews pending submissions, previews/downloads attached
  files, and approves or rejects with an optional remark.
- **Admin** — manages all student and faculty accounts and gets a portal-wide
  analytics overview.

---

## Features

### Landing Page
- A branded "Select Your Portal" screen with three animated cards
  (Student / Faculty / Admin), each routing to a portal-specific login
- Clear **Log in** and **Register** actions in the header

### Authentication
- Separate login entry points per role — logging into the wrong portal with
  the right password (e.g. a student trying the Faculty login) is rejected
  with a clear error, even though all accounts live in one `users` table
- Only students can self-register; Faculty and Admin accounts are created by
  an Admin (or seeded for demo purposes — see Login Credentials below)

### Student Dashboard
- View and update profile (name, roll number, branch, year)
- Submit an achievement — title, category, description, and a PDF/image upload
- Submission history with live status: **Pending / Approved / Rejected**
- Faculty remarks visible on every reviewed submission
- Personal analytics: stat cards, a status breakdown donut chart, and a
  category breakdown bar chart
- Instant, animated tab switching (Submit / History / Profile) with no page
  reload

### Faculty Dashboard
- Review queue with **live search** (student name, roll number, or title) and
  **filters** (status, category)
- Preview or download the attached file from the review modal
- Approve or Reject with an optional remark, saved instantly
- Analytics chart of submissions by category

### Admin Dashboard
- Create, edit, and delete student and faculty accounts
- Search and filter accounts by role, name, or email
- Portal-wide analytics: user distribution (students/faculty/admins) and
  achievement status/category charts

### Design
- Clean, modern Tailwind UI with consistent color-coded status badges
- Smooth transitions throughout — animated card entrances on the landing
  page, fading modals, instant tabbed dashboards

---

## Tech Stack

| Layer      | Choice                                        |
|------------|------------------------------------------------|
| Backend    | Laravel                                         |
| Frontend   | Blade + Livewire 3 + Tailwind CSS + Alpine.js  |
| Database   | MySQL                                           |
| Auth       | Laravel Breeze (Livewire stack)                |
| Charts     | Chart.js (bundled via npm)                      |

---

## Project Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# configure DB_* variables in .env, then:
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

## Database Setup

- Create a MySQL database (e.g. `college_ims`) and set `DB_DATABASE` in `.env`
  to match
- Run `php artisan migrate --seed` — this creates all tables **and** seeds
  demo accounts (below) plus sample achievements so the app isn't empty on
  first login

---

## Login Credentials (default test accounts)

| Role    | Email              | Password  |
|---------|--------------------|-----------|
| Admin   | admin@ims.edu      | password  |
| Faculty | faculty@ims.edu    | password  |
| Faculty | faculty2@ims.edu   | password  |
| Student | student@ims.edu    | password  |
| Student | student2@ims.edu   | password  |
| Student | student3@ims.edu   | password  |
| Student | student4@ims.edu   | password  |
| Student | student5@ims.edu   | password  |

Each account is seeded with achievements spread across Pending / Approved / Rejected and all four categories, so every dashboard and chart has real data on first login.

New students can also self-register from the landing page. Faculty and Admin
accounts are not self-registrable by design — an Admin creates them from the
Manage Users panel. Logging into the wrong portal (e.g. a student account via
the Faculty login) is rejected with an error — each login is locked to its
role.

---

## Demo Video
[Watch Demo](https://drive.google.com/file/d/1jj4_2hAqfd55D-G7ObvJHO7rQI5Kjgs0/view?usp=sharing)


## Folder Structure Highlights

```
resources/views/welcome.blade.php       # Role-selection landing page
app/Livewire/Auth/Login.php             # Role-aware login (portal mismatch check)
app/Livewire/Student/Dashboard.php       # Submit + history + profile + analytics
app/Livewire/Faculty/Dashboard.php       # Review queue + search/filter + analytics
app/Livewire/Admin/ManageUsers.php       # Account management + portal analytics
app/Models/Achievement.php
app/Models/User.php
app/Http/Middleware/EnsureUserHasRole.php
app/Http/Controllers/AchievementFileController.php
database/migrations/
database/seeders/DatabaseSeeder.php
```
