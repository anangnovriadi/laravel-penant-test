<?php

use Illuminate\Support\Facades\Route;
use Laravel\Pennant\Feature;

Route::get('/', function () {
    $flags = [
        'dark-mode'     => ['type' => 'boolean', 'value' => Feature::value('dark-mode')],
        'announcement'  => ['type' => 'rich value (string)', 'value' => Feature::value('announcement')],
        'new-dashboard' => ['type' => 'lottery 50%', 'value' => (bool) Feature::value('new-dashboard')],
    ];

    return view('demo', ['flags' => $flags, 'dark' => (bool) Feature::value('dark-mode')]);
});

Route::get('/test', function () {
    return view('test');
});

Route::post('/flags/{name}/activate', function (string $name) {
    Feature::activateForEveryone($name);
    return redirect()->back();
})->where('name', '[a-z0-9-]+');

Route::post('/flags/{name}/deactivate', function (string $name) {
    Feature::deactivateForEveryone($name);
    return redirect()->back();
})->where('name', '[a-z0-9-]+');

Route::post('/flags/reset', function () {
    Feature::purge();
    return redirect('/');
});
