<?php

namespace Hexa\App\Transport;

class Pilot
{
    /**
     * Middleware yang jalan di SETIAP request (Global)
     */
    protected array $globals = [
        // \Hexa\App\Transport\Middleware\CheckMaintenanceMode::class,
    ];

    /**
     * Middleware yang bisa dipanggil di rute tertentu pakai nama alias
     */
    protected array $aliases = [
        'auth' => \Hexa\App\Transport\Middleware\AuthMiddleware::class,
        'guest' => \Hexa\App\Transport\Middleware\GuestMiddleware::class,
    ];

    public function getGlobals(): array
    {
        return $this->globals;
    }

    public function getAlias($name)
    {
        return $this->aliases[$name] ?? null;
    }
}