<?php
// Помещения хранятся в rooms.json.

declare(strict_types=1);

namespace App\Models;

final class RoomRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = BASE_PATH . '/storage/rooms.json';
    }

    public function all(): array
    {
        return json_decode(file_get_contents($this->file), true) ?? [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $room) {
            if ($room['id'] === $id) {
                return $room;
            }
        }
        return null;
    }
}
