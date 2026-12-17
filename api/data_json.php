<?php
/**
 * GET http://localhost/tugas_api/api/data_json.php
 * Mengembalikan seluruh user sebagai JSON (struktur sama seperti JSONPlaceholder).
 */
declare(strict_types=1);

require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    $rows = db()
        ->query('SELECT `id`, `name`, `username`, `email`, `address` FROM `users` ORDER BY `id` ASC')
        ->fetchAll();

    $users = [];
    foreach ($rows as $row) {
        $address = json_decode((string) $row['address'], true);
        $users[] = [
            'id'       => (int) $row['id'],
            'name'     => $row['name'],
            'username' => $row['username'],
            'email'    => $row['email'],
            'address'  => is_array($address) ? $address : [
                'street' => '', 'suite' => '', 'city' => '', 'zipcode' => '',
            ],
        ];
    }

    echo json_encode($users, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal mengambil data: ' . $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
