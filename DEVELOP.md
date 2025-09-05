# Development Guide

This guide covers setting up the development environment, coding standards, and development workflows for the SaaS PHP Template.

## Prerequisites

Before you begin, ensure you have the following installed:

- **Docker & Docker Compose** (recommended)
- **PHP 8.1+** (if running locally)
- **Composer** (PHP dependency manager)
- **Node.js 16+ & npm** (for frontend assets)
- **Git**

## Quick Setup with Docker

### 1. Clone and Setup

```bash
# Clone the repository
git clone https://github.com/yourusername/saas-php-template.git
cd saas-php-template

# Copy environment file
cp env.example .env
```

### 2. Configure Environment

Edit the `.env` file with your development settings:

```env
# Application Configuration
APP_ENV=development
APP_URL=http://localhost:8080

# Database Configuration
DB_PATH=./database/app.db

# OAuth Configuration (optional for development)
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here

# Stripe Configuration (optional for development)
STRIPE_PUBLISHABLE_KEY=your_stripe_publishable_key_here
STRIPE_SECRET_KEY=your_stripe_secret_key_here
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret_here
```

### 3. Start Development Environment

```bash
# Start all services
docker-compose up -d

# View logs
docker-compose logs -f app
```

### 4. Access the Application

- **Application**: http://localhost:8080
- **MailHog** (email testing): http://localhost:8025

## Local Development Setup

If you prefer to run the application locally without Docker:

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 2. Set up Database

```bash
# Initialize SQLite database
php database/init.php
```

### 3. Build Assets

```bash
# Build CSS for development
npm run dev

# Or build for production
npm run build
```

### 4. Start Development Server

```bash
# Start PHP built-in server
php -S localhost:8080 -t public/

# In another terminal, watch for CSS changes
npm run dev
```

## Development Workflow

### 1. Branching Strategy

```bash
# Create a feature branch
git checkout -b feature/your-feature-name

# Make your changes
# ... code changes ...

# Commit your changes
git add .
git commit -m "Add your feature description"

# Push to your branch
git push origin feature/your-feature-name
```

### 2. Code Standards

This project follows PSR-12 coding standards:

```bash
# Check code style
./vendor/bin/phpcs src/

# Fix code style issues automatically
./vendor/bin/phpcbf src/
```

### 3. Testing

```bash
# Run tests (when implemented)
./vendor/bin/phpunit

# Run specific test file
./vendor/bin/phpunit tests/Feature/AuthTest.php
```

## Project Structure Details

### Controllers

Controllers handle HTTP requests and return responses:

```php
<?php
namespace App\Controllers;

use Symfony\Component\HttpFoundation\Request;

class ExampleController extends BaseController
{
    public function index(Request $request)
    {
        // Handle GET request
        return $this->render('example/index', [
            'data' => 'value'
        ]);
    }

    public function store(Request $request)
    {
        // Handle POST request
        if ($this->isPost()) {
            // Process form data
            $this->flash('success', 'Item created successfully');
            return $this->redirect('/example');
        }
    }
}
```

### Models

Models handle database operations:

```php
<?php
namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy(['email' => $email]);
    }

    public function create(array $data): int
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->insert($data);
    }
}
```

### Middleware

Middleware processes requests before they reach controllers:

```php
<?php
namespace App\Middleware;

use App\Utils\Auth;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuthMiddleware
{
    public function handle(Request $request, array $roles = []): ?RedirectResponse
    {
        if (!Auth::check()) {
            return new RedirectResponse('/login');
        }
        return null;
    }
}
```

### Views and Templates

Templates use PHP with some helper functions:

```php
<?php $title = 'Dashboard'; ?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <?php if (isset($user)): ?>
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h2>
            <p>Your account type: <span class="font-medium"><?php echo htmlspecialchars($user['role']); ?></span></p>
        </div>
    <?php endif; ?>
</div>
```

## Database Management

### Schema Changes

To modify the database schema:

1. Update `database/schema.sql`
2. Create a migration script in `database/migrations/`
3. Update the `Database::init()` method if needed

### Sample Data

Add sample data in `database/init.php`:

```php
private static function insertSampleData(): void
{
    $db = self::getInstance();

    // Check if sample data already exists
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    if ($result['count'] > 0) {
        return;
    }

    // Insert your sample data here
    // ...
}
```

## Frontend Development

### CSS with Tailwind

Add custom styles in `assets/css/main.css`:

```css
@layer components {
  .btn-custom {
    @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md;
  }
}
```

### JavaScript

Add custom JavaScript in `public/js/app.js`:

```javascript
// Custom functionality
function customFunction() {
    // Your code here
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    customFunction();
});
```

### HTMX Integration

Use HTMX for dynamic content:

```html
<button hx-get="/api/data" hx-target="#result" hx-swap="innerHTML">
    Load Data
</button>
<div id="result"></div>
```

### Alpine.js Components

Use Alpine.js for reactive components:

```html
<div x-data="{ open: false }">
    <button @click="open = !open">Toggle</button>
    <div x-show="open" x-transition>
        Content here...
    </div>
</div>
```

## Authentication & Authorization

### User Roles

The application supports three user roles:

- **Admin**: Full system access
- **User**: Premium features with active subscription
- **Free**: Basic features only

### Checking Permissions

```php
use App\Utils\Auth;

// Check if user is logged in
if (Auth::check()) {
    $user = Auth::user();
}

// Check user role
if (Auth::hasRole(ROLE_ADMIN)) {
    // Admin only code
}

// Check multiple roles
if (Auth::hasAnyRole([ROLE_USER, ROLE_ADMIN])) {
    // Premium user code
}
```

## API Development

### RESTful Endpoints

Create API endpoints in controllers:

```php
public function apiEndpoint(Request $request)
{
    // Handle API request
    $data = ['status' => 'success', 'data' => []];

    return $this->json($data);
}
```

### Authentication for APIs

```php
public function protectedApiEndpoint(Request $request)
{
    // Check authentication
    if (!Auth::check()) {
        return $this->json(['error' => 'Unauthorized'], 401);
    }

    // Your API logic here
}
```

## Testing

### Unit Tests

```php
<?php
use PHPUnit\Framework\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    public function testCanCreateUser()
    {
        $userModel = new User();

        $userId = $userModel->create([
            'email' => 'test@example.com',
            'first_name' => 'Test',
            'last_name' => 'User',
            'password' => 'password123'
        ]);

        $this->assertIsInt($userId);
    }
}
```

### Feature Tests

```php
<?php
use App\Controllers\AuthController;
use Symfony\Component\HttpFoundation\Request;

class AuthTest extends TestCase
{
    public function testUserCanLogin()
    {
        $controller = new AuthController();
        $request = Request::create('/login', 'POST', [
            'email' => 'user@example.com',
            'password' => 'user123'
        ]);

        $response = $controller->handleLogin($request);

        $this->assertEquals(302, $response->getStatusCode());
    }
}
```

## Debugging

### Enable Debug Mode

In development, error reporting is enabled by default. Check `config/config.php`:

```php
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
```

### Xdebug with Docker

Xdebug is pre-configured in the development Docker setup. Configure your IDE to connect to `localhost:9003`.

### Logging

Use the activity logger for debugging:

```php
use App\Utils\ActivityLogger;

ActivityLogger::log($userId, 'debug_action', 'Debug information');
```

## Deployment

### Development to Production

1. **Environment Variables**
   ```bash
   cp .env .env.production
   # Edit production values
   ```

2. **Build Assets**
   ```bash
   npm run build
   ```

3. **Optimize Composer**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

4. **Database Migration**
   ```bash
   php database/init.php
   ```

### Docker Production

```bash
# Build and deploy
docker-compose -f docker-compose.prod.yml up -d --build
```

## Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   # Fix database permissions
   chmod 777 database/
   chmod 666 database/app.db
   ```

2. **Assets Not Loading**
   ```bash
   # Rebuild assets
   npm run build-css
   ```

3. **Database Connection Issues**
   ```bash
   # Reset database
   rm database/app.db
   php database/init.php
   ```

4. **Docker Issues**
   ```bash
   # Restart containers
   docker-compose down
   docker-compose up -d --build
   ```

### Getting Help

- Check the [README.md](README.md) for general information
- Review existing issues on GitHub
- Create a new issue with detailed information
- Include error messages, environment details, and steps to reproduce

## Performance Optimization

### Database Optimization

```php
// Use indexes for frequently queried columns
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
```

### Caching

```php
// Implement caching for expensive operations
$user = $cache->get('user_' . $userId);
if (!$user) {
    $user = $userModel->find($userId);
    $cache->set('user_' . $userId, $user, 3600);
}
```

### Asset Optimization

```bash
# Minify assets for production
npm run build

# Enable gzip compression in nginx
gzip on;
gzip_types text/css text/javascript application/javascript;
```

## Security Checklist

- [ ] Environment variables are not committed
- [ ] Database credentials are secure
- [ ] CSRF tokens are validated
- [ ] User input is sanitized
- [ ] Passwords are hashed
- [ ] Session security is enabled
- [ ] HTTPS is enforced in production
- [ ] Security headers are set
