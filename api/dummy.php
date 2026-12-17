<?php
/**
 * Menambah data dummy supaya jumlah user > 15 (untuk menguji pagination).
 *   GET/POST http://localhost/tugas_api/api/dummy.php?count=10
 */
declare(strict_types=1);

require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$count = (int) ($_GET['count'] ?? $_POST['count'] ?? 10);
if ($count < 1) {
    $count = 10;
}
if ($count > 100) {
    $count = 100;
}

$streets  = ['Jl. Merdeka', 'Jl. Sudirman', 'Jl. Gatot Subroto', 'Jl. Ahmad Yani', 'Jl. Diponegoro'];
$suites   = ['Apt. 100', 'Suite 200', 'Floor 3', 'Unit B', 'Room 12'];
$cities   = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta'];
$zipcodes = ['10110', '40115', '60115', '50111', '55111'];

try {
    $pdo    = db();
    $max    = (int) $pdo->query('SELECT COALESCE(MAX(`id`), 0) FROM `users`')->fetchColumn();
    $total  = (int) $pdo->query('SELECT COUNT(*) FROM `users`')->fetchColumn();

    $stmt = $pdo->prepare(
        'INSERT INTO `users` (`name`, `username`, `email`, `address`)
         VALUES (:name, :username, :email, :address)'
    );

    for ($i = 1; $i <= $count; $i++) {
        $n = $total + $i;
        $stmt->execute([
            ':name'     => "Dummy User {$n}",
            ':username' => "dummy{$n}",
            ':email'    => "dummy{$n}@example.com",
            ':address'  => address_to_string([
                'street'  => $streets[$n % count($streets)],
                'suite'   => $suites[$n % count($suites)],
                'city'    => $cities[$n % count($cities)],
                'zipcode' => $zipcodes[$n % count($zipcodes)],
            ]),
        ]);
    }

    $newTotal = (int) $pdo->query('SELECT COUNT(*) FROM `users`')->fetchColumn();

    echo json_encode([
        'status'  => 'success',
        'message' => "{$count} data dummy berhasil ditambahkan. Total data: {$newTotal}.",
        'total'   => $newTotal,
        'added'   => $count,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal menambah data dummy: ' . $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
