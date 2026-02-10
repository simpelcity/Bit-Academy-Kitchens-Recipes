# Bit Academy Kitchens & Recipes 🍳

Bit Academy Kitchens & Recipes is a web application for managing and sharing recipes across multiple kitchen spaces. It allows users to create accounts, browse kitchens, discover recipes, and collaborate with other culinary enthusiasts.

![License](https://img.shields.io/github/license/simpelcity/bit-academy-kitchens-recipes)
![GitHub issues](https://img.shields.io/github/issues/simpelcity/bit-academy-kitchens-recipes)
![GitHub pull requests](https://img.shields.io/github/issues-pr/simpelcity/bit-academy-kitchens-recipes)
![GitHub last commit](https://img.shields.io/github/last-commit/simpelcity/bit-academy-kitchens-recipes)

![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![HTML](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Sass](https://img.shields.io/badge/Sass-CC6699?style=for-the-badge&logo=sass&logoColor=white)
![Twig](https://img.shields.io/badge/Twig-339933?style=for-the-badge&logo=twig&logoColor=white)

## 📋 Table of Contents

- [Bit Academy Kitchens \& Recipes 🍳](#bit-academy-kitchens--recipes-)
  - [📋 Table of Contents](#-table-of-contents)
  - [ℹ️ About](#ℹ️-about)
  - [✨ Features](#-features)
  - [📦 Installation](#-installation)
    - [Option 1: Clone Repository](#option-1-clone-repository)
    - [Option 2: Download ZIP](#option-2-download-zip)
    - [Dependencies](#dependencies)
    - [Database](#database)
  - [⚙️ Configuration](#️-configuration)
    - [XAMPP](#xampp)
  - [🪲 Issues](#-issues)
  - [🤝 Contributing](#-contributing)
    - [Quick Contribution Steps](#quick-contribution-steps)

## ℹ️ About

Bit Academy Kitchens & Recipes is a full-stack web application built for culinary academies and cooking communities. The project provides a centralized platform where multiple kitchens can organize and share their recipes with students and staff.

## ✨ Features

- 🍽️ **Multi-Kitchen Support**: Manage multiple kitchen spaces with their own recipe collections.
- 📖 **Recipe Management**: Create, edit, and organize recipes with detailed information.
- 🔐 **User Authentication**: Secure account creation and login system for students and instructors.
- 👥 **Social Features**: Browse recipes, interact with content, and build a cooking community.
- 📱 **Responsive Design**: Modern, mobile-friendly interface built with Bootstrap and Sass.
- 🧩 **Template Engine**: Clean and maintainable views using Twig templating.

## 📦 Installation

### Option 1: Clone Repository

```bash
git clone git@github.com:simpelcity/Bit-Academy-Kitchens-Recipes.git
cd Bit-Academy-Kitchens-Recipes
```

### Option 2: Download ZIP

1.  Download the ZIP file from the GitHub repository.
2.  Extract the contents to your desired location.
3.  Navigate to the project location.

### Dependencies

Install the necessary dependencies with

``` bash
composer i
npm i
```

### Database

Run the code in `database/import.sql` in your [phpmyadmin](http://localhost/phpmyadmin) to create the database, after that, run the `seeder.php` with:

```bash
php database/seeder.php
```

so that all mockup data is inserted into the database.

## ⚙️ Configuration

### XAMPP

Change the DocumentRoot and Directory of your localhost or virtual host to the `/public` folder

## 🪲 Issues

1. Head over to the gitlab repository.
2. Click on the Issues tab and then on "New issue".
3. Fill in what the issue is, and submit it.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit pull requests with improvements or bug fixes.

### Quick Contribution Steps

1.  🍴 Fork the repository
2.  🌟 Create your feature branch (`git checkout -b feature/AmazingFeature`)
3.  ✅ Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4.  📤 Push to the branch (`git push origin feature/AmazingFeature`)
5.  🔃 Open a Pull Request