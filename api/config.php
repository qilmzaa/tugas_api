<?php
/**
 * Koneksi PDO + helper JSON untuk seluruh file di folder api/.
 */
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'data_api';
const DB_USER = 'root';
const DB_PASS = ''; // default XAMPP: password kosong

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/** Header JSON + CORS, lalu hentikan script (untuk endpoint yang hanya GET). */
function json_out($data, int $httpCode = 200): void
{
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Baca body request sebagai array (JSON). */
function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/** Ubah objek address (array) menjadi string JSON untuk disimpan di kolom TEXT. */
function address_to_string($address): string
{
    if (is_string($address)) {
        $decoded = json_decode($address, true);
        if (is_array($decoded)) {
            $address = $decoded;
        } else {
            return $address;
        }
    }
    if (!is_array($address)) {
        $address = [];
    }
    $clean = [
        'street'  => (string) ($address['street']  ?? ''),
        'suite'   => (string) ($address['suite']   ?? ''),
        'city'    => (string) ($address['city']    ?? ''),
        'zipcode' => (string) ($address['zipcode'] ?? ''),
    ];
    return json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
