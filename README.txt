IMPORTANT:
Due to a file lock on the existing `index.php` directory, I have created `dashboard.php` as the main entry point.

Setup Instructions:
1. Ensure XAMPP is running (Apache and MySQL).
2. Import the database schema:
   - Open phpMyAdmin (http://localhost/phpmyadmin).
   - Create a database named `banjir` (if not exists).
   - Import `c:\xampp\htdocs\banjir\database.sql` or run the SQL commands inside it.
3. Access the dashboard:
   - Open your browser and go to: http://localhost/banjir/dashboard.php

Testing:
- To simulate sensor data, you can use the `insert.php` API:
  http://localhost/banjir/insert.php?water_level=60&flow_rate=15
  (This should trigger the red alert on the dashboard)
