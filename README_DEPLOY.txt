MEDCARE+ AWS DEPLOYMENT NOTES
=============================

1) Upload the complete project folder contents to GitHub, including:
   config/database.php, database.sql, admin/, appointments/, scripts/,
   all image files, index.php and style.css.

2) On Ubuntu install Apache/PHP/MySQL:
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysql mysql-server -y

3) Copy/clone the project into /var/www/html/medcare.

4) Create a MySQL user and database:
   sudo mysql
   CREATE DATABASE medcare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'medcare_user'@'localhost' IDENTIFIED BY 'SET_A_STRONG_PASSWORD_HERE';
   GRANT ALL PRIVILEGES ON medcare_db.* TO 'medcare_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;

5) Import schema from the project folder:
   mysql -u medcare_user -p medcare_db < database.sql

6) Edit config/database.php and set the same password used above.
   Do not commit a real production password to a public GitHub repository.
   Prefer keeping production credentials outside the public repository.

7) Create admin login:
   cd /var/www/html/medcare
   php scripts/create_admin.php
   Enter an admin username and a strong password (10+ characters).
   Delete the script after creating the account:
   sudo rm scripts/create_admin.php

8) Permissions and Apache:
   sudo chown -R www-data:www-data /var/www/html/medcare
   sudo systemctl restart apache2

9) In the EC2 Security Group allow inbound HTTP TCP port 80.
   Open: http://YOUR_EC2_PUBLIC_IP/medcare/

IMPORTANT:
- This package includes a schema inferred from the SQL queries/fields used by
  the PHP pages. Test all features after deployment.
- Never expose MySQL port 3306 publicly.
- The admin account is not pre-created; create it with the script above.
