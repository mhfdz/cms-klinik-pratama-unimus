# CMS Klinik Pratama UNIMUS

A modern Content Management System (CMS) for the Public Relations (Humas) team of Klinik Pratama UNIMUS.

---

## 📌 Overview

CMS Klinik Pratama is an internal web application designed to help the Public Relations team manage the complete content production workflow—from planning to publication.

---

## ✨ Features

### Authentication

- Login
- Register
- Forgot Password
- Profile Management

### Dashboard

- Content Statistics
- Upcoming Posts
- Today's Reminder
- Recent Content
- Performance Summary

### Content Management

- Create Content
- Edit Content
- Delete Content
- Search
- Filter
- Pagination
- Thumbnail Upload

### Workflow

- Idea
- Draft
- Design
- Review
- Revision
- Ready Upload
- Scheduled
- Published

---

## 🚀 Roadmap

- [x] Sprint 1 - Admin Layout
- [x] Sprint 2 - Content Management
- [x] Sprint 2.5 - Dashboard Integration
- [x] Sprint 3 - Workflow Management
- [ ] Sprint 3.5 - Activity Log
- [ ] Sprint 4 - Content Calendar
- [ ] Sprint 5 - Reminder
- [ ] Sprint 6 - Reports
- [ ] Sprint 7 - Media Library
- [ ] Sprint 8 - Role & Permission

---

## 🛠 Tech Stack

- Laravel 12
- PHP 8.3
- MySQL
- Blade
- Tailwind CSS
- Alpine.js
- Vite

---

## 📂 Project Structure

```text
app/
├── Enums/
├── Http/
├── Models/
├── Services/

resources/
├── views/
│   ├── layouts/
│   ├── components/
│   ├── dashboard.blade.php
│   └── contents/

database/
routes/
```

## 📦 Installation

```bash
git clone https://github.com/mhfdz/cms-klinik-pratama-unimus.git

cd cms-klinik-pratama-unimus

composer install

npm install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan storage:link

npm run dev

php artisan serve
```

---

## 👨‍💻 Development Workflow

```text
main
│
develop
│
feature/*
```

---

## 📄 License

Internal Project – Klinik Pratama UNIMUS.