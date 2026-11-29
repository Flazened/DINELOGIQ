<p align="center">
  <img src="docs/header.svg" alt="DINELOGIQ - Intelligent Restaurant Management & Smart POS Platform" width="100%">
</p>

<p align="center">
  <a href="https://github.com/Flazened/DINELOGIQ">
    <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=20&duration=3000&pause=1000&color=2496ED&center=true&vCenter=true&width=720&lines=Guest+Ordering+Without+Login;Dynamic+Product+Customization;Secure+Admin+Dashboard;Server-Side+Price+Validation;Docker+%26+Podman+Ready" alt="Typing animation">
  </a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white" alt="MariaDB">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/Podman-Supported-892CA0?style=for-the-badge&logo=podman&logoColor=white" alt="Podman">
  <img src="https://img.shields.io/badge/Docker_Compose-Included-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Compose">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Tests-31%20Passed-28a745?style=flat-square" alt="Tests">
  <img src="https://img.shields.io/badge/Security-Multi--Layered-blue?style=flat-square" alt="Security">
  <img src="https://img.shields.io/badge/License-MIT-orange?style=flat-square" alt="License">
  <img src="https://img.shields.io/github/stars/Flazened/DINELOGIQ?style=flat-square&color=yellow" alt="Stars">
  <img src="https://img.shields.io/github/last-commit/Flazened/DINELOGIQ?style=flat-square" alt="Last commit">
</p>

<p align="center">
  A web-based restaurant management platform featuring seamless guest ordering, dynamic product customization, secure administrator access, integrated order management, and containerized deployment with Docker and Podman.
</p>

---

## 📑 Table of Contents

1. [Project Overview](#-project-overview)
2. [Project Objectives](#-project-objectives)
3. [Key Features](#-key-features)
4. [Technology Stack](#-technology-stack)
5. [System Architecture](#-system-architecture)
6. [Database Design](#-database-design)
7. [Application Workflow](#-application-workflow)
8. [Screenshots](#-application-screenshots)
9. [System Requirements](#-system-requirements)
10. [Installation and Setup](#-installation-and-setup)
11. [Environment Configuration](#-environment-configuration)
12. [User Guide](#-user-guide)
13. [Administrator Guide](#-administrator-guide)
14. [Security Implementation](#-security-implementation)
15. [Testing and Quality Assurance](#-testing-and-quality-assurance)
16. [Project Structure](#-project-structure)
17. [Troubleshooting](#-troubleshooting)
18. [Contribution Guidelines](#-contribution-guidelines)
19. [License](#-license)

---

## 📖 Project Overview

DINELOGIQ is a modern restaurant management and Smart Point-of-Sale (POS) platform built using Laravel. It provides an integrated digital solution for managing restaurant menus, processing customer orders, customizing food and beverages, and monitoring restaurant operations.

The application is designed around two primary user experiences:

### 1. Guest Ordering System

Customers can access the restaurant's digital menu and place orders without creating an account or logging in.

Customers can:

- Browse available food and beverages.
- View detailed product information.
- Customize product portions and preferences.
- Select additional toppings and add-ons.
- Manage their shopping cart.
- Specify their table information.
- Complete checkout.
- Track their order status.

### 2. Administrator Management System

Administrators have access to a dedicated management dashboard protected by authentication and authorization mechanisms.

Administrators can:

- Monitor restaurant statistics.
- Manage food and beverage products.
- Organize product categories.
- Manage toppings and add-ons.
- Control product availability.
- Monitor incoming customer orders.
- Update order processing statuses.

DINELOGIQ aims to provide a more efficient restaurant ordering experience while simplifying administrative operations through a centralized management system.

---

## 🎯 Project Objectives

The main objectives of DINELOGIQ are:

1. **Digitalize Restaurant Ordering:** Provide customers with a convenient digital ordering experience.
2. **Simplify Restaurant Management:** Centralize product, topping, and order management.
3. **Improve Customer Experience:** Allow customers to customize their orders according to their preferences.
4. **Maintain Data Integrity:** Ensure that product prices and order calculations are validated on the server.
5. **Improve Application Security:** Protect administrative operations using authentication, authorization, session protection, and rate limiting.
6. **Provide Real-Time Order Monitoring:** Allow customers and administrators to monitor order status updates.

---

## ⭐ Key Features

### 🛒 1. Guest Ordering System

A customer-friendly ordering system that does not require account registration.

**Features:**

- Direct access to the restaurant menu.
- Product detail pages.
- Shopping cart management.
- Session-based cart storage.
- Table information management.
- Checkout and order creation.
- Order status tracking.

### 🍜 2. Dynamic Product Customization

Customers can personalize their food and beverages before adding them to the cart.

**Customization options include:**

| Customization       | Available Options                         |
| ------------------- | ----------------------------------------- |
| Portion Size        | Small, Regular, Large                     |
| Ramen Spiciness     | Level 0–3                                 |
| Ice Level           | Customizable                              |
| Sweetness Level     | Customizable                              |
| Additional Toppings | Eggs, Nori, Mushrooms, Boba, Cheese, etc. |

Product customization and additional prices are calculated and validated by the backend.

### 🛍️ 3. Smart Shopping Cart

The shopping cart allows customers to manage their selected products before checkout.

**Features:**

- Add products to cart.
- Update product quantities.
- Remove products.
- Display customized product information.
- Calculate item prices and order totals.
- Preserve cart data through sessions.

### 📦 4. Order Management

The application provides an integrated order management system.

**Features:**

- Store completed customer orders.
- Generate order records in the database.
- Maintain order item information.
- Track order processing status.
- Allow administrators to update order statuses.

**Supported order statuses:**

- `pending`
- `processing`
- `completed`

### 🔐 5. Secure Administrator Authentication

DINELOGIQ implements a dedicated administrator authentication system.

**Security features:**

- Configurable administrator login URL.
- No public administrator login button.
- Password hashing using Bcrypt.
- Login rate limiting.
- Generic authentication error messages.
- Session regeneration after successful login.
- Session invalidation during logout.
- HTTP cache protection for administrative pages.
- Role-based authorization through administrator middleware.

### 🍱 6. Product Management (CRUD)

Administrators can manage restaurant products through a dedicated management interface.

**Features:**

| Operation    | Description                              |
| ------------ | ---------------------------------------- |
| Create       | Add new food and beverage products       |
| Read         | Display and browse product information   |
| Update       | Edit product details and pricing         |
| Delete       | Soft-delete products                     |
| Availability | Enable or disable product availability   |
| Image Upload | Upload and replace product images        |

Soft deletion helps preserve historical order information when a product is removed from the active catalog.

### 🍡 7. Toppings & Add-ons Management

The application supports database-driven toppings and additional product options.

**Features:**

- More than 21 predefined add-ons.
- Create new toppings.
- Edit topping information.
- Configure additional prices.
- Assign toppings to relevant categories.
- Enable or disable topping availability.
- Display active toppings to customers.

### 📊 8. Administrator Dashboard

A centralized dashboard provides administrators with an overview of restaurant operations.

**Features:**

- Restaurant statistics.
- Order monitoring.
- Product management access.
- Order management access.
- Administrative navigation.

---

## 🧰 Technology Stack

DINELOGIQ is developed using the following technologies:

| Technology | Version            | Purpose                       |
| ---------- | ------------------ | ----------------------------- |
| PHP        | 8.3+               | Backend programming language  |
| Laravel    | 13.x               | Backend framework             |
| Tailwind CSS | v4               | Frontend styling              |
| JavaScript | ES Modules         | Client-side interactions      |
| Vite       | Project dependency | Frontend asset bundling       |
| MariaDB    | 10.11              | Relational database           |
| MySQL      | 8.0+               | Alternative database          |
| SQLite     | Development option | Lightweight database          |
| Composer   | 2.6+               | PHP dependency management     |
| Node.js    | 18+ / 20+          | JavaScript runtime            |
| NPM        | Compatible version | JavaScript package management |
| PHPUnit    | 12.5+              | Automated testing             |
| Docker     | 24+ (optional)     | Containerized development     |
| Docker Compose | v2 (optional)  | Multi-container orchestration |
| Podman     | 4+ (optional)      | Rootless, daemonless container alternative |

### Development Tools

- Visual Studio Code
- Git
- GitHub
- Laravel Artisan CLI
- phpMyAdmin (optional database management)

---

## 🏗️ System Architecture

DINELOGIQ follows the Model-View-Controller (MVC) architectural pattern provided by Laravel.

This architecture separates application responsibilities into three main components.

### 1. Model

Models handle database interactions and represent application entities.

Main models:

- `User`
- `Category`
- `MenuItem`
- `ProductAddon`
- `Order`
- `OrderItem`

### 2. View

Views are responsible for rendering the user interface.

Main view directories:

- `resources/views/landing/` — Customer-facing pages.
- `resources/views/admin/` — Administrator dashboard and management pages.
- `resources/views/auth/` — Administrator authentication pages.
- `resources/views/partials/` — Shared interface components.

### 3. Controller

Controllers handle incoming requests, application logic, and communication between models and views.

Controllers are organized into two main groups:

**Guest Controllers**

- `HomeController`
- `MenuController`
- `DetailController`
- `CartController`
- `OrderController`

**Administrator Controllers**

- `DashboardController`
- `MenuManagementController`
- `AddonManagementController`
- `OrderManagementController`

### Architecture Overview

```text
                  DINELOGIQ APPLICATION
                           |
                 Laravel Web Application
                           |
                  HTTP Request Routing
                           |
                    routes/web.php
                           |
              +------------+------------+
              |                         |
        GUEST MODULE               ADMIN MODULE
              |                         |
       Guest Controllers         Admin Middleware
              |                         |
       Product Catalog           Authentication
              |                         |
       Product Details           Admin Controllers
              |                         |
       Shopping Cart              Management Views
              |                         |
       Checkout                   Dashboard
              |                         |
              +------------+------------+
                           |
                      Eloquent ORM
                           |
                    Database Models
                           |
                 MariaDB / MySQL / SQLite
```

---

## 🗄️ Database Design

DINELOGIQ uses a relational database to store restaurant information, products, customization options, and customer transactions.

### Main Database Entities

| Entity           | Responsibility                                     |
| ---------------- | -------------------------------------------------- |
| `users`          | Stores administrator account information           |
| `categories`     | Stores product categories                          |
| `menu_items`     | Stores food and beverage information               |
| `product_addons` | Stores additional toppings and customization options |
| `orders`         | Stores customer order information                  |
| `order_items`    | Stores individual products associated with orders  |

### Conceptual Relationships

- A category organizes multiple menu items.
- A menu item belongs to a category.
- Product add-ons provide additional customization options.
- An order contains its associated order items.
- Order items preserve information about purchased products.
- Historical order information is maintained when menu items are soft-deleted.

The actual database structure is defined by Laravel migrations inside:

```text
database/migrations/
```

Database initialization and default data provisioning are handled by:

```text
database/seeders/
```

---

## 🔄 Application Workflow

### Guest Ordering Workflow

```text
Customer Visits Website
          |
          v
     Browse Menu
          |
          v
   Select a Product
          |
          v
 Customize Product
          |
          v
   Add to Cart
          |
          v
 Review Shopping Cart
          |
          v
       Checkout
          |
          v
 Server-Side Validation
          |
          v
  Save Order to Database
          |
          v
  Track Order Status
```

### Administrator Workflow

```text
Administrator Opens Secret Login URL
                  |
                  v
          Enter Credentials
                  |
                  v
        Authentication Validation
                  |
                  v
           Admin Dashboard
                  |
          +-------+-------+
          |       |       |
          v       v       v
        Menu   Toppings  Orders
       CRUD    Management Management
          |       |       |
          +-------+-------+
                  |
                  v
          Database Updates
```

---

## 🖥️ Application Screenshots

Screenshots can be added to the repository to demonstrate the application's actual interface.

Recommended screenshot structure:

```text
docs/
└── screenshots/
    ├── landing-page.png
    ├── menu-catalog.png
    ├── product-customization.png
    ├── shopping-cart.png
    ├── admin-login.png
    ├── admin-dashboard.png
    ├── menu-management.png
    └── order-management.png
```

Once the screenshots have been added, display them using:

```markdown
![Landing Page](docs/screenshots/landing-page.png)
![Menu Catalog](docs/screenshots/menu-catalog.png)
![Product Customization](docs/screenshots/product-customization.png)
![Shopping Cart](docs/screenshots/shopping-cart.png)
![Admin Dashboard](docs/screenshots/admin-dashboard.png)
![Menu Management](docs/screenshots/menu-management.png)
```

---

## 💻 System Requirements

Before installing DINELOGIQ, ensure that your development environment meets the following requirements.

| Requirement | Minimum Version         |
| ----------- | ----------------------- |
| PHP         | 8.3                     |
| Composer    | 2.6                     |
| Node.js     | 18.x / 20.x             |
| NPM         | Compatible with Node.js |
| MariaDB     | 10.11                   |
| MySQL       | 8.0                     |
| Git         | Latest stable version   |
| Docker      | Optional                |

### Required PHP Extensions

Make sure the following PHP extensions are enabled:

- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- PDO MySQL or PDO SQLite
- Tokenizer
- XML

---

## 🚀 Installation and Setup

There are two recommended installation methods.

### Method 1: Local Installation

#### Step 1. Clone the Repository

```bash
git clone https://github.com/Flazened/DINELOGIQ.git
cd DINELOGIQ
```

#### Step 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install JavaScript dependencies:

```bash
npm install
```

#### Step 3. Configure Environment

Copy the example environment configuration:

```bash
cp .env.example .env
```

Generate the application encryption key:

```bash
php artisan key:generate
```

#### Step 4. Configure the Database

For MariaDB or MySQL, configure the database settings inside `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dinelogiq
DB_USERNAME=root
DB_PASSWORD=your_database_password
```

Create an empty database named `dinelogiq` before proceeding.

Alternatively, SQLite can be used for lightweight development:

```env
DB_CONNECTION=sqlite
```

Create the SQLite database file:

```bash
touch database/database.sqlite
```

#### Step 5. Configure Administrator Environment Variables

Configure the administrator account through environment variables:

```env
ADMIN_LOGIN_PATH=your_private_admin_path
ADMIN_DEFAULT_NAME="Admin Dinelogiq"
ADMIN_DEFAULT_EMAIL="admin@example.com"
ADMIN_DEFAULT_PASSWORD="your_secure_password"
```

Use your own private values. **Never publish real administrator credentials in the GitHub repository.**

#### Step 6. Run Database Migrations and Seeders

Initialize the database:

```bash
php artisan migrate --seed
```

This command creates the required database tables and provisions the initial application data, including predefined product add-ons and the administrator account.

#### Step 7. Configure Public Storage

Run:

```bash
php artisan storage:link
```

This creates the public storage symbolic link used by Laravel.

#### Step 8. Start the Application

Open two terminal sessions.

**Terminal 1 — Vite Development Server**

```bash
npm run dev
```

**Terminal 2 — Laravel Development Server**

```bash
php artisan serve
```

Open the application in your browser:

```text
http://localhost:8000
```

The application is now ready for local development.

---

### Method 2: Docker / Podman Installation

DINELOGIQ also includes a Docker Compose configuration for containerized development.

#### Step 1. Clone the Repository

```bash
git clone https://github.com/Flazened/DINELOGIQ.git
cd DINELOGIQ
```

#### Step 2. Configure Environment

```bash
cp .env.example .env
```

Ensure that the database environment variables match the database service configured in `docker-compose.yml`.

#### Step 3. Start Containers

Using Docker Compose:

```bash
docker compose up -d
```

Using Podman Compose:

```bash
podman-compose up -d
```

#### Step 4. Initialize the Application

Execute the required Laravel setup commands inside the application container:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Ensure Composer and NPM dependencies have been installed in the application environment.

#### Step 5. Access the Application

The configured services include:

| Service                 | Address                 |
| ----------------------- | ----------------------- |
| Web Application         | http://localhost:8000   |
| Vite Development Server | http://localhost:5173   |
| phpMyAdmin              | http://localhost:8080   |

Actual service availability depends on the ports and configuration defined in `docker-compose.yml`.

---

## ⚙️ Environment Configuration

The following environment variables are important for application configuration.

| Variable                 | Description                      |
| ------------------------ | -------------------------------- |
| `APP_NAME`               | Application name                 |
| `APP_ENV`                | Application environment          |
| `APP_DEBUG`              | Debug mode                       |
| `APP_URL`                | Application base URL             |
| `DB_CONNECTION`          | Database driver                  |
| `DB_HOST`                | Database host                    |
| `DB_PORT`                | Database port                    |
| `DB_DATABASE`            | Database name                    |
| `DB_USERNAME`            | Database username                |
| `DB_PASSWORD`            | Database password                |
| `ADMIN_LOGIN_PATH`       | Private administrator login path |
| `ADMIN_DEFAULT_NAME`     | Initial administrator name       |
| `ADMIN_DEFAULT_EMAIL`    | Initial administrator email      |
| `ADMIN_DEFAULT_PASSWORD` | Initial administrator password   |

> **Important:** Keep `.env` private and make sure it is excluded from Git tracking.

For production deployments:

```env
APP_ENV=production
APP_DEBUG=false
```

---

## 👤 User Guide

### Customer Instructions

1. Open the DINELOGIQ website.
2. Browse the available restaurant menu.
3. Select a product.
4. Choose the preferred portion size and customization options.
5. Select additional toppings if desired.
6. Add the product to the shopping cart.
7. Review the selected products and quantities.
8. Enter the required table information.
9. Proceed to checkout.
10. Track the order status using the available tracking interface.

Customers do not need to register or log in to place an order.

---

## 🔑 Administrator Guide

### Accessing the Administrator Dashboard

The administrator login page is intentionally excluded from public navigation.

To access the administrator interface:

1. Obtain the configured administrator login path from the application's private environment configuration.
2. Open the corresponding URL in your browser.
3. Enter the administrator email and password.
4. Complete authentication.
5. Access the administrator dashboard.

### Administrator Dashboard

The dashboard provides access to the application's administrative functions.

### Menu Management

```text
/admin/menu
```

Administrators can:

- Create new products.
- View existing products.
- Update product information.
- Upload product images.
- Soft-delete products.
- Change product availability.

### Toppings & Add-ons Management

Available through the toppings and add-ons tab inside the menu management interface.

Administrators can:

- Add new toppings.
- Configure additional prices.
- Assign category restrictions.
- Update topping information.
- Enable or disable toppings.

### Order Management

```text
/admin/order
```

Administrators can:

- View incoming orders.
- Monitor order information.
- Review purchased products.
- Update order processing statuses.

### Logout

Use the logout option in the administrator sidebar to terminate the authenticated session.

---

## 🛡️ Security Implementation

Security is an important consideration in DINELOGIQ.

The application implements several backend security mechanisms.

| Security Mechanism         | Implementation                      |
| -------------------------- | ----------------------------------- |
| Password Protection        | Bcrypt password hashing             |
| Authentication             | Dedicated administrator authentication |
| Authorization              | Administrator middleware            |
| Brute-Force Protection     | Login rate limiting                 |
| Session Security           | Session regeneration                |
| Logout Protection          | Session invalidation                |
| Cache Protection           | HTTP no-cache headers               |
| User Enumeration Prevention | Generic authentication errors      |
| Price Integrity            | Server-side price calculation       |
| Product Validation         | Server-side request validation      |
| File Upload Security       | MIME type validation                |
| Historical Data            | Soft deletion                       |

### Server-Side Price Validation

Product prices, portion adjustments, and additional topping costs are validated and calculated on the backend.

This prevents the application from relying exclusively on prices submitted by the browser.

### Administrator Access Protection

Administrator routes are protected through authentication and authorization middleware.

The configurable private login path provides an additional layer of access concealment, but does not replace authentication or other security controls.

---

## 🧪 Testing and Quality Assurance

DINELOGIQ includes automated unit and feature tests to verify important application functionality.

Run the complete test suite using:

```bash
php artisan test
```

### Test Results

The documented test suite contains **31 passing tests** and **121 assertions**.

| Test Suite                 | Tests | Status |
| -------------------------- | ----: | ------ |
| Example Unit Test          |     1 | Passed |
| Example Feature Test       |     1 | Passed |
| GuestOrderFlowTest         |     9 | Passed |
| AdminAuthenticationTest    |    10 | Passed |
| AdminProductManagementTest |    10 | Passed |
| **Total**                  |  **31** | **Passed** |

### Tested Functionalities

**Guest Ordering**

- Menu browsing.
- Product details.
- Adding products to cart.
- Updating cart quantities.
- Removing products.
- Checkout processing.
- Order database persistence.
- Order status tracking.

**Administrator Authentication**

- Protected dashboard access.
- Protected CRUD endpoints.
- Administrator login.
- Invalid credential handling.
- Rate limiting.
- Session regeneration.
- Logout functionality.
- Cache protection.

**Product Management**

- Product creation.
- Product updates.
- Image uploads.
- Product availability.
- Soft deletion.
- Add-on management.
- Server-side price calculations.

> These results represent the documented test suite; rerun the tests after making code changes to verify the current project state.

---

## 📁 Project Structure

The main application structure is organized as follows:

```text
DINELOGIQ/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── MenuManagementController.php
│   │   │   │   ├── AddonManagementController.php
│   │   │   │   └── OrderManagementController.php
│   │   │   │
│   │   │   ├── Guest/
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── MenuController.php
│   │   │   │   ├── DetailController.php
│   │   │   │   ├── CartController.php
│   │   │   │   └── OrderController.php
│   │   │   │
│   │   │   └── AuthController.php
│   │   │
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── PreventBackHistory.php
│   │
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── MenuItem.php
│       ├── ProductAddon.php
│       ├── Order.php
│       └── OrderItem.php
│
├── bootstrap/
│   └── app.php
│
├── config/
│   └── filesystems.php
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   │   ├── AdminUserSeeder.php
│   │   ├── MenuSeeder.php
│   │   └── ProductAddonSeeder.php
│   └── database.sqlite
│
├── public/
│
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── auth/
│   │   ├── landing/
│   │   └── partials/
│   │
│   ├── css/
│   └── js/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│   ├── Unit/
│   └── Feature/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── docker-compose.yml
├── BACKEND_IMPLEMENTATION_NOTES.md
└── README.md
```

> **Note:** This structure highlights the main application directories. Some generated files and dependencies are omitted for readability.

---

## 🔧 Troubleshooting

### 1. Database Connection Error

**Possible cause:** Incorrect database configuration.

**Solution:**

- Verify database service status.
- Check database host and port.
- Confirm database name and credentials.
- Ensure the required PHP database extension is enabled.

### 2. Database Tables Do Not Exist

**Solution:**

```bash
php artisan migrate --seed
```

For a fresh development database:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ **Warning:** `migrate:fresh` drops existing database tables and their data. Do not use it on a database containing important transactions.

### 3. Vite Manifest Not Found

**Solution:**

```bash
npm install
npm run build
```

Alternatively, use the development server:

```bash
npm run dev
```

### 4. Product Images Are Not Displayed

**Solution:**

```bash
php artisan storage:link
```

Check the configured filesystem disk, image paths, and directory permissions.

### 5. Administrator Login Is Not Working

Check the following:

- Correct administrator email.
- Correct administrator password.
- Correct `ADMIN_LOGIN_PATH`.
- Administrator account exists in the database.
- Environment configuration is loaded correctly.

If environment configuration has been changed, clear cached configuration:

```bash
php artisan config:clear
```

### 6. Login Rate Limit Activated

The authentication system limits repeated failed login attempts.

Wait until the configured restriction period expires before attempting to authenticate again.

---

## 🤝 Contribution Guidelines

Contributions and improvements are welcome.

To contribute:

### 1. Fork the Repository

Create your own fork of the DINELOGIQ repository.

### 2. Clone Your Fork

```bash
git clone https://github.com/YOUR_USERNAME/DINELOGIQ.git
cd DINELOGIQ
```

### 3. Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
```

### 4. Implement Your Changes

Follow the existing project structure and coding conventions.

### 5. Run Automated Tests

```bash
php artisan test
```

### 6. Commit Your Changes

```bash
git add .
git commit -m "feat: add your feature"
```

### 7. Push Your Branch

```bash
git push origin feature/your-feature-name
```

### 8. Create a Pull Request

Submit a pull request describing your changes and improvements.

---

## 📄 License

DINELOGIQ is distributed under the MIT License.

You are permitted to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the software under the terms of the MIT License.

See the [LICENSE](LICENSE) file for the complete license terms.

---

## 👨‍💻 Project Information

| Field                | Value                                              |
| -------------------- | -------------------------------------------------- |
| **Project Name**     | DINELOGIQ                                          |
| **Project Type**     | Web-Based Restaurant Management & Smart POS System |
| **Backend Framework**| Laravel                                            |
| **Architecture**     | Model-View-Controller (MVC)                        |
| **Database**         | MariaDB / MySQL / SQLite                           |
| **Repository**       | https://github.com/Flazened/DINELOGIQ              |

---

<p align="center">
  <b>DINELOGIQ</b>
  <br>
  Intelligent Restaurant Management & Smart POS Platform
  <br><br>
  <sub>Designed to improve restaurant operations through digital ordering, intelligent product management, and secure backend architecture.</sub>
  <br><br>
  <sub>Copyright © 2026 DINELOGIQ. Released under the MIT License.</sub>
</p>