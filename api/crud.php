<?php
/**
 * REST sederhana:
 *   POST   -> tambah user
 *   PUT    -> ubah user  (?id=1 atau field "id" di body)
 *   DELETE -> hapus user (?id=1 atau field "id" di body)
 *
 * Semua operasi memakai prepared statement.
 * Balasan berupa JSON: { "status": ..., "message": ..., ... }
 */
declare(strict_types=1);

require __DIR__ . '/config.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$body   = read_json_body();

// CORS preflight
if ($method === 'OPTIONS') {
    http_response_code(204);
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    $pdo = db();

    switch ($method) {

        // ---------------- TAMBAH ----------------
        case 'POST': {
            $name     = trim((string) ($body['name'] ?? ''));
            $username = trim((string) ($body['username'] ?? ''));
            $email    = trim((string) ($body['email'] ?? ''));
            $address  = address_to_string($body['address'] ?? []);

            if ($name === '' || $username === '' || $email === '') {
                json_out([
                    'status'  => 'error',
                    'message' => 'Field name, username, email wajib diisi.',
                ], 422);
            }

            $stmt = $pdo->prepare(
                'INSERT INTO `users` (`name`, `username`, `email`, `address`)
                 VALUES (:name, :username, :email, :address)'
            );
            $stmt->execute([
                ':name'     => $name,
                ':username' => $username,
                ':email'    => $email,
                ':address'  => $address,
            ]);

            json_out([
                'status'  => 'success',
                'message' => 'User berhasil ditambahkan.',
                'id'      => (int) $pdo->lastInsertId(),
            ], 201);
            break;
        }

        // ---------------- UBAH ----------------
        case 'PUT': {
            $id = (int) ($_GET['id'] ?? $body['id'] ?? 0);
            if ($id <= 0) {
                json_out(['status' => 'error', 'message' => 'Parameter id wajib diisi.'], 422);
            }

            $name     = trim((string) ($body['name'] ?? ''));
            $username = trim((string) ($body['username'] ?? ''));
            $email    = trim((string) ($body['email'] ?? ''));
            $address  = address_to_string($body['address'] ?? []);

            if ($name === '' || $username === '' || $email === '') {
                json_out([
                    'status'  => 'error',
                    'message' => 'Field name, username, email wajib diisi.',
                ], 422);
            }

            $stmt = $pdo->prepare(
                'UPDATE `users`
                    SET `name` = :name, `username` = :username,
                        `email` = :email, `address` = :address
                  WHERE `id` = :id'
            );
            $stmt->execute([
                ':name'     => $name,
                ':username' => $username,
                ':email'    => $email,
                ':address'  => $address,
                ':id'       => $id,
            ]);

            if ($stmt->rowCount() === 0) {
                // Cek apakah id memang tidak ada
                $check = $pdo->prepare('SELECT `id` FROM `users` WHERE `id` = ?');
                $check->execute([$id]);
                if (!$check->fetch()) {
                    json_out(['status' => 'error', 'message' => "User id {$id} tidak ditemukan."], 404);
                }
            }

            json_out([
                'status'  => 'success',
                'message' => "User id {$id} berhasil diubah.",
                'id'      => $id,
            ]);
            break;
        }

        // ---------------- HAPUS ----------------
        case 'DELETE': {
            $id = (int) ($_GET['id'] ?? $body['id'] ?? 0);
            if ($id <= 0) {
                json_out(['status' => 'error', 'message' => 'Parameter id wajib diisi.'], 422);
            }

            $stmt = $pdo->prepare('DELETE FROM `users` WHERE `id` = ?');
            $stmt->execute([$id]);

            if ($stmt->rowCount() === 0) {
                json_out(['status' => 'error', 'message' => "User id {$id} tidak ditemukan."], 404);
            }

            json_out([
                'status'  => 'success',
                'message' => "User id {$id} berhasil dihapus.",
                'id'      => $id,
            ]);
            break;
        }

        default:
            json_out([
                'status'  => 'error',
                'message' => "Method {$method} tidak didukung. Gunakan POST, PUT, atau DELETE.",
            ], 405);
    }
} catch (Throwable $e) {
    json_out([
        'status'  => 'error',
        'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
    ], 500);
}
