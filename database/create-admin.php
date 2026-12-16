<?php
/**
 * Jalankan HANYA melalui terminal/CLI:
 * php database/create-admin.php
 * Skrip ini tidak dapat dijalankan melalui browser.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Akses ditolak. Jalankan skrip ini melalui terminal PHP CLI.\n");
}

require_once __DIR__ . '/../app/config/database.php';

function ask(string $label): string
{
    echo $label;
    return trim((string) fgets(STDIN));
}

echo "=== Pembuatan/Pembaruan Akun Admin SecondMove ===\n";
$name = ask("Nama Admin: ");
$email = ask("Email Admin: ");
$whatsapp = ask("Nomor WhatsApp: ");
$password = ask("Password Admin (minimal 8 karakter): ");

if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
    exit("Nama harus 3-100 karakter.\n");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Format email tidak valid.\n");
}
if (!preg_match('/^[0-9+\-\s]{8,20}$/', $whatsapp)) {
    exit("Nomor WhatsApp wajib valid (8-20 karakter).\n");
}
if (strlen($password) < 8) {
    exit("Password minimal 8 karakter.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
        (full_name, email, password_hash, whatsapp_number, role, account_status)
        VALUES
        (:full_name, :email, :password_hash, :whatsapp_number, 'admin', 'active')
        ON DUPLICATE KEY UPDATE
            full_name = VALUES(full_name),
            password_hash = VALUES(password_hash),
            whatsapp_number = VALUES(whatsapp_number),
            role = 'admin',
            account_status = 'active'";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'full_name' => $name,
    'email' => $email,
    'password_hash' => $hash,
    'whatsapp_number' => $whatsapp
]);

echo "Berhasil. Akun Admin aktif dan password tersimpan dalam bentuk hash.\n";
echo "Email login: {$email}\n";
