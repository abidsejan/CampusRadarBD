# CampusRadar BD

CampusRadar BD is a web-based university event discovery and management platform designed for students, organizers, and administrators across Bangladesh.

The platform allows students to discover opportunities, save events, track deadlines, and manage registrations. Organizers can publish and manage events, while administrators oversee platform activities and maintain the quality of event listings.

---

## 🚀 Features

### Student
- Personalized student dashboard
- Browse and search university events
- Filter events by category, location, and date
- Save and remove favorite events
- Individual and team registration
- Registration status tracking
- Upcoming deadline tracking
- Event reporting
- Profile and password management
- Download registration history as CSV

### Organizer
- Organizer dashboard
- Create, update, and delete events
- Save drafts and submit events for approval
- Manage event registrations
- Update participant registration status
- Organization profile management
- Team member management
- Export participant information as CSV

### Administrator
- Administrative dashboard
- User account management
- Organization verification
- Event approval and moderation
- Report investigation
- Platform settings management
- Account suspension and activation
- Administrative audit logs

### Authentication
- User registration and login
- Role-based authentication
- Forgot and reset password
- Email availability checking
- Session and cookie management
- Client-side and server-side validation

---

## 🛠️ Technologies Used

| Technology | Purpose |
|------------|---------|
| HTML5 | Website structure |
| CSS3 | Styling and layout |
| JavaScript | Interactivity and client-side validation |
| PHP | Server-side application logic |
| MySQL | Database management |
| AJAX | Asynchronous communication |
| JSON | Data exchange |
| MVC | Application architecture |
| XAMPP | Local development environment |
| Git and GitHub | Version control and collaboration |

---

## 🏗️ Project Architecture

The project follows the Model-View-Controller (MVC) architectural pattern.

| Component | Responsibility |
|-----------|----------------|
| Model | Database queries and CRUD operations |
| View | User interface and data presentation |
| Controller | Request handling, validation, and application logic |

### Project Structure

| File or Directory | Description |
|-------------------|-------------|
| `Controller/` | PHP controllers and request processing |
| `Model/` | Database connection and database operations |
| `View/` | Application pages and user interfaces |
| `assets/css/` | Stylesheets |
| `assets/js/` | JavaScript and AJAX functionality |
| `assets/images/` | Website images and logo |
| `auth.php` | Authentication, authorization, and CSRF protection |
| `helpers.php` | Reusable PHP functions |
| `index.php` | Main website entry point |

---

## 🗄️ Database Structure

CampusRadar BD uses four interconnected MySQL databases containing 12 tables.

| Database | Purpose |
|----------|---------|
| `campusradar_abid` | Student management |
| `campusradar_nuha` | Authentication and user management |
| `campusradar_nishad` | Organization and event management |
| `campusradar_siddik` | Administration and moderation |

### Student Database
- `student_profiles`
- `saved_events`
- `registrations`

### Authentication Database
- `users`
- `password_resets`
- `universities`

### Organizer Database
- `organizations`
- `org_members`
- `events`

### Administrator Database
- `platform_settings`
- `reports`
- `audit_log`

---

## 🔄 Application Workflow

```mermaid
flowchart TD
    A[User Registration and Login] --> B{Account Type}
    B --> C[Student]
    B --> D[Organizer]
    B --> E[Administrator]

    C --> F[Browse Events]
    F --> G[Save or Register]

    D --> H[Create Events]
    H --> I[Submit for Review]

    E --> J[Verify Organizations]
    E --> K[Moderate Events]

    I --> K
    K --> L[Publish Approved Events]
    L --> F
```

The workflow illustrates the default platform settings.

---

## 🔐 Web Security

The following security mechanisms are implemented in the application.

- Password hashing and verification
- MySQLi prepared statements
- Cross-Site Request Forgery (CSRF) protection
- HTML output escaping
- Role-based access control
- Session ID regeneration
- Server-side input validation
- Password reset token expiration
- HTTP-only cookies

> **Important:** This project is configured for local development. The password recovery process requires email verification before public deployment.

---

## ⚡ AJAX and JSON Implementation

AJAX and JSON are used to update selected features without reloading the entire webpage.

- Real-time email availability checking
- Live event search
- Saving and removing events
- Registration status updates
- User account suspension and activation

---

## ⚙️ Installation and Setup

### Prerequisites

- XAMPP
- PHP 8.x
- MySQL or MariaDB
- Web browser

### Step 1 — Download the Project

Clone the repository or download the ZIP file and extract it.

### Step 2 — Configure the Project

Place the `CampusRadarBD` folder inside the XAMPP `htdocs` directory.

### Step 3 — Start XAMPP

Start the following services.

- Apache
- MySQL

### Step 4 — Import the Databases

Open [phpMyAdmin](http://localhost/phpmyadmin/) and import all four SQL files.

- `databaseabid.sql`
- `databasenuha.sql`
- `databasenishad.sql`
- `databasesiddik.sql`

### Step 5 — Configure Database Connection

Update the database credentials in `Model/Database.php` if necessary.

### Step 6 — Run the Application

Open the following URL in your browser.

[http://localhost/CampusRadarBD/](http://localhost/CampusRadarBD/)

The initial administrator account information is available in `databasenuha.sql`.

---

## 👥 Team Members and Contributions

| Name | Role | Responsibilities |
|------|------|------------------|
| **Abid Hasan** | Team Leader | Main website index page, student dashboard, event discovery, saved events, registration management, profile management, database development, project coordination, integration, and technical support for all team members |
| **Nuha** | Team Member | Authentication system, registration, login, password recovery, form validation, and authentication database |
| **Nishad** | Team Member | Organizer dashboard, event management, organization management, registration management, and organizer database |
| **Siddik** | Team Member | Administrator dashboard, account management, event moderation, organization verification, reports, platform settings, and audit logs |

---

## 🎯 Future Improvements

- Email-based password recovery
- Automated deadline reminders
- Online payment gateway integration
- AI-based event recommendations
- Calendar integration
- Mobile application development
- Real-time notifications

---

## 🎓 Academic Information

**Project:** CampusRadar BD

**Course:** Web Technologies

**Department:** Computer Science and Engineering

**University:** American International University-Bangladesh (AIUB)

---

**CampusRadar BD — Every Campus. Every Opportunity.**
