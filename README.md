# The Aulab Post

A full-stack editorial and publishing web platform built with **Laravel**, **PHP**, **MySQL**, and **Bootstrap**. The application implements multi-role content management, editorial review workflows, dynamic search, and automated email notifications for job applications.

## Key Features

* **Authentication & Role-Based Access Control:** Secure user registration and login supporting distinct roles and permissions (readers, writers, revisors, and administrators).
* **Article Management & SEO:** Full CRUD operations for articles, category organization, automatic SEO-friendly URL slug generation, and dynamic reading-time estimation.
* **Editorial Review Dashboard:** Dedicated revisor workspace to inspect submitted articles, approve or reject content (`is_accepted` workflow), and manage publication status.
* **Dynamic Search:** Full-text filtering and search functionality across published articles.
* **Careers Portal & Automated Emails:** Integrated "Work with Us" application flow with automated email notifications configured and tested via **Mailtrap**.

## Tech Stack

* **Backend:** PHP 8, Laravel, Eloquent ORM, Composer
* **Frontend:** Blade Templates, HTML5, CSS3, Bootstrap, JavaScript, Vite
* **Database:** MySQL / SQLite
* **Mail & Dev Tools:** Mailtrap SMTP, Git, GitHub

## Local Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/rodaprosperi/samuele_roda_prosperi_the_aulab_post.git
   cd samuele_roda_prosperi_the_aulab_post
   ```

2. **Install backend and frontend dependencies:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set your local database (`DB_*`) and SMTP mail (`MAIL_*`) credentials inside the `.env` file.

4. **Run migrations and start the development server:**
   ```bash
   php artisan migrate
   php artisan serve
   ```
