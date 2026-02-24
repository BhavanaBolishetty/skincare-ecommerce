# 🛒 Skincare E-Commerce Web Application

A full-stack **E-Commerce Web Application** developed using **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**.  
The system provides complete online shopping functionality including user authentication, cart management, order processing, and an administrative dashboard for managing products and users.

---

##  Features

### 👤 User Module
- User registration and login
- Browse products by category
- Product quick view
- Add to cart functionality
- Wishlist management
- Secure checkout process
- View placed orders
- Update user profile

### 🔑 Admin Module
- Admin authentication
- Dashboard overview
- Add / update / delete products
- Manage customer orders
- View registered users
- Handle customer messages

---

## 🛠️ Technologies Used

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** XAMPP / Apache
- **Architecture:** Modular PHP Components

---

## 📂 Project Structure
```
php-ecommerce-app/
│
├── admin/
├── components/
├── css/
├── js/
├── DB/
│   └── shop_db.sql
├── uploaded_img/
│
├── about.php
├── cart.php
├── category.php
├── checkout.php
├── contact.php
├── home.php
├── orders.php
├── quick_view.php
├── search_page.php
├── shop.php
├── update_user.php
├── user_login.php
├── user_register.php
├── wishlist.php
│
└── README.md
 ```

 ---

## ⚙️ Installation & Setup

### 1️. Clone Repository
```
git https://github.com/BhavanaBolishetty/skincare-ecommerce.git
```
### 2️. Move Project to XAMPP

Copy project folder into:

C:\xampp\htdocs\

Example:

C:\xampp\htdocs\php-ecommerce-app
### 3️. Start Server

Open XAMPP Control Panel and start:

Apache 

MySQL 

### 4️. Create Database

Open browser:
```
http://localhost/phpmyadmin
```
Create database:

shop_db

Import file:

DB/shop_db.sql
### 5️. Run Application

Open:
```
http://localhost/skincare-ecommerce/home.php
```
🔐 Admin Login

Access admin panel:
```
http://localhost/skincare-ecommerce/admin/admin_login.php
```
