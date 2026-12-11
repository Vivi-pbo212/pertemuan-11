<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';

use App\Database;

$pdo = Database::getConnection();

// Simulasi input penyerang yang mencoba memanipulasi kondisi WHERE
$inputJahad = "' OR '1'='1";

echo "=== 1. VERSI RENTAN (Concatenation / Query Langsung) ===\n";
$sqlRentan = "SELECT id, kode_buku, judul, penulis FROM buku WHERE kode_buku = '{$inputJahad}'";
echo "SQL Rentan : {$sqlRentan}\n";
$hasilRentan = $pdo->query($sqlRentan)->fetchAll();
echo "Jumlah baris terambil (rentan): " . count($hasilRentan) . "\n\n";

echo "=== 2. VERSI AMAN (PDO Prepared Statement + Parameter Binding) ===\n";
$sqlAman = 'SELECT id, kode_buku, judul, penulis FROM buku WHERE kode_buku = :kode_buku';
echo "SQL Aman   : {$sqlAman} (binding :kode_buku = '{$inputJahad}')\n";
$stmtAman = $pdo->prepare($sqlAman);
$stmtAman->execute(['kode_buku' => $inputJahad]);
$hasilAman = $stmtAman->fetchAll();
echo "Jumlah baris terambil (aman): " . count($hasilAman) . "\n";
