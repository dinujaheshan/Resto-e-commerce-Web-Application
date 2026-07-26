# Resto - Restaurant Management & E-Commerce System

Resto is a comprehensive web-based restaurant management and e-commerce platform built using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap. It allows users to browse menus, order food, book tables, manage their profiles, and provides an administrative backend for managing products, users, and overall system operations.

## Features

### User Features
*   **User Registration & Authentication**: Secure sign up, sign in, password reset, and profile management.
*   **Product Catalog (Menu)**: Browse various food items and beverages.
*   **Search Functionality**: Basic and advanced search functionalities to find specific items.
*   **Shopping Cart**: Add products to the cart, adjust quantities, and manage the order.
*   **Watchlist**: Save favorite items for later viewing.
*   **Checkout & Invoicing**: Place orders and generate invoices.
*   **Table Booking**: Reserve tables for dining in.

### Admin Features
*   **Admin Dashboard**: Dedicated admin panel for system overview.
*   **Manage Products**: Add, edit, and block/unblock menu items.
*   **Manage Users**: View user details and block/unblock users.
*   **Selling History**: Track sales and view transaction records.

## Technologies Used
*   **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
*   **Backend**: PHP
*   **Database**: MySQL
*   **Libraries**: PHPMailer (for sending emails, OTPs, etc.)

## Installation & Setup

1.  **Clone the repository**:
    ```bash
    git clone https://github.com/dinujaheshan/resto.git
    ```
2.  **Move the project**:
    Move the project folder to your local server's root directory (e.g., `htdocs` for XAMPP or `www` for WAMP).
3.  **Database Configuration**:
    *   Create a new MySQL database for the project (e.g., `resto_db`).
    *   Import the database schema (SQL file) if provided in the repository.
    *   Update the database configuration settings in `config.php`:
        ```php
        define('DB_HOST', 'localhost');
        define('DB_USER', 'your_db_username');
        define('DB_PASS', 'your_db_password');
        define('DB_NAME', 'your_db_name');
        define('DB_PORT', 3306);
        ```
4.  **Run the application**:
    Start your Apache and MySQL servers, then navigate to `http://localhost/resto` (or your appropriate project path) in your web browser.

## Security
The project includes secure prepared statements for database interactions to prevent SQL injection vulnerabilities. Make sure to always use `Database::iud_prep()` and `Database::search_prep()` for any new database queries.

## Contributing
Contributions are welcome! Please fork the repository and create a pull request for any features, bug fixes, or improvements.
