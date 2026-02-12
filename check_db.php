<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

try {
    echo "Check Start\n";
    echo "email_verified_at: " . (Schema::hasColumn('users', 'email_verified_at') ? "EXISTS" : "MISSING") . "\n";
    echo "remember_token: " . (Schema::hasColumn('users', 'remember_token') ? "EXISTS" : "MISSING") . "\n";
    echo "Check End\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
