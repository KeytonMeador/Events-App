<?php
// Admin Model - Handles authentication and admin user database operations

require_once __DIR__ . '/../config.php';

class Admin
{
    /**
     * findByUsername() - Find an admin user by username
     * 
     * @param string $username The admin username
     * @return array|false Admin record or false if not found
     */
    public static function findByUsername($username)
    {
        $pdo = getPDO();
        // Uses prepared statement to prevent SQL injection
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :username');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    /**
     * verifyCredentials() - Verify admin login credentials
     * Checks username exists and verifies password using bcrypt hashing
     * 
     * @param string $username The username to check
     * @param string $password The plaintext password to verify
     * @return bool True if credentials are valid
     */
    public static function verifyCredentials($username, $password)
    {
        $admin = self::findByUsername($username);
        if (!$admin) return false;
        
        // Use password_verify() to securely compare the plaintext password
        // against the bcrypt hash stored in the database
        return password_verify($password, $admin['password_hash']);
    }
}
