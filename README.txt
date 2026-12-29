CampusRadarBD  (PHP + MySQL, MVC)

Setup (XAMPP, localhost)
1. Extract the folder CampusRadarBD into C:\xampp\htdocs.
2. Start Apache and MySQL. Open http://localhost/phpmyadmin.
3. Import the four files with the Import tab (any order):
     databasenuha.sql    sign in, sign up, forgot / reset password  (campusradar_nuha)
     databaseabid.sql    students: profile, saved events, registrations (campusradar_abid)
     databasenishad.sql  organizers: organizations, members, events (campusradar_nishad)
     databasesiddik.sql  admin: settings, reports, audit log (campusradar_siddik)
   Each file creates its own database. The four databases are used together,
   so import all four. Nothing is dropped.
4. Open http://localhost/CampusRadarBD/  (shows the About page).

First admin login (created by databasenuha.sql)
   Email: admin@campusradar.bd    Password: Admin@12345    Account type: Admin
   Change this password for any real use.
There is no sample data. Everything you see is created by users:
   sign up as an Organizer -> admin verifies the organization (Organizations page)
   -> organizer creates an event -> admin approves it (Event moderation)
   -> students find it in Browse events, save it, register and report it.

Folders (MVC - every page has one file in each of View, Controller and Model, same name)
   View/        login.php, student-browse.php ...  only HTML + small PHP echo (one per old HTML page,
                plus header, sidebar, footer, auth-left parts). Each View starts by including its Controller.
   Controller/  login.php, student-browse.php ...  PHP validation and every action of that page:
                form posts (hidden field "action"), AJAX calls and JSON answers, CSV downloads,
                redirects, and the data the View shows.
   Model/       login.php, student-browse.php ...  only SQL for that page. Database.php = the connection.
   assets/css   your four style files (+ style-common.css)
   assets/js    your JavaScript file of each page (same names as before, now validating the PHP forms
                and calling the Controllers by AJAX) + ajax.js helper
   assets/images, assets/prototype  (your original HTML/CSS/JS version, untouched, for reference)
   auth.php     session, CSRF token, login and role checks
   helpers.php  small helper functions, lists and labels

What uses what
   Sessions    login state, role, flash messages, CSRF token
   Cookies     "Remember my email" on the login page (30 days, email only)
   CRUD        events (create/read/update/delete/archive), saved events, registrations,
               profile, organization + members, accounts, reports, settings
   AJAX/JSON   email check on sign up, live event search, star (save) button,
               remove saved event, change registration status, suspend/activate account
   CSV         Download my data, Export registrations, Export accounts

Settings page (admin) really changes behaviour
   registration off -> sign up blocked        verification on -> only verified
   organizations can submit events            review on -> events wait for approval
   expire on -> past events hidden            online off -> no Online events
   reminders -> only stored (no e-mail sending is built)

Notes
- XAMPP defaults: localhost, root, empty password. If yours differ, edit Model/Database.php.
- PHP 8 with mysqli is required.
- The database user needs access to all four databases (root has it).
- Forgot password: XAMPP has no mail server, so the reset page opens straight away.
  Before putting the site online, e-mail the link instead (Controller/forgotValidation.php),
  otherwise anyone who knows an email address could reset that account.
- Not included (local project): HTTPS, login rate limiting, e-mail sending.
