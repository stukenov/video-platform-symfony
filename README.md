# Video Platform Symfony

A lightweight video platform built with Symfony components and Cycle ORM. This project demonstrates a minimal yet functional approach to building PHP web applications with modern tools and practices.

## Features

- **Symfony Components**: Built with Symfony HttpFoundation for request/response handling
- **Cycle ORM**: Modern PHP DataMapper ORM for database operations
- **Doctrine ORM Support**: Alternative ORM integration available
- **SQLite Support**: Lightweight database for development and small deployments
- **Minimal Architecture**: Clean and simple codebase structure
- **PSR Standards**: Follows PHP Standards Recommendations
- **Composer Integration**: Modern dependency management

## Tech Stack

- **Framework Components**: Symfony HttpFoundation, Symfony Cache
- **ORM**: Cycle ORM / Doctrine ORM
- **Language**: PHP 8.2+
- **Database**: SQLite (default), MySQL/PostgreSQL compatible
- **Dependency Manager**: Composer

## Prerequisites

- PHP 8.2 or higher
- Composer 2.x
- SQLite (for development) or MySQL/PostgreSQL (for production)
- Web server (Apache/Nginx) or PHP built-in server

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/stukenov/video-platform-symfony.git
cd video-platform-symfony
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
# Edit .env with your configuration
```

### 4. Set Up Database

For SQLite (default):
```bash
# Database file will be created automatically
touch data.db
chmod 664 data.db
```

For MySQL/PostgreSQL, update `.env`:
```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=video_platform
DB_USER=your_username
DB_PASSWORD=your_password
DB_DRIVER=mysql
```

### 5. Run the Application

Using PHP built-in server:
```bash
cd public
php -S localhost:8000
```

Or configure Apache/Nginx to point to the `public/` directory.

## Project Structure

```
video-platform-symfony/
├── composer.json       # Composer dependencies
├── config/            # Configuration files
│   └── doctrine.php   # Doctrine ORM config
├── public/            # Web root
│   ├── index.php     # Main entry point
│   └── articles/     # Article module
│       ├── index.php # List articles
│       └── view.php  # View single article
└── vendor/           # Composer dependencies
```

## Configuration

### Database Setup

The application uses Cycle ORM by default. To configure the database, edit your `.env` file:

```env
# For SQLite
DB_DRIVER=sqlite
DB_PATH=data.db

# For MySQL
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=video_platform
DB_USER=username
DB_PASSWORD=password
```

### Using Doctrine ORM

If you prefer Doctrine ORM, configure it in `config/doctrine.php`:

```php
<?php

use Doctrine\ORM\Tools\Setup;
use Doctrine\ORM\EntityManager;

$paths = [__DIR__ . '/../src/Entity'];
$isDevMode = true;

$dbParams = [
    'driver'   => 'pdo_mysql',
    'host'     => getenv('DB_HOST'),
    'dbname'   => getenv('DB_NAME'),
    'user'     => getenv('DB_USER'),
    'password' => getenv('DB_PASSWORD'),
];

$config = Setup::createAttributeMetadataConfiguration($paths, $isDevMode);
$entityManager = EntityManager::create($dbParams, $config);
```

## Usage

### Basic Routing

The application uses file-based routing. Each PHP file in `public/` is a route:

- `GET /` → `public/index.php`
- `GET /articles/` → `public/articles/index.php`
- `GET /articles/view.php?id=1` → `public/articles/view.php`

### Creating New Routes

Create a new PHP file in the `public/` directory:

```php
<?php
// public/videos/index.php

require dirname(__DIR__) . '/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Response;

$response = new Response('Video List', 200, ['Content-Type' => 'text/html']);
$response->send();
```

### Working with Requests

Use Symfony's Request object:

```php
<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

$request = Request::createFromGlobals();
$id = $request->query->get('id');
$name = $request->request->get('name');

$response = new Response("ID: $id, Name: $name");
$response->send();
```

### Working with Database (Cycle ORM)

```php
<?php

use Cycle\Database\DatabaseManager;
use Cycle\Database\Config\DatabaseConfig;

$dbal = new DatabaseManager(new DatabaseConfig([
    'default' => 'default',
    'databases' => [
        'default' => ['connection' => 'sqlite']
    ],
    'connections' => [
        'sqlite' => [
            'driver'  => 'sqlite',
            'connection' => 'sqlite:data.db',
        ]
    ]
]));

$db = $dbal->database('default');
$users = $db->select()->from('users')->fetchAll();
```

## Development

### Running Tests

```bash
composer test
# or
vendor/bin/phpunit
```

### Code Style

Follow PSR-12 coding standards:

```bash
composer cs-check
composer cs-fix
```

### Adding Dependencies

```bash
composer require package/name
```

Common packages:
- `symfony/routing` - For advanced routing
- `symfony/serializer` - For data serialization
- `twig/twig` - For templating
- `symfony/validator` - For validation

## Extending the Application

### Adding Templates (Twig)

1. Install Twig:
```bash
composer require twig/twig
```

2. Create template directory:
```bash
mkdir templates
```

3. Use in your routes:
```php
<?php
require __DIR__ . '/vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader);

echo $twig->render('index.html.twig', ['name' => 'Video Platform']);
```

### Adding Full Symfony Framework

To upgrade to full Symfony:

```bash
composer require symfony/symfony
composer require symfony/maker-bundle --dev
```

Then follow Symfony's directory structure and configuration.

## Production Deployment

### Performance Optimization

1. Enable OPcache in `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
```

2. Use a production database (MySQL/PostgreSQL)

3. Configure proper error handling:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

### Web Server Configuration

#### Apache (.htaccess in public/)

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx

```nginx
server {
    listen 80;
    server_name example.com;
    root /path/to/project/public;

    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

## Troubleshooting

### Permission Errors

```bash
chmod -R 755 public/
chmod 664 data.db  # for SQLite
```

### Database Connection Issues

- Verify database credentials in `.env`
- Check database server is running
- Ensure database exists and user has permissions

### Composer Issues

```bash
composer clear-cache
composer install --no-cache
```

## Migration to Full Symfony

To migrate to a full Symfony application:

1. Install Symfony CLI:
```bash
symfony new full-project --version=lts
```

2. Copy your code to the new structure
3. Update composer.json with your dependencies
4. Configure services.yaml and routes

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## Resources

- [Symfony Documentation](https://symfony.com/doc/current/index.html)
- [Cycle ORM Documentation](https://cycle-orm.dev/)
- [Doctrine ORM Documentation](https://www.doctrine-project.org/)
- [PHP The Right Way](https://phptherightway.com/)

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Author

Copyright (c) 2025 Saken Tukenov

## Acknowledgments

- Built with Symfony Components
- Database handling with Cycle ORM and Doctrine ORM
- Following PHP best practices and PSR standards
