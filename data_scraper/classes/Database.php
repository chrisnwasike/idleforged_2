<?php
/**
 * Database.php — PDO Singleton Connection Manager
 *
 * Provides a single shared PDO instance across the application.
 * All queries must use prepared statements — no raw interpolation.
 */

class Database
{
    /** @var Database|null Singleton instance */
    private static ?Database $instance = null;

    /** @var PDO Active PDO connection */
    private PDO $pdo;

    /**
     * Private constructor — use Database::getInstance() instead.
     * Builds DSN from config constants and sets secure PDO options.
     */
    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Throw PDOException on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // Return associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                     // Real prepared statements
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Never leak credentials or internal errors to the browser
            error_log('[DB] Connection failed: ' . $e->getMessage());
            throw new RuntimeException('Database connection failed. Check server logs.');
        }
    }

    /**
     * Returns the singleton Database instance.
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Returns the raw PDO object for direct use.
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // ─── Convenience Query Helpers ─────────────────────────────────────────

    /**
     * Execute a prepared query and return all rows.
     *
     * @param string $sql    Parameterised SQL
     * @param array  $params Bound parameters
     * @return array         All matching rows
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Execute a prepared query and return a single row.
     *
     * @param string $sql
     * @param array  $params
     * @return array|false
     */
    public function fetchOne(string $sql, array $params = []): array|false
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Execute a prepared statement (INSERT / UPDATE / DELETE).
     *
     * @param string $sql
     * @param array  $params
     * @return int Rows affected
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Returns the last auto-increment ID after an INSERT.
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Begin a transaction.
     */
    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    /**
     * Commit current transaction.
     */
    public function commit(): void
    {
        $this->pdo->commit();
    }

    /**
     * Roll back current transaction.
     */
    public function rollBack(): void
    {
        $this->pdo->rollBack();
    }

    /** Block cloning and unserialization to preserve the singleton */
    private function __clone() {}
    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize singleton Database.');
    }
}
