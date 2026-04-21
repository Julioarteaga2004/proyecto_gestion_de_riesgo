<?php
require_once dirname(__DIR__) . '/bootstrap.php';
class Database
{
    private static ?Database $instance = null;
     private mysqli $conn;

    private function __construct()
    {
        $host    = env('DB_HOST',    'localhost');
        $db      = env('DB_NAME',    'sraro_a6');
        $user    = env('DB_USER',    'saro_user');
        $pass    = env('DB_PASS',    '123456');
        $charset = env('DB_CHARSET', 'utf8mb4');

        // Crear conexión MySQLi
        $this->conn = new mysqli($host, $user, $pass, $db);

        if ($this->conn->connect_errno) {
            $msg = env('APP_DEBUG', 'false') === 'true'
                ? 'MySQLi connect error (' . $this->conn->connect_errno . '): ' . $this->conn->connect_error
                : 'Error de conexión a la base de datos.';
            die(json_encode(['error' => $msg]));
        }

        if (!$this->conn->set_charset($charset)) {
            die(json_encode(['error' => 'No se pudo establecer el charset: ' . $this->conn->error]));
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    //Devuelve la conexión MySQLi nativa 
    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    // ----------------------------------------------------------------
    // Helpers para procedimientos almacenados
    // ----------------------------------------------------------------

    /**
     * Ejecuta un procedimiento almacenado que NO devuelve filas
     * (INSERT / UPDATE / DELETE mediante SP).
     */
    public function callProc(string $proc, string $types = '', array $params = []): void
    {
        $sql  = $this->buildCall($proc, count($params));
        $stmt = $this->conn->prepare($sql);

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $stmt->close();
        // Consumir resultados vacíos que MySQL puede generar
        while ($this->conn->next_result()) {
            if ($res = $this->conn->store_result()) {
                $res->free();
            }
        }
    }

    /**
     * Ejecuta un SP que devuelve exactamente UN resultset y retorna
     * todas las filas como array asociativo.
     */
    public function callProcFetchAll(string $proc, string $types = '', array $params = []): array
    {
        $sql  = $this->buildCall($proc, count($params));
        $stmt = $this->conn->prepare($sql);

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        while ($this->conn->next_result()) {
            if ($res = $this->conn->store_result()) {
                $res->free();
            }
        }

        return $rows;
    }

    /**
     * Igual que callProcFetchAll pero retorna solo la primera fila
     * o null si no hay resultados.
     */
    public function callProcFetchOne(string $proc, string $types = '', array $params = []): ?array
    {
        $rows = $this->callProcFetchAll($proc, $types, $params);
        return $rows[0] ?? null;
    }

    /**
     * Ejecuta un SP con parámetro OUT y devuelve su valor.
     * El SP debe tener exactamente un OUT INT UNSIGNED al final.
     */
    public function callProcOut(string $proc, string $types = '', array $params = []): int
    {
        $placeholders = implode(', ', array_fill(0, count($params), '?'));
        $sql = "CALL {$proc}({$placeholders}, @p_nuevo_id)";

        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $stmt->close();

        while ($this->conn->next_result()) {
            if ($res = $this->conn->store_result()) {
                $res->free();
            }
        }

        $row = $this->conn->query("SELECT @p_nuevo_id AS id")->fetch_assoc();
        return (int) ($row['id'] ?? 0);
    }

    // ----------------------------------------------------------------
    // Helpers para consultas directas (cuando no existe SP disponible)
    // ----------------------------------------------------------------

    /**
     * Prepara y ejecuta una sentencia con bind_param y retorna todas
     * las filas.  
     */
    public function query(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    /**
     * Igual que query() pero retorna solo la primera fila o null.
     */
    public function queryOne(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = $this->query($sql, $types, $params);
        return $rows[0] ?? null;
    }

    /**
     * Ejecuta una sentencia DML (INSERT / UPDATE / DELETE) y devuelve
     * el número de filas afectadas.
     */
    public function execute(string $sql, string $types = '', array $params = []): int
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    /** Retorna el último AUTO_INCREMENT generado */
    public function lastInsertId(): int
    {
        return (int) $this->conn->insert_id;
    }

    // ----------------------------------------------------------------
    // Privados
    // ----------------------------------------------------------------

    private function buildCall(string $proc, int $paramCount): string
    {
        $placeholders = $paramCount > 0
            ? implode(', ', array_fill(0, $paramCount, '?'))
            : '';
        return "CALL {$proc}({$placeholders})";
    }
}
