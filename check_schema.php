<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Siswa;
$s = Siswa::first();
if ($s) {
    echo "First Siswa:\n";
    print_r($s->toArray());
    $classes = Siswa::distinct()->orderBy('kelas')->pluck('kelas')->toArray();
    echo "\nDistinct Classes: " . implode(', ', $classes) . "\n";
} else {
    echo "No siswa found!\n";
}
