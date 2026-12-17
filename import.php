<?php
/**
 * Import data awal dari https://jsonplaceholder.typicode.com/users
 * ke tabel `users` pada database `data_api`.
 *
 * Jalankan:  php import.php   (atau buka http://localhost/tugas_api/import.php)
 */
declare(strict_types=1);

require __DIR__ . '/api/config.php';

$SOURCE = 'https://jsonplaceholder.typicode.com/users';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$out = static function (array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

// 1. Ambil JSON dari JSONPlaceholder
$json = @file_get_contents($SOURCE);
if ($json === false) {
    $out(['status' => 'error', 'message' => 'Gagal mengambil data dari ' . $SOURCE], 500);
}

$users = json_decode($json, true);
if (!is_array($users)) {
    $out(['status' => 'error', 'message' => 'Response bukan JSON yang valid'], 500);
}

// 2. Simpan ke database (replace isi tabel)
try {
    $pdo = db();
    $pdo->beginTransaction();

    // DELETE (bukan TRUNCATE) agar tidak menyebabkan implicit commit
    $pdo->exec('DELETE FROM `users`');

    $stmt = $pdo->prepare(
        'INSERT INTO `users` (`id`, `name`, `username`, `email`, `address`)
         VALUES (:id, :name, :username, :email, :address)'
    );

    $inserted = 0;
    foreach ($users as $u) {
        $stmt->execute([
            ':id'       => (int) $u['id'],
            ':name'     => (string) ($u['name'] ?? ''),
            ':username' => (string) ($u['username'] ?? ''),
            ':email'    => (string) ($u['email'] ?? ''),
            ':address'  => address_to_string($u['address'] ?? []),
        ]);
        $inserted++;
    }

    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $out(['status' => 'error', 'message' => 'Gagal menyimpan data: ' . $e->getMessage()], 500);
}

$out([
    'status'  => 'success',
    'message' => "Berhasil import {$inserted} user dari JSONPlaceholder",
    'total'   => $inserted,
]);
