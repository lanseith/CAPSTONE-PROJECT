Perla Mabingnay Realty & Documentation: Web-Based Monitoring and Management System
A capstone project of the Institute of Computing and Digital Innovation, Kolehiyo ng Lungsod ng Dasmariñas, for the Bachelor of Science in Information Systems.
Built with Laravel, PHP and MySQL.
What the system does
• Role-based login with password reset
• Employee records with PRC/DHSUD accreditation expiry tracking
• Client records and a deal pipeline with stage tracking
• Private document archive (land titles, IDs, contracts, tax clearances)
• Documentation tracking: BIR eCAR, Registry of Deeds, tax clearance, loan approval
• Audit log of logins and key actions
Not built yet: commission calculation, payout tracking, title processing fees, performance dashboard.
User roles
Role	Value in database	Can access
Administrator / HROD Head	admin	Everything
In-house specialist	inhouse	Clients, deals
Freelance specialist	freelance	Own record only
Documentation officer	documentation	Documentation tracking
Requirements
• PHP 8.3 or newer
• Composer
• XAMPP (for MySQL and phpMyAdmin)
• Node.js and npm
• Git
Setup for teammates
1.  Clone the repository.
git clone https://github.com/lanseith/CAPSTONE-PROJECT.git
cd CAPSTONE-PROJECT
2.  Install PHP packages.
composer install
3.  Create your own environment file.
copy .env.example .env
php artisan key:generate
4.  Start MySQL in the XAMPP Control Panel, then create an empty database in phpMyAdmin. Use the same name you put in your .env file.
5.  Open .env and set the database lines.
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=capstone-project
DB_USERNAME=root
DB_PASSWORD=
6.  Create the tables and the test accounts.
php artisan migrate
php artisan db:seed
7.  Start the server.
php artisan serve
8.  Open http://localhost:8000 in your browser.
Test accounts
These are fake accounts for local testing only. Never use them in production.
Role	Email	Password
Admin	admin@example.com	password123
Freelance	freelancer@example.com	password123
Documentation	docs@example.com	password123
Password reset in development
Mail is set to write to a log file, so no email is actually sent. To get a reset link, request a reset on the Forgot Password page, then open storage/logs/laravel.log and copy the link from the bottom of the file.
Team workflow
• Pull before you start working: git pull
• Commit small, with a clear message: git add . then git commit -m “Add something”
• Push when it works: git push
• Never commit your .env file. It holds your own database settings.
• Run php artisan migrate after pulling, in case a teammate added a table.
Project structure
• app/Models: database tables as PHP classes
• app/Http/Controllers: the logic for each page
• app/Http/Middleware/RoleMiddleware.php: blocks pages by role
• routes/web.php: every web address in the system
• resources/views: the pages
• database/migrations: table definitions
• database/seeders: test data
Security notes
• Uploaded documents are stored in storage/app/private, which is not reachable from the browser. Files can only be downloaded through a logged-in, authorized route.
• Passwords are hashed. Forms use CSRF tokens.
• Use fake data only while testing. Do not upload real client documents to a development machine.
Authors
Alijah Ainzley P. Bustamante, Kurt Andrew F. Dapat, Jack Deniel V. Macalindong, John Patrick Rabino