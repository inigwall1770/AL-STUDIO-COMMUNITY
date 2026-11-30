<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('alstudio:about', function () {
    $this->info('AL STUDIO Laravel application');
})->purpose('Display AL STUDIO application information');
