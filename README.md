# 🔗 Laravel URL Shortener

A Laravel-based service that allows users to generate and manage short URLs.

---

## 📘 Overview

- The service allows users to **generate short URLs**.  
- The system **does not have multiple companies**.  
- Each **company can have multiple users**.  
- Each **user is neither an Admin nor a Member** — only a regular company user.

---



## 🧩 Key Features

- ✂️ Generate short and unique URLs  
- 📊 Track total hits for each URL  
- 🧍 Manage multiple users per company  
- 📁 View analytics (total URLs, hits, and users)  
- 📤 Export filtered data to Excel (using Maatwebsite Excel)  
- 🔐 Role-based access for company users  



## ⚙️ Tech Stack

- **Framework:** Laravel 12  
- **Database:** MySQL / SQLite  
- **Export:** Maatwebsite Excel  
- **Frontend:** Blade  

---

## 🚀 Setup

```bash
git clone https://github.com/your-username/url-shortener.git
cd url-shortener
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
