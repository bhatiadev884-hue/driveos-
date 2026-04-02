# Deployment Guide: Drive & Go Car Rentals

This guide will walk you through deploying your Car Rental web application to free hosting platforms such as InfinityFree, 000WebHost, or AwardSpace.

## Step 1: Prepare Your Files
1. Create a `.zip` archive of the entire `car-rental` folder (except the `database.sql` file which you will import separately).

## Step 2: Set Up Free Hosting (Example using InfinityFree)
1. Go to [InfinityFree](https://www.infinityfree.com/) and create a free account.
2. Click **Create Account** to set up a new hosting domain (e.g., `mycarrental.epizy.com`).
3. Once the account is created, open the **Control Panel** (cPanel).

## Step 3: Database Setup
1. In the Control Panel, locate the **MySQL Databases** section.
2. Create a new database (e.g., `epiz_12345678_car_rental`).
3. Note down the **MySQL Hostname** (e.g., `sql123.epizy.com`), **Username** (e.g., `epiz_12345678`), and **Password** (your hosting account password).
4. Go back to the Control Panel and open **phpMyAdmin**.
5. Select your newly created database and click the **Import** tab.
6. Upload the `database.sql` file provided with this project and click **Go** to generate all the tables.

## Step 4: Update Database Configuration
Before uploading your code, update your `config/database.php` file on your computer to replace 'localhost' settings with actual server credentials:
```php
$host = "sql123.epizy.com"; // Your MySQL Hostname
$db_name = "epiz_12345678_car_rental"; // Your DB Name
$username = "epiz_12345678"; // Your DB Username
$password = "your_actual_password"; // Your DB Password
```

## Step 5: Upload Files to the Server
1. In the Control Panel, open the **Online File Manager** (or use an FTP client like FileZilla).
2. Look for the `htdocs` or `public_html` directory and open it.
3. Delete any default holding page inside (like `index2.html`).
4. Upload your files (the contents of the `car-rental` folder) directly into the `htdocs` folder.

## Step 6: Test the Live Application
1. Visit your provided domain name (e.g., `http://mycarrental.epizy.com`).
2. Test the core functionalities: register an Agency, add a car, register a Customer, calculate the rent pricing, and book the car.
3. Your deployment is complete! Share the link with recruiters. Enjoy your live Production application.
