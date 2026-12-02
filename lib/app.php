<?php
declare(strict_types=1);

require_once __DIR__ . '/mysql_conect.php';

final class AppDatabase
{
    private mysqli $connection;

    public function __construct(?string $host = null, ?string $user = null, ?string $password = null, ?string $database = null)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host ?? HOST, $user ?? USU, $password ?? CLA, $database ?? BD);
        $this->connection->set_charset('utf8mb4');
    }

    public function one(string $sql, string $types = '', array $values = []): ?array
    {
        return $this->all($sql, $types, $values)[0] ?? null;
    }

    public function all(string $sql, string $types = '', array $values = []): array
    {
        $result = $this->prepare($sql, $types, $values)->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function execute(string $sql, string $types = '', array $values = []): int
    {
        return $this->prepare($sql, $types, $values)->affected_rows;
    }

    public function insert(string $sql, string $types = '', array $values = []): int
    {
        $this->prepare($sql, $types, $values);
        return $this->connection->insert_id;
    }

    public function begin(): void { $this->connection->begin_transaction(); }
    public function commit(): void { $this->connection->commit(); }
    public function rollback(): void { $this->connection->rollback(); }

    /** Compatibilidad temporal para el ABM heredado. No usar en código nuevo. */
    public function legacyQuery(string $sql): array|false|string
    {
        try {
            $result = $this->connection->query($sql);
            if ($result instanceof mysqli_result) {
                $rows = $result->fetch_all(MYSQLI_ASSOC);
                return $rows ?: false;
            }
            return false;
        } catch (mysqli_sql_exception $error) {
            error_log('Consulta heredada rechazada: ' . $error->getMessage());
            return 'Fatal';
        }
    }

    private function prepare(string $sql, string $types, array $values): mysqli_stmt
    {
        if (strlen($types) !== count($values)) {
            throw new InvalidArgumentException('La cantidad de tipos y valores no coincide.');
        }
        $statement = $this->connection->prepare($sql);
        if ($types !== '') {
            $statement->bind_param($types, ...$values);
        }
        $statement->execute();
        return $statement;
    }
}

function app_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;

    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

function app_db(): AppDatabase
{
    static $database;
    return $database ??= new AppDatabase();
}

function app_post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_scalar($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function app_csrf_token(): string
{
    app_session_start();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function app_verify_csrf(): void
{
    app_session_start();
    $token = app_post('csrf_token');
    if ($token === '' || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $token)) {
        app_json(['ok' => false, 'message' => 'La sesión venció. Recargá la página.'], 419);
    }
}

function app_json(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function app_user(): ?array
{
    app_session_start();
    $id = (int) ($_SESSION['user_id'] ?? $_SESSION['sesion_system_03'] ?? 0);
    if ($id < 1) return null;
    return ['id' => $id, 'role_id' => (int) ($_SESSION['role_id'] ?? $_SESSION['sesion_system_07'] ?? 0), 'name' => (string) ($_SESSION['user_name'] ?? '')];
}

function app_log(string $action, string $details = ''): void
{
    $user = app_user();
    if (!$user) return;
    try {
        app_db()->execute(
            'INSERT INTO system_05_logistica VALUES (DEFAULT, ?, ?, ?, ?, CURDATE(), CURTIME(), ?, ?, ?)',
            'iiiisss',
            [$user['id'], $user['role_id'], (int) ($_SESSION['site_id'] ?? 0), 0, $action, $details, '']
        );
    } catch (Throwable $error) {
        error_log('No fue posible guardar la bitácora: ' . $error->getMessage());
    }
}

function app_can(string $modulePath, string $action): bool
{
    $user = app_user();
    if (!$user) return false;
    if ($user['role_id'] === 1) return true;
    $column = ['A' => 'system_07_a', 'B' => 'system_07_b', 'M' => 'system_07_m', 'V' => 'system_07_v', 'AD' => 'system_07_ad', 'SIS' => 'system_07_sis', 'R' => 'system_07_r'][$action] ?? null;
    if ($column === null) return false;
    $row = app_db()->one("SELECT $column AS allowed FROM system_07_privilegios WHERE id_system_07 = ? LIMIT 1", 'i', [$user['role_id']]);
    return (int) ($row['allowed'] ?? 0) === 1;
}

