<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            // ... middleware อื่นๆ ของเดิม
            \RealRashid\SweetAlert\ToSweetAlert::class,
        ],

        'api' => [
            // ...
        ],
    ];
}
