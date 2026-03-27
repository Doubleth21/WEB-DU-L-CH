<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo "sqlite config:\n";
var_export(config('database.connections.sqlite'));
echo PHP_EOL;
echo "default: ";
var_export(config('database.default'));
echo PHP_EOL;
echo "DB_DATABASE env: ";
var_export(env('DB_DATABASE'));
echo PHP_EOL;
