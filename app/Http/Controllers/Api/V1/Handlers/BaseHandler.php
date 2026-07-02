<?php

namespace App\Http\Controllers\Api\V1\Handlers;

// use App\Http\Controllers\Api\V1\Handlers\ShwarmerHandler;
// use App\Http\Controllers\Api\V1\Handlers\MakaneHandler;

class BaseHandler {
    const Handler = [
        'speedlive@offcial.com' => SpeedliveHandler::class,
        'shwarmer@official.com' => ShwarmerHandler::class,
        'makane@official.com' => MakaneHandler::class,
        'oto@official.com' => OtoHandler::class,
        'testspeed@gmail.com' => TestSpeedHandler::class
    ];

    const ThirdPartyVendorsEmail = [
        'shwarmer@official.com',
        'makane@official.com',
        'oto@official.com',
        'testspeed@gmail.com'
    ];
}

?>
