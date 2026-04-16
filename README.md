# Placement Portal - Syllabus Compliant Version

This project is a refactored and rebuilt version of the Placement Portal, strictly following the academic syllabus requirements.

## Technologies Used
* **Frontend:** HTML5, CSS3, Basic JavaScript (No frameworks)
* **Backend:** PHP (Server-side logic)
* **Database:** MySQL
* **Data Format:** XML (Basic usage for configuration/data exchange if needed)

## Project Structure
```
placement_portal/
├── public/          # All accessible PHP/HTML pages
├── includes/        # Reusable PHP components (config, session, header, footer)
├── css/             # Stylesheets
├── js/              # Client-side validation scripts
├── uploads/         # Directory for file uploads (if not using BLOB)
└── database.sql     # MySQL database schema
```

## Core Features
1. **User Authentication:** Registration and Login for Students and HR.
2. **Role-based Dashboards:** Separate interfaces for Students and HR.
3. **Student Features:**
   - Profile management (CGPA, Backlogs, Skills).
   - Resume management (Upload/Delete).
   - Browse available jobs with eligibility checking.
   - Apply for jobs and track application status.
4. **HR Features:**
   - Company profile management.
   - Post new job openings with specific requirements.
   - View and manage applicants (Accept/Reject).

## Setup Instructions (XAMPP/WAMP)
1. **Copy Project:**
   - Copy the `placement_portal` folder to your local server's root directory (e.g., `C:\xampp\htdocs\` for XAMPP).
2. **Database Setup:**
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Create a new database named `placement_portal`.
   - Import the `database.sql` file provided in the project root.
3. **Configuration:**
   - Open `includes/config.php` and update the database credentials if they differ from the default (root/no password).
4. **Run Application:**
   - Open your browser and navigate to `http://localhost/placement_portal/public/index.html`.

## Syllabus Compliance Notes
- **No React/TypeScript:** All components converted to plain HTML/PHP.
- **No Node.js:** Backend logic handled entirely by PHP.
- **No Package Managers:** All assets are local; no `npm` or `pnpm` used.
- **Direct DB Access:** PHP uses `mysqli` for direct CRUD operations.
- **Session Management:** Uses native PHP `$_SESSION`.
