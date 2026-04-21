<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="TailwindCSS">
  <img src="https://img.shields.io/badge/PWA-Progressive%20Web%20App-5A0FC8?style=for-the-badge&logo=pwa&logoColor=white" alt="PWA">
</p>

<h1 align="center">Galeri Sekolah Digital</h1>
<p align="center">
  <strong>Modern Digital Gallery Platform for Educational Institutions</strong><br>
  Built with Laravel 12, PWA Technology, and AI-Powered Features
</p>

<p align="center">
  <a href="#demo">Demo</a> |
  <a href="#features">Features</a> |
  <a href="#tech-stack">Tech Stack</a> |
  <a href="#installation">Installation</a> |
  <a href="#contact">Contact</a>
</p>

---

## About This Project

**Galeri Sekolah Digital** is a comprehensive web application designed specifically for educational institutions to manage, showcase, and archive their digital content. This platform demonstrates modern web development capabilities with enterprise-grade features including Progressive Web App (PWA) technology, AI-powered chatbot assistance, real-time analytics, and multi-role user management.

### Key Highlights
- **Enterprise-Ready Architecture** built on Laravel 12
- **Progressive Web App** with offline capabilities
- **AI Chatbot** for 24/7 user assistance
- **Real-Time Analytics** dashboard for performance monitoring
- **Multi-Role System** with granular permissions
- **Responsive Design** optimized for all devices

---

## Demo

### **Live Demo Video**
[![Watch Demo Video](https://img.shields.io/badge/Watch%20Demo-Video-red?style=for-the-badge&logo=youtube&logoColor=white)](https://drive.google.com/file/d/YOUR_DEMO_VIDEO_ID/view?usp=sharing)

*Click the badge above to watch the full demo video showcasing all features*

### **Screenshots**

#### Gallery View
![Gallery](https://via.placeholder.com/800x400/3B82F6/FFFFFF?text=Interactive+Gallery+with+Like+%26+Comment)

#### Analytics Dashboard
![Analytics](https://via.placeholder.com/800x400/10B981/FFFFFF?text=Real-Time+Analytics+Dashboard)

#### Mobile PWA
![Mobile](https://via.placeholder.com/400x800/8B5CF6/FFFFFF?text=PWA+Mobile+Experience)

---

## Features

### **Core Features**
- **Interactive Gallery System** with like, comment, and download functionality
- **Multi-Role User Management** (Admin, Teacher, Student)
- **Progressive Web App** with install and offline capabilities
- **AI Chatbot Assistant** for 24/7 user support
- **Real-Time Analytics** dashboard with visitor insights
- **Responsive Design** optimized for mobile and desktop
- **Dark Mode** support for better user experience

### **Advanced Features**
- **Content Management** for photos, teacher profiles, extracurricular activities
- **School Information** system with announcements and updates
- **Contact Management** with message handling
- **File Upload** with optimized storage and delivery
- **Search & Filter** functionality for easy content discovery
- **Social Sharing** capabilities for content promotion

### **Technical Features**
- **RESTful API** architecture
- **Database Migrations** with version control
- **Authentication & Authorization** with Laravel Sanctum
- **Caching System** for performance optimization
- **Error Handling** and logging
- **Security Features** (CSRF, XSS protection, input validation)

---

## Tech Stack

### **Backend**
- **Framework**: Laravel 12.0
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0
- **Authentication**: Laravel Sanctum
- **Package Management**: Composer
- **Testing**: PHPUnit

### **Frontend**
- **CSS Framework**: TailwindCSS 4.0
- **Build Tool**: Vite 7.0.4
- **JavaScript**: ES6+ with Axios
- **PWA**: Laravel PWA Package
- **Icons**: Font Awesome 6.4.0

### **Development Tools**
- **Environment**: Laravel Sail (Docker)
- **Code Formatting**: Laravel Pint
- **Log Management**: Laravel Pail
- **Testing**: PHPUnit with Faker
- **Version Control**: Git

---

## Installation

### **Prerequisites**
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or MariaDB
- Node.js 18+ (for frontend assets)
- Git

### **Step-by-Step Installation**

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/galeri-sekolah.git
   cd galeri-sekolah
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   ```bash
   # Edit .env file with your database credentials
   DB_DATABASE=galeri_sekolah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   # Or use the development environment
   composer run dev
   ```

### **Default Login Credentials**
- **Admin**: `admin@example.com` / `password`
- **User**: `user@example.com` / `password`

---

## Project Structure

```
galeri-sekolah/
|
|--- app/
|   |--- Http/Controllers/
|   |   |--- Web/              # User-facing controllers
|   |   |--- Admin/            # Admin controllers
|   |   |--- Api/              # API endpoints
|   |--- Models/               # Eloquent models
|   |--- Services/             # Business logic
|
|--- resources/views/
|   |--- layouts/             # Master templates
|   |--- guest/               # Public pages
|   |--- user/                # Authenticated user pages
|   |--- admin/               # Admin dashboard
|   |--- components/          # Reusable components
|
|--- database/
|   |--- migrations/          # Database schema
|   |--- seeders/             # Sample data
|
|--- public/
|   |--- storage/             # Uploaded files
|   |--- manifest.json        # PWA configuration
|   |--- serviceworker.js     # PWA service worker
|
|--- tests/                   # Test suites
```

---

## API Documentation

### **Authentication Endpoints**
- `POST /login` - User authentication
- `POST /register` - User registration
- `POST /logout` - User logout

### **Gallery Endpoints**
- `GET /api/photos` - List all photos
- `POST /api/photos` - Upload photo (admin only)
- `POST /api/photos/{id}/like` - Like/unlike photo
- `POST /api/photos/{id}/comment` - Add comment

### **Analytics Endpoints**
- `GET /api/analytics/visits` - Visitor statistics
- `GET /api/analytics/popular` - Popular content
- `GET /api/analytics/export` - Export data

---

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

### **Development Guidelines**
- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Use conventional commit messages

---

## Performance & Security

### **Performance Features**
- **Caching Strategy** with Redis
- **Image Optimization** and lazy loading
- **Database Query Optimization**
- **Asset Minification** and compression
- **CDN Ready** architecture

### **Security Features**
- **CSRF Protection** on all forms
- **XSS Prevention** with input sanitization
- **SQL Injection Protection** with Eloquent ORM
- **Rate Limiting** on API endpoints
- **Secure File Upload** with validation

---

## Browser Support

- **Chrome** 80+
- **Firefox** 75+
- **Safari** 13+
- **Edge** 80+
- **Mobile Browsers** (iOS Safari, Android Chrome)

---

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## Contact

### **Developer Information**
- **Name**: Muhammad Raihan
- **Email**: muhammadraihan9222@gmail.com
- **Portfolio**: [GitHub Profile](https://github.com/yourusername)

### **Project Links**
- **Live Demo**: [Coming Soon]
- **Documentation**: [Wiki](https://github.com/yourusername/galeri-sekolah/wiki)
- **Issues**: [GitHub Issues](https://github.com/yourusername/galeri-sekolah/issues)
- **Discussions**: [GitHub Discussions](https://github.com/yourusername/galeri-sekolah/discussions)

### **Connect With Me**
- **LinkedIn**: [Your LinkedIn Profile]
- **Twitter**: [@yourusername]
- **Website**: [Your Personal Website]

---

## Acknowledgments

- **Laravel Team** for the amazing framework
- **TailwindCSS Team** for the utility-first CSS framework
- **Open Source Community** for inspiration and support

---

<p align="center">
  <strong>Thank you for checking out my project! If you find it helpful, please give it a star! </strong> 
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Made%20with%20%E2%99%A5%20by%20Muhammad%20Raihan-red?style=for-the-badge" alt="Made with love">
</p>
