<?php

final class HealthController
{
    public function __construct(private array $dbConfig)
    {
    }

    public function index(): void
    {
        $database = 'down';
        $statusCode = 200;

        try {
            $db = Database::connect($this->dbConfig);
            $db->query('SELECT 1');
            $database = 'up';
        } catch (Throwable $e) {
            log_app_error($e);
            $statusCode = 503;
        }

        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'app' => 'CarePoint Clinic CRM',
            'status' => $statusCode === 200 ? 'ok' : 'error',
            'database' => $database,
            'environment' => $GLOBALS['app_config']['env'] ?? 'production',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
