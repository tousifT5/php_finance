PHP Finance Project 📈
Project Description
This is a simple PHP application designed to interact with financial data 💰, specifically by accessing a Flask API that uses yfinance for stock market lookups. It demonstrates fetching real-time stock data from a deployed API endpoint and can be extended for various financial analysis or tracking purposes, storing data in a local MySQL database. 📊

Prerequisites
To get this project up and running, you'll need the following installed on your system:

PHP (version 7.4 or higher recommended) 🐘

Composer (PHP dependency manager) 🎶

XAMPP (or equivalent, providing Apache and MySQL/MariaDB) for local database management. 🌐

Access to the deployed Flask API endpoint (https://yfinance-api-i9gy.onrender.com/quote_api) 🔗

Installation Guide
Follow these steps to set up and run the project:

1. Install Composer 🧑‍💻
Composer is crucial for managing PHP dependencies.

For Windows: 🖥️

Download and run the Composer-Setup.exe from the official Composer website.

Follow the installer's prompts. Make sure to check "Add this PHP to your path" during installation. ✅

After installation, open a new Command Prompt or PowerShell window and type composer --version to verify it's working. 🎉

For Linux / macOS: 🐧🍎

Open your terminal. 💻

Execute the following commands one by one to download and install Composer globally:

php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
php -r "unlink('composer-setup.php');" # Remove the installer script
composer --version # Verify installation

2. Clone the Repository (or navigate to your project) ⬇️
If you're starting from a fresh Git clone, execute:

git clone <your-repository-url> # Replace with your actual repository URL
cd php_finance

If you already have the project files, simply navigate to the root directory where your composer.json file resides. 📂

3. Install Project Dependencies 📦
Your composer.json file should look similar to this (ensure guzzlehttp/guzzle is present for cURL requests):

{
    "name": "hp/php_finance",
    "description": "php_stock_market",
    "autoload": {
        "psr-4": {
            "Hp\\PhpFinance\\": "src/"
        }
    },
    "authors": [
        {
            "name": "tousifT5",
            "email": "tousifmondal23@gmail.com"
        }
    ],
    "require": {
        "guzzlehttp/guzzle": "^7.0"
    }
}


From your project's root directory in the terminal, run the Composer install command:

composer install

This command will read your composer.json file, download all required PHP libraries (like guzzlehttp/guzzle), place them into the vendor/ directory, and create a composer.lock file to ensure consistent dependency versions. ✅

4. Database Setup (XAMPP for MySQL/MariaDB) 🍃
This project is set up to potentially interact with a MySQL/MariaDB database, typically provided by XAMPP.

Install XAMPP:

Download the appropriate XAMPP installer for your operating system from the official Apache Friends website. 📥

Follow the installation wizard. Ensure that Apache and MySQL are selected for installation.

After installation, start the Apache and MySQL services from the XAMPP Control Panel. ✅

Access phpMyAdmin:

Open your web browser and navigate to http://localhost/phpmyadmin. This is the web interface for managing your MySQL/MariaDB databases.

Create Your Database and Tables:

In phpMyAdmin, click on the Databases tab.

In the "Create database" section, enter php_finance_db as the database name and click Create.

Select the newly created php_finance_db from the left sidebar.

Go to the SQL tab.

Paste the following SQL schemas into the text area and click Go to create the necessary tables.

Schema for users table:

CREATE TABLE users (
  id int(10) UNSIGNED NOT NULL,
  username varchar(255) NOT NULL,
  hash varchar(255) NOT NULL,
  cash decimal(15,2) NOT NULL DEFAULT 10000.00,
  timestamp datetime DEFAULT current_timestamp()
) 

Schema for portfolio table:

CREATE TABLE portfolio (
  user_id int(10) UNSIGNED NOT NULL,
  stock_symbol varchar(25) NOT NULL,
  number_of_shares int(11) NOT NULL
) 

Schema for history table:

CREATE TABLE history (
  id int(10) UNSIGNED NOT NULL,
  user_id int(10) UNSIGNED NOT NULL,
  stock_symbol varchar(25) NOT NULL,
  number_of_shares int(11) NOT NULL,
  price_at_transaction decimal(10,2) NOT NULL,
  method varchar(4) NOT NULL,
  timestamp datetime DEFAULT current_timestamp()
) 

From the command line:
Navigate to your project's root directory

Via a web server (e.g., Apache with XAMPP/LAMPP):
Ensure your web server (like Apache) is configured to serve PHP files from your project's directory. Then, open your web browser and navigate to the appropriate URL. For instance, if your project is in /opt/lampp/htdocs/php_finance/ and lookup.php is in templates/:

http://localhost/php_finance/templates/lookup.php

(Adjust the URL based on your specific web server setup.)

Enjoy using your PHP Finance project! ✨