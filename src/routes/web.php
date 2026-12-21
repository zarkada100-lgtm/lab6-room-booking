<?php
// routes/web.php - таблица маршрутов приложения: «какой адрес - какой контроллер и метод».
// Переменная $router создаётся в public/index.php.

use App\Controllers\HomeController;
use App\Controllers\RoomController;
use App\Controllers\BookingController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/bookings', [BookingController::class, 'index']);
$router->get('/bookings/create', [BookingController::class, 'create']);   // ВАЖНО: раньше, чем /bookings/{id}
$router->post('/bookings', [BookingController::class, 'store']);
$router->get('/bookings/{id}', [BookingController::class, 'show']);

$router->get('/rooms', [RoomController::class, 'index']);
$router->get('/rooms/{id}', [RoomController::class, 'show']);
