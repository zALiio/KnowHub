<?php
declare(strict_types=1);

final class Database
{
    private static ?self $instance = null;
    private PDO $connection;

    private function __construct()
    {
        $config = require __DIR__ . "/config.php";
        $local = __DIR__ . "/config.local.php";
        if (is_file($local)) {
            $config = array_merge($config, require $local);
        }

        $dsn = sprintf(
            "mysql:host=%s;dbname=%s;charset=%s",
            $config["db_host"],
            $config["db_name"],
            $config["db_charset"],
        );
        $this->connection = new PDO($dsn, $config["db_user"], $config["db_pass"], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    public function connection(): PDO
    {
        return $this->connection;
    }

    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new LogicException("The database singleton cannot be unserialized.");
    }
}

function db(): PDO
{
    return Database::getInstance()->connection();
}
