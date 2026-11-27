<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/setup', function () {
    $characters = [
        'astronaut' => ['emoji' => '🧑‍🚀', 'label' => 'Astronaut'],
        'cat' => ['emoji' => '🐱', 'label' => 'Kucing'],
        'fox' => ['emoji' => '🦊', 'label' => 'Rubah'],
        'panda' => ['emoji' => '🐼', 'label' => 'Panda'],
        'unicorn' => ['emoji' => '🦄', 'label' => 'Unicorn'],
        'frog' => ['emoji' => '🐸', 'label' => 'Katak'],
    ];

    $botCharacters = [
        'robot' => ['emoji' => '👾', 'label' => 'Alien Bot'],
        'cyber' => ['emoji' => '🤖', 'label' => 'Cyber Bot'],
        'dragon' => ['emoji' => '🐉', 'label' => 'Naga Bot'],
    ];

    return view('setup', [
        'characters' => $characters,
        'botCharacters' => $botCharacters,
    ]);
})->name('game.setup');

Route::get('/game', function (Request $request) {
    $characters = [
        'astronaut' => '🧑‍🚀',
        'cat' => '🐱',
        'fox' => '🦊',
        'panda' => '🐼',
        'unicorn' => '🦄',
        'frog' => '🐸',
        'robot' => '👾',
        'cyber' => '🤖',
        'dragon' => '🐉',
    ];

    $mode = $request->query('mode') === 'friend' ? 'friend' : 'bot';

    $p1NameRaw = trim((string) $request->query('p1_name', ''));
    $p1Name = $p1NameRaw !== '' ? mb_substr($p1NameRaw, 0, 15) : 'Pemain 1';

    $p1CharKey = (string) $request->query('p1_char', 'astronaut');
    $p1Char = $characters[$p1CharKey] ?? '🧑‍🚀';

    if ($mode === 'bot') {
        $p2Name = 'Komputer';
        $botCharKey = (string) $request->query('bot_char', 'robot');
        $p2Char = $characters[$botCharKey] ?? '👾';
    } else {
        $p2NameRaw = trim((string) $request->query('p2_name', ''));
        $p2Name = $p2NameRaw !== '' ? mb_substr($p2NameRaw, 0, 15) : 'Pemain 2';

        $p2CharKey = (string) $request->query('p2_char', 'fox');
        $p2Char = $characters[$p2CharKey] ?? '🦊';
    }

    return view('game', [
        'gameConfig' => [
            'mode' => $mode,
            'player1Name' => $p1Name,
            'player1Character' => $p1Char,
            'player2Name' => $p2Name,
            'player2Character' => $p2Char,
        ],
    ]);
})->name('game.play');
