<?php
class MyConnection {
    private ?PDO $pdo = null;
    private array $config;
    private string $user = 'Arizmendi';
    private string $password = '12345';
    private static ?MyConnection $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->config = require ROOT_PATH . '/config/database.php';
        $this->user = $this->config['user'] ?? $this->user;
        $this->password = $this->config['password'] ?? $this->password;
    }

    public function connect(): PDO {
        if ($this->pdo === null) {
            $c = $this->config;
            $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4";
            try {
                $this->pdo = new PDO($dsn, $this->user, $this->password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
                SimpleLogger::getInstance()->info("Conexión a la base de datos establecida", ["clase" => get_class($this)]);
            } catch (PDOException $ex) {
                SimpleLogger::getInstance()->error("Error al conectar con la base de datos", [
                    "error" => $ex->getMessage(), "clase" => get_class($this)
                ]);
                http_response_code(500);
                die("No se pudo conectar con la base de datos. Revisa config/database.php y logs/app.log");
            }
        }
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): array {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en query()", ["error" => $ex->getMessage(), "sql" => $sql]);
            throw $ex;
        }
    }

    public function execute(string $sql, array $params = []): int {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en execute()", ["error" => $ex->getMessage(), "sql" => $sql]);
            throw $ex;
        }
    }

    public function close(): void {
        $this->pdo = null;
        SimpleLogger::getInstance()->info("Conexión cerrada");
    }
}