<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;

$produk = DB::table('penjuals')->get();

echo "=== PRODUK LIST ===\n";
foreach($produk as $p) {
    $descLength = strlen($p->deskripsi ?? '');
    $hasQuotes = strpos($p->deskripsi ?? '', '"') !== false || strpos($p->deskripsi ?? '', "'") !== false;
    $hasNewline = strpos($p->deskripsi ?? '', "\n") !== false;
    echo "ID: {$p->id} | Judul: {$p->judul_produk} | Desc Length: {$descLength} | Quotes: " . ($hasQuotes ? 'YES' : 'NO') . " | Newline: " . ($hasNewline ? 'YES' : 'NO') . "\n";
}
?>
