# Hotel Management System (PMS)

A role-based Hotel Property Management System built with **Laravel**, **Laravel Breeze**, **MySQL**, and **Tailwind CSS**.

## Key Features
- **Authentication & Role-Based Access Control (RBAC):** Distinct access and navigation for `admin`, `receptionist`, and `housekeeping` roles.
- **Rooms Overview & Housekeeping Workflow:** Real-time room status tracking (`available`, `occupied`, `cleaning`, `maintenance`) with one-click `cleaning` to `available` updates for authorized staff.
- **Guest & Booking Management:** Guest registration, date-overlap double-booking prevention, check-in/check-out flows, and invoice billing (`room_charge`, `extra_charge`, `total_amount`, payment status).
- **Admin Management:** Staff account creation and role assignment (`/staff`), plus room types, nightly rates, and room setup (`/admin/rooms`).

## Tech Stack
- Backend: PHP, Laravel, MySQL
- Frontend: Blade, Tailwind CSS, Vite
- Version Control: Git & GitHub