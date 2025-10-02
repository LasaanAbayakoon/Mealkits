# MealKits - Student Web Development Project 🍽️

<p align="center">
<img src="https://img.shields.io/badge/Laravel-11-red?style=for-the-badge&logo=laravel" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.4-blue?style=for-the-badge&logo=php" alt="PHP">
<img src="https://img.shields.io/badge/MySQL-Database-orange?style=for-the-badge&logo=mysql" alt="MySQL">
<img src="https://img.shields.io/badge/Student%20Project-CS%202025-green?style=for-the-badge" alt="Student Project">
</p>

## About This Project 📚

This is my semester project for **Computer Science Web Development** course (Fall 2025). I built a complete meal kit delivery website from scratch using Laravel and PHP! This project demonstrates my understanding of:

- **Full-Stack Web Development** with Laravel MVC architecture
- **Database Design** and relationships using MySQL
- **User Authentication** and authorization systems
- **CRUD Operations** for managing data
- **API Integration** with external services
- **Responsive Web Design** with Tailwind CSS

## Features Implemented ✨

- ✅ **User Authentication** - Registration, login, logout with Laravel Jetstream
- ✅ **Meal Browsing** - Dynamic meal display from MySQL database
- ✅ **Shopping Cart** - Add, update, remove items with AJAX
- ✅ **Order Management** - Complete checkout process with address collection
- ✅ **Admin Panel** - User, meal, and order management (only for admin users)
- ✅ **API Integration** - Random recipes from TheMealDB API
- ✅ **Responsive Design** - Works on mobile, tablet, and desktop
- ✅ **Form Validation** - Server-side validation for all forms
- ✅ **Database Relationships** - Proper foreign keys and constraints

## Technologies Used 💻

- **Backend**: Laravel 11.x, PHP 8.4
- **Database**: MySQL with XAMPP
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Authentication**: Laravel Jetstream with Fortify
- **Build Tools**: Vite, NPM
- **Version Control**: Git

## Database Structure 🗄️

```
users (id, name, email, password, is_admin)
meals (id, name, description, price, image, created_at)
cart (id, user_id, meal_id, quantity)
orders (id, user_id, total_amount, status, address, phone, city, district)
order_items (id, order_id, meal_id, quantity, price)
```

## How to Run This Project 🚀

1. **Clone the repository**
   ```bash
   git clone [repository-url]
   cd MealKits
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   - Start XAMPP and create `meal_kits_db` database
   - Update `.env` with your database credentials
   - Run migrations: `php artisan migrate`

5. **Build Assets and Start Server**
   ```bash
   npm run build
   php artisan serve
   ```

6. **Visit**: `http://127.0.0.1:8000`

## What I Learned 📖

This project was a great learning experience! I gained hands-on experience with:

- **MVC Architecture** - Separation of concerns in Laravel
- **Database Design** - Creating efficient table relationships
- **Authentication Systems** - Implementing secure user login
- **CRUD Operations** - Create, Read, Update, Delete functionality
- **API Consumption** - Working with external REST APIs
- **Frontend Integration** - Combining backend data with responsive UI
- **Security Practices** - CSRF protection, input validation, SQL injection prevention

## Future Improvements 🔮

If I continue developing this project, I would add:

- 💳 Payment gateway integration (Stripe/PayPal)
- 📧 Email notifications for order confirmations
- ⭐ User reviews and meal ratings
- 🔍 Advanced search and filtering
- 📱 Progressive Web App (PWA) features
- 📊 Analytics dashboard for admins

## Course Information 🎓

- **Course**: Web Development Fundamentals
- **Semester**: Fall 2025
- **Project Duration**: 8 weeks
- **Grade Target**: A+ 🤞

---

**Student Note**: *"This project taught me that Stack Overflow is my best friend and that debugging is 90% of programming. Also learned that coffee is essential for late-night coding sessions! ☕"*

## Screenshots 📸

*Screenshots would go here if this were a real submission*

**Project Status**: ✅ Complete and ready for grading!
