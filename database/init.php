<?php
// Database initialization script

require_once __DIR__ . '/../config/config.php';

class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO('sqlite:' . DB_PATH);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    public static function init(): void
    {
        $db = self::getInstance();

        // Create database directory if it doesn't exist
        $dbDir = dirname(DB_PATH);
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0755, true);
        }

        // Execute schema
        $schema = file_get_contents(__DIR__ . '/schema.sql');
        $db->exec($schema);

        // Insert sample data
        self::insertSampleData();
    }

    private static function insertSampleData(): void
    {
        $db = self::getInstance();

        // Check if sample data already exists
        $stmt = $db->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        if ($result['count'] > 0) {
            return; // Sample data already exists
        }

        // Insert sample users
        $users = [
            [
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => ROLE_ADMIN,
                'subscription_status' => 'active',
                'email_verified' => true
            ],
            [
                'email' => 'user@example.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'first_name' => 'Premium',
                'last_name' => 'User',
                'role' => ROLE_USER,
                'subscription_status' => 'active',
                'email_verified' => true
            ],
            [
                'email' => 'free@example.com',
                'password' => password_hash('free123', PASSWORD_DEFAULT),
                'first_name' => 'Free',
                'last_name' => 'User',
                'role' => ROLE_FREE,
                'subscription_status' => 'inactive',
                'email_verified' => true
            ]
        ];

        $stmt = $db->prepare("
            INSERT INTO users (email, password_hash, first_name, last_name, role, subscription_status, email_verified)
            VALUES (:email, :password, :first_name, :last_name, :role, :subscription_status, :email_verified)
        ");

        foreach ($users as $user) {
            $stmt->execute($user);
        }

        echo "Database initialized with sample data.\n";
    }
}

// Run initialization if this script is called directly
if (basename(__FILE__) === basename($_SERVER['SCRIPT_NAME'])) {
    Database::init();
    echo "Database setup complete!\n";
}
