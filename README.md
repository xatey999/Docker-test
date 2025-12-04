<p align="center">
    <a href="https://laravel.com" target="_blank">
        <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
    </a>
</p>

<p align="center">
    <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
    <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
    <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

---

# 🚀 About This Application

This application is built **solely for self-learning and testing Docker containerization** with a Laravel project.  
It is not intended for production use.

### The goal of this project is to:
- Practice **Dockerizing** a Laravel app  
- Learn how to work with **Docker Compose**  
- Understand container networking, volumes, and image building  
- Explore local development setups inside containers  

---

# 🐳 Running the Application with Docker (Recommended)

### **1. Clone the repository**
```bash
git clone <your-repo-url>
cd <your-project-folder>

2. Copy the environment file
cp .env.example .env

3. Build and start the Docker containers
docker compose up -d --build

4. Install PHP dependencies inside the container
docker exec -it <php-container-name> composer install

5. Generate the application key
docker exec -it <php-container-name> php artisan key:generate

6. Run migrations (optional)
docker exec -it <php-container-name> php artisan migrate

7. Access the application

Open in your browser:

http://localhost

📘 About Laravel

Laravel is a web application framework with expressive, elegant syntax.
It provides tools such as:

Simple, fast routing

Dependency injection container

Multiple session & cache back-ends

Intuitive Eloquent ORM

Schema migrations

Background jobs

Real-time event broadcasting

Learn more: https://laravel.com/docs

🤝 Contributing

This project is for personal learning, but suggestions or improvements are welcome.

