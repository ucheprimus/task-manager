# 🚀 Laravel Task Manager

A modern, feature-rich task management application built with Laravel 11, featuring drag & drop reordering, project organization, and user authentication.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3+-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

## ✨ Features

### ✅ Core Features
- **Task Management**: Create, read, update, delete tasks
- **Drag & Drop Reordering**: Visually rearrange tasks with instant priority updates
- **Automatic Priority**: Tasks auto-number (#1 at top) and reorder intelligently
- **MySQL Database**: Persistent storage with proper relationships

### 🎯 Bonus Features
- **Project Organization**: Group tasks by projects
- **Project Filtering**: View tasks by project with dropdown filter
- **User Authentication**: Secure login/registration system
- **Responsive Design**: Mobile-friendly Bootstrap 5 interface
- **Pagination**: Handle large task lists efficiently
- **Real-time Updates**: AJAX-powered drag & drop without page reloads

## 📋 Requirements

- **PHP**: 8.3 or higher
- **Composer**: Latest version
- **MySQL**: 5.7 or higher
- **Node.js**: 18+ (for asset compilation)
- **Laravel**: 12.x

## 🚀 Quick Installation

### 1. Clone & Setup
```bash
# Clone the repository
git clone https://github.com/ucheprimus/task-manager.git
cd task-manager

# Install PHP dependencies
composer install

# Install NPM dependencies
npm install


# migrate your tables
php artisan migrate


# Seed databasee
php artisan db:seed

# Gnerate your key,
php artisan key:generate

# Build frontend assets
npm run 

