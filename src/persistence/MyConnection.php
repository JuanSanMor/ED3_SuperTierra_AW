
<?php

class MyConnection
{
    private ?PDO $pdo = null;
    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private int $port;

    private static ?MyConnection $instance = null;

    // Método para obtener la instancia única
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    // Constructor privado
    private function __construct()
    {
        $configPath = __DIR__ . DIRECTORY_SEPARATOR . "database.local.php";
        $config = is_file($configPath) ? require $configPath : [];
        if (!is_array($config)) {
            throw new RuntimeException("La configuración local de la base de datos debe devolver un arreglo.");
        }

        $this->host = (string)($config["host"] ?? "localhost");
        $this->database = (string)($config["database"] ?? "proyectophp");
        $this->user = (string)($config["user"] ?? (getenv("DB_USER") ?: ""));
        $this->password = (string)($config["password"] ?? (getenv("DB_PASSWORD") ?: ""));
        $this->port = (int)($config["port"] ?? (getenv("DB_PORT") ?: 3306));

        if ($this->user === "") {
            throw new RuntimeException(
                "Faltan credenciales de base de datos. Crea src/persistence/database.local.php a partir del archivo de ejemplo."
            );
        }
    }

    // Método para conectar a la base de datos
    public function connect(): PDO
    {
        if ($this->pdo === null) {

            SimpleLogger::getInstance()->info(
                "Se inicia proceso de creación de conexión",
                ["clase" => get_class($this)]
            );

            // Data Source Name
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";

            try {

                $this->pdo = new PDO(
                    $dsn,
                    $this->user,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );

                SimpleLogger::getInstance()->info(
                    "Se ha generado con éxito la conexión a la base de datos",
                    ["clase" => get_class($this)]
                );

            } catch (PDOException $ex) {

                SimpleLogger::getInstance()->error(
                    "Se ha generado un error al realizar la conexión",
                    [
                        "error" => $ex->getMessage(),
                        "clase" => get_class($this)
                    ]
                );

                die("Error de conexión: " . $ex->getMessage());
            }
        }

        return $this->pdo;
    }

    // Método de consultas SELECT
    public function query(string $sql, array $params = []): array
    {
        try {

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll();

        } catch (Exception $ex) {

            SimpleLogger::getInstance()->error(
                "Se ha generado un error al procesar la función query",
                [
                    "error" => $ex->getMessage(),
                    "clase" => get_class($this)
                ]
            );

            throw $ex;
        }
    }

    // Método para operaciones INSERT, UPDATE y DELETE
    public function execute(string $sql, array $params = []): int
    {
        try {

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);

            return $stmt->rowCount();

        } catch (Exception $ex) {

            SimpleLogger::getInstance()->error(
                "Se ha generado un error al procesar la función execute",
                [
                    "error" => $ex->getMessage(),
                    "clase" => get_class($this)
                ]
            );

            throw $ex;
        }
    }

    // Método para cerrar la conexión
    public function close(): void
    {
        $this->pdo = null;

        SimpleLogger::getInstance()->info(
            "Se ha cerrado la conexión con éxito"
        );
    }
}

// Compatibilidad con el nombre anterior
class_alias('MyConnection', 'MyConnetion');

?>
