# Проверка маршрутов

Проверила HTTP-ответы на локальном сервере PHP 8.3.20. Повторный GET после успешного POST проверяет переход на список. Для обоих POST с ошибкой отправила пустое название. Для своего варианта дополнительно проверила поиск помещений, пересечение времени, сохранение заявки и одноразовое сообщение.

## Учебный пример со списком задач

| Запрос | Ожидалось | Получено |
|---|---:|---:|
| GET / | 200 | 200 |
| GET /tasks | 200 | 200 |
| GET /tasks?status=done | 200 | 200 |
| GET /tasks/3 | 200 | 200 |
| GET /tasks/999 | 404 | 404 |
| GET /tasks/create | 200 | 200 |
| GET /projects | 200 | 200 |
| GET /projects/2 | 200 | 200 |
| GET /nonexistent | 404 | 404 |
| POST /projects | 404 | 404 |
| POST /tasks | 422 | 422 |
| POST /tasks | 302 | 302 |
| GET /tasks | 200 | 200 |

## Бронирование помещений

| Запрос | Ожидалось | Получено |
|---|---:|---:|
| GET / | 200 | 200 |
| GET /bookings | 200 | 200 |
| GET /bookings?status=confirmed | 200 | 200 |
| GET /bookings/3 | 200 | 200 |
| GET /bookings/999 | 404 | 404 |
| GET /bookings/create | 200 | 200 |
| GET /rooms | 200 | 200 |
| GET /rooms/2 | 200 | 200 |
| GET /nonexistent | 404 | 404 |
| POST /rooms | 404 | 404 |
| POST /bookings | 422 | 422 |
| GET /rooms?starts_at=2027-01-12T10%3A00&ends_at=2027-01-12T11%3A00 | 200 | 200 |
| GET /rooms?starts_at=2027-01-12T11%3A00&ends_at=2027-01-12T12%3A00 | 200 | 200 |
| POST /bookings | 422 | 422 |
| POST /bookings | 302 | 302 |
| GET /bookings | 200 | 200 |
