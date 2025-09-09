# MyCourse.lk - Sri Lanka's Largest Course Marketplace

A comprehensive Laravel-based educational platform that connects students with educational institutes and courses across Sri Lanka.

## 🎯 Project Overview

MyCourse.lk is a web application designed to serve as Sri Lanka's largest course marketplace, providing a platform where:

-   **Students** can search and discover courses from various educational institutes
-   **Educational Institutes** can register, manage their profiles, and list their courses
-   **Course Management** system for institutes to create, edit, and manage course offerings
-   **Advertisement System** for institutes to promote their courses
-   **Payment Integration** for course-related transactions
-   **Messaging System** for communication between institutes and students

## 🚀 Features

### For Students

-   **Course Search & Discovery**: Advanced search functionality with filters for category, study level, and university
-   **Educational Pathways**: Comprehensive pathway guidance from primary to doctorate level
-   **Institute Directory**: Browse and explore educational institutes
-   **Course Details**: Detailed course information including requirements, duration, and costs

### For Educational Institutes

-   **Institute Registration & Authentication**: Secure registration and login system
-   **Profile Management**: Complete institute profile management with logo, contact details, and information
-   **Course Management**: Create, edit, and manage course listings
-   **Advertisement System**: Create and manage course advertisements
-   **Payment Processing**: Integrated payment system for course-related transactions
-   **Message Management**: Handle inquiries and communications from students
-   **Dashboard**: Comprehensive dashboard for managing all institute activities

### System Features

-   **Responsive Design**: Mobile-friendly interface
-   **Search Functionality**: AJAX-powered search with real-time results
-   **User Authentication**: Secure login system with password reset functionality
-   **File Management**: Image upload and management for logos and course materials
-   **Email Integration**: Automated email notifications and communications

## 🛠️ Technology Stack

-   **Backend**: Laravel 10.x (PHP 8.1+)
-   **Frontend**: Blade Templates, Bootstrap, jQuery
-   **Database**: MySQL
-   **Authentication**: Laravel Sanctum
-   **Build Tools**: Vite
-   **CSS Framework**: Bootstrap 5
-   **JavaScript Libraries**: jQuery, Owl Carousel, Summernote Editor

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

-   PHP 8.1 or higher
-   Composer
-   Node.js and npm
-   MySQL
-   Web server (Apache/Nginx)

## 🔧 Installation

1. **Clone the repository**

    ```bash
    git clone <your-repository-url>
    cd website
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node.js dependencies**

    ```bash
    npm install
    ```

4. **Environment setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Database configuration**

    - Create a MySQL database
    - Update the `.env` file with your database credentials:
        ```env
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=your_database_name
        DB_USERNAME=your_username
        DB_PASSWORD=your_password
        ```

6. **Run database migrations**

    ```bash
    php artisan migrate
    ```

7. **Seed the database (optional)**

    ```bash
    php artisan db:seed
    ```

8. **Build frontend assets**

    ```bash
    npm run build
    ```

9. **Start the development server**
    ```bash
    php artisan serve
    ```

## 📁 Project Structure

```
website/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   ├── Mail/                # Email classes
│   └── Rules/               # Custom validation rules
├── config/                  # Configuration files
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── public/                  # Public assets
│   ├── css/                # Stylesheets
│   ├── js/                 # JavaScript files
│   └── image/              # Images and media
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # Source CSS files
│   └── js/                 # Source JavaScript files
├── routes/                 # Route definitions
└── storage/                # File storage
```

## 🗄️ Database Schema

The application uses the following main entities:

-   **Users**: Standard Laravel user authentication
-   **Institute**: Educational institute information
-   **InstituteLogin**: Institute authentication credentials
-   **Courses**: Course listings and details
-   **Advertisement**: Course advertisements
-   **Payment**: Payment transactions
-   **Message**: Communication between institutes and students

## 🚦 Usage

### For Students

1. Visit the homepage to search for courses
2. Use the search filters to narrow down results
3. Browse educational pathways
4. View institute profiles and course details

### For Educational Institutes

1. Register for an account
2. Complete your institute profile
3. Add and manage your courses
4. Create advertisements for your courses
5. Handle student inquiries through the messaging system

## 🔐 Authentication & Security

-   Laravel Sanctum for API authentication
-   CSRF protection on all forms
-   Password hashing and secure authentication
-   Middleware protection for authenticated routes
-   Custom password validation rules

## 📧 Email Configuration

The application includes email functionality for:

-   Password reset notifications
-   Course-related communications
-   System notifications

Configure your email settings in the `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

## 📦 Deployment

1. **Production environment setup**

    ```bash
    composer install --optimize-autoloader --no-dev
    npm run build
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

2. **Web server configuration**
    - Point your web server document root to the `public` directory
    - Ensure proper permissions for storage and bootstrap/cache directories

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions, please contact the development team or create an issue in the repository.

## 🔄 Version History

-   **v1.0.0** - Initial release with core functionality
    -   Institute registration and authentication
    -   Course management system
    -   Search and discovery features
    -   Advertisement system
    -   Payment integration
    -   Messaging system

---

**MyCourse.lk** - Empowering education in Sri Lanka through technology.
