<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Task Solution

**Task 02 – Laravel MVC with Multiple Controller Methods**

This task demonstrates Laravel MVC pattern using a controller with multiple methods. 
Each method returns different Blade views and passes various data types.

**Implementation:**
- Created `HomeController` with four methods (index, about, features, team)
- Each method passes different data: strings, indexed arrays, associative arrays
- Used Blade loops (`@foreach`) to display array data
- Added simple styling with unique background colors for each page

**Files that i made changes to them or create them:**
- `HomeController.php` - Controller with four methods
- `web.php` - Route definitions
- Four Blade views with loops and basic CSS