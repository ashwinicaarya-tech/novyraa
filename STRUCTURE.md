# Novyraa - Modular PHP Architecture

This document outlines the new modular PHP structure for the Novyraa project.

## 📁 Project Structure

```
novyraa/
├── index.php                 # Home page (Hero + Social Proof)
├── features.php             # Features, Problem, How it Works
├── pricing.php              # Pricing, FAQ, Testimonials
├── integrations.php         # Integrations & Partnerships
├── faq.php                  # Frequently Asked Questions + Testimonials
├── how-it-works.php         # Step-by-step process
├── testimonials.php         # Customer success stories
├── about.php                # Company info, mission, team
├── login.php                # Login handler
├── signup.php               # Signup handler
├── dashboard.php            # User dashboard (after login)
├── logout.php               # Logout handler
├── config.php               # Configuration & settings
├── css/                     # Stylesheets
│   ├── bootstrap.min.css
│   ├── style.css
│   └── ...
├── js/                      # JavaScript files
│   ├── main.js
│   └── ...
├── img/                     # Images
├── include/                 # Reusable components
│   ├── common.php          # Database config & utility functions
│   ├── header.php          # Page header & navigation
│   ├── footer.php          # Page footer & scripts
│   ├── hero.php            # Hero section
│   ├── problem.php         # Problem statement section
│   ├── proof.php           # Social proof section
│   ├── features.php        # Features section
│   ├── how_it_works.php    # How it works section
│   ├── integrations.php    # Integrations section
│   ├── pricing.php         # Pricing plans section
│   ├── testimonials.php    # Customer testimonials section
│   ├── faq.php             # FAQ section
│   └── cta.php             # Call to action section
└── webfonts/               # Font files
```

## 🎯 Key Features of the New Architecture

### 1. **Multi-Page Structure**
Each major section is its own page with dedicated navigation. Users navigate between pages instead of scrolling one long page.

### 2. **Separation of Concerns**
Include files contain reusable sections that are composed into pages, keeping code DRY and maintainable.

### 3. **Reusable Components**
- `header.php` - Navigation bar on every page
- `footer.php` - Footer on every page
- `common.php` - Shared database and utility functions
- Section files can be included in multiple pages

### 4. **Clean Navigation**
- Links point to actual pages (features.php, pricing.php) instead of anchor links
- Better user experience and SEO
- Each page can have its own title and meta tags

## 📝 File Descriptions

### Core Pages (Multi-Page Structure)
- **index.php** - Home page with hero section and social proof
- **features.php** - Product features, problem statement, and how it works
- **pricing.php** - Pricing tiers, FAQ, and testimonials
- **integrations.php** - Partner integrations and call to action
- **faq.php** - Frequently asked questions with testimonials
- **how-it-works.php** - 3-step onboarding process with features
- **testimonials.php** - Customer success stories
- **about.php** - Company mission, vision, stats, and team
- **dashboard.php** - User dashboard after authentication
- **login.php** - Handles login form submission
- **signup.php** - Handles signup form submission
- **logout.php** - Destroys session and redirects

### Include Files
- **header.php** - Navbar, meta tags, and CSS links
- **footer.php** - Footer, login/signup modals, JavaScript
- **common.php** - Database functions and utilities
- **hero.php** - Hero section with dashboard demo
- **problem.php** - Problem statement with 3 pain points
- **proof.php** - Social proof statistics and logos
- **features.php** - 6 main product features
- **how_it_works.php** - 3-step onboarding process
- **integrations.php** - Partner integrations display
- **pricing.php** - Pricing tiers (Starter, Pro, Enterprise)
- **testimonials.php** - Customer success stories
- **faq.php** - Frequently asked questions
- **cta.php** - Final call to action section

## 🚀 How to Use

### Including Sections
In any PHP page, include sections like this:

```php
<?php
session_start();
require_once('include/common.php');
require_once('include/header.php');
require_once('include/features.php');
require_once('include/footer.php');
?>
```

### Using Database Functions
```php
// Get user by email
$user = getUserByEmail('user@example.com');

// Insert new user
insertUser('John Doe', 'john@example.com', 'password123');

// Update user
updateUser($id, 'Jane Doe', 'jane@example.com');

// Delete user
deleteUser($id);

// Get all users
$users = getAllUsers();
```

### Working with Sessions
```php
// Set flash message
setFlash('success', 'Operation completed!');

// Get flash message
$message = getFlash('success');

// Redirect
redirect('dashboard.php');
```

## 🔐 Security Features

1. **Password Hashing** - Using bcrypt via `password_hash()`
2. **SQL Injection Prevention** - All inputs sanitized with `sanitize()`
3. **Email Validation** - Using `validateEmail()`
4. **Session Management** - Secure session handling
5. **Input Validation** - Checkpoints on all forms

## 📊 Comparison with Original

### Original Structure
- Single large HTML file (1000+ lines)
- One-page scrolling interface
- All sections mixed together
- Hard to maintain and update
- No backend functionality

### New Multi-Page Structure
- Modular PHP files (each page 5-10 lines)
- Dedicated pages for each section
- Reusable include components
- Easy to maintain and update
- Database integration with authentication
- Better SEO and user experience
- Scalable architecture

## 🔄 Migration Guide

If you want to add this to other pages:

1. Copy the `include/` folder
2. Update your page to include sections:
   ```php
   <?php
   session_start();
   require_once('include/common.php');
   require_once('include/header.php');
   // Add your custom content
   require_once('include/footer.php');
   ?>
   ```
3. Update relative paths in `include/common.php` for database config
4. Ensure `css/`, `js/`, and `img/` folders are in parent directory

## 📚 Database Schema

Before using, create this table in your database:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## 🛠️ Future Enhancements

- Add API endpoints for frontend interactions
- Implement AI agent management database tables
- Add analytics tracking
- Create admin panel for content management
- Add email notification system
- Implement payment processing

## 📞 Support

For questions or issues with the new structure, refer to the `pmptm.org` folder for additional examples of how modules are organized.

---

**Version:** 2.0 (Modular PHP)  
**Last Updated:** 2025
