<?php

define('APP_ROOT', dirname(__DIR__));

$appConfig = require APP_ROOT . '/config/app.php';
$dbConfig = require APP_ROOT . '/config/database.php';
$GLOBALS['app_config'] = $appConfig;

date_default_timezone_set($appConfig['timezone']);

$secureCookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_name('CAREPOINTSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Controllers', 'Services', 'Repositories'] as $folder) {
        $file = APP_ROOT . '/app/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_ROOT . '/app/Core/helpers.php';

$db = null;
$getDb = function () use (&$db, $dbConfig): PDO {
    if (!$db) {
        $db = Database::connect($dbConfig);
    }

    return $db;
};

$patientRepo = fn () => new PatientRepository($getDb());
$patientService = fn () => new PatientService($patientRepo());
$appointmentService = fn () => new AppointmentService(new AppointmentRepository($getDb()), $patientRepo());
$authController = fn () => new AuthController(new AuthService(new UserRepository($getDb())));

$router = new Router();

$router->get('/', fn () => (new HomeController())->index());
$router->get('/login', fn () => (new AuthController())->login());
$router->post('/login', fn () => $authController()->handleLogin());
$router->post('/logout', fn () => (new AuthController())->logout());

$router->get('/dashboard', fn () => (new DashboardController($patientService(), $appointmentService()))->index());

$router->get('/public-patients/create', fn () => (new PublicPatientController())->create());
$router->post('/public-patients', fn () => (new PublicPatientController($patientService()))->store());

$router->get('/patients', fn () => (new PatientController($patientService()))->index());
$router->get('/patients/create', fn () => (new PatientController($patientService()))->create());
$router->post('/patients/store', fn () => (new PatientController($patientService()))->store());
$router->get('/patients/edit', fn () => (new PatientController($patientService()))->edit());
$router->post('/patients/update', fn () => (new PatientController($patientService()))->update());
$router->post('/patients/delete', fn () => (new PatientController($patientService()))->delete());

$router->get('/appointments', fn () => (new AppointmentController($appointmentService()))->index());
$router->get('/appointments/create', fn () => (new AppointmentController($appointmentService()))->create());
$router->post('/appointments/store', fn () => (new AppointmentController($appointmentService()))->store());
$router->get('/appointments/edit', fn () => (new AppointmentController($appointmentService()))->edit());
$router->post('/appointments/update', fn () => (new AppointmentController($appointmentService()))->update());
$router->post('/appointments/delete', fn () => (new AppointmentController($appointmentService()))->delete());

$router->get('/health', fn () => (new HealthController($dbConfig))->index());

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    log_app_error($e);

    if (!empty($appConfig['debug'])) {
        http_response_code(500);
        echo '<pre>' . e($e->getMessage()) . '</pre>';
        exit;
    }

    render('errors/500', ['title' => 'Lỗi hệ thống'], 500);
}
