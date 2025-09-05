# SaaS PHP Template

A modern, scalable SaaS application template built with PHP 8.1, Tailwind CSS, HTMX, and Alpine.js. Features authentication, role-based access control, Stripe integration, and Docker support.

## Features

- **Modern PHP 8.1+** with clean architecture
- **SQLite Database** with migrations and models
- **Authentication System** with login/password and Google OAuth
- **Role-Based Access Control** (Admin, User, Free User)
- **Stripe Integration** for payments and subscriptions
- **Responsive UI** with Tailwind CSS
- **Interactive Components** with HTMX and Alpine.js
- **Docker Support** for easy development and deployment
- **Production Ready** with security best practices

## Quick Start

### Option 1: Docker (Recommended)

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/saas-php-template.git
   cd saas-php-template
   ```

2. **Set up environment variables**
   ```bash
   cp env.example .env
   # Edit .env with your configuration
   ```

3. **Start with Docker Compose**
   ```bash
   docker-compose up -d
   ```

4. **Access the application**
   - App: http://localhost:8080
   - MailHog (email testing): http://localhost:8025

### Option 2: Local Development

1. **Install dependencies**
   ```bash
   # Install PHP dependencies
   composer install

   # Install Node dependencies
   npm install
   ```

2. **Set up the database**
   ```bash
   php database/init.php
   ```

3. **Build assets**
   ```bash
   npm run build-css
   ```

4. **Start development server**
   ```bash
   php -S localhost:8080 -t public/
   ```

## Project Structure

```
├── config/                 # Configuration files
├── database/              # Database schema and initialization
├── docker/                # Docker files
├── public/                # Public web root
│   ├── css/              # Compiled CSS
│   └── js/               # JavaScript files
├── src/                   # Application source code
│   ├── Controllers/      # HTTP controllers
│   ├── Models/           # Database models
│   ├── Middleware/       # HTTP middleware
│   ├── Utils/            # Utility classes
│   └── Views/            # View templates
├── templates/            # HTML templates
├── assets/               # Source assets
│   ├── css/             # Tailwind CSS
│   └── js/              # JavaScript
├── composer.json         # PHP dependencies
├── package.json          # Node dependencies
└── docker-compose.yml    # Docker configuration
```

## Environment Configuration

Create a `.env` file with the following variables:

```env
# Application Configuration
APP_ENV=development
APP_URL=http://localhost:8080

# Database Configuration
DB_PATH=./database/app.db

# OAuth Configuration
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here

# Stripe Configuration
STRIPE_PUBLISHABLE_KEY=your_stripe_publishable_key_here
STRIPE_SECRET_KEY=your_stripe_secret_key_here
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret_here

# Security
CSRF_SECRET=your_random_secret_key_here
```

## User Roles

The application supports three user roles:

- **Admin**: Full access to all features and admin panel
- **User**: Premium features with active subscription
- **Free**: Basic features, upgrade required for premium content

### Sample Users

- **Admin**: admin@example.com / admin123
- **Premium User**: user@example.com / user123
- **Free User**: free@example.com / free123

## Development

### Available Commands

```bash
# Build CSS for production
npm run build

# Watch CSS changes during development
npm run dev

# Initialize/reset database
php database/init.php
```

### Code Style

This project follows PSR-12 coding standards. Use the following tools:

```bash
# Install PHP CodeSniffer
composer require --dev squizlabs/php_codesniffer

# Check code style
./vendor/bin/phpcs src/

# Fix code style issues
./vendor/bin/phpcbf src/
```

## Deployment

See [DEPLOY.md](DEPLOY.md) for detailed deployment instructions.

### Quick Production Setup

1. **Build for production**
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```

2. **Configure environment**
   ```bash
   cp env.example .env
   # Edit .env for production
   ```

3. **Deploy with Docker**
   ```bash
   docker-compose -f docker-compose.prod.yml up -d
   ```

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout
- `GET /auth/google` - Google OAuth login

### Protected Routes
- `GET /dashboard` - User dashboard
- `GET /premium` - Premium content (requires subscription)
- `GET /admin` - Admin dashboard (admin only)

## Database Schema

The application uses SQLite with the following main tables:

- `users` - User accounts and profiles
- `sessions` - User sessions
- `subscriptions` - Stripe subscriptions
- `payments` - Payment history
- `activity_log` - User activity tracking

## Security Features

- CSRF protection
- SQL injection prevention with PDO
- XSS protection with output escaping
- Secure password hashing with bcrypt
- Session security
- Input validation and sanitization

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions:
- Create an issue on GitHub
- Check the [documentation](docs/)
- Email: support@yourdomain.com

## Roadmap

- [ ] Multi-tenant support
- [ ] API documentation
- [ ] Email templates
- [ ] Admin analytics dashboard
- [ ] Mobile app API
- [ ] Webhook handlers
- [ ] Backup system
- [ ] Monitoring and logging
