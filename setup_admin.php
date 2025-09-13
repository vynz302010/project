<?php
// Sertakan file konfigurasi database Anda
include 'config/database.php';

// Pesan untuk ditampilkan kepada pengguna
$message = '';
$message_type = 'info'; // 'info', 'success', 'error'

try {
    // 1. Buat koneksi ke database
    $database = new Database();
    $db = $database->getConnection();
    $message = "Koneksi ke database berhasil.<br>";

    // 2. Tentukan username dan password yang diinginkan
    $admin_username = 'admin';
    $admin_password = 'pplg1'; // Password yang akan kita atur

    // 3. Buat hash dari password (ini adalah cara aman menyimpan password)
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
    $message .= "Password '$admin_password' berhasil di-hash.<br>";

    // 4. Cek apakah user 'admin' sudah ada di database
    $query_check = "SELECT id FROM admin WHERE username = :username";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bindParam(':username', $admin_username);
    $stmt_check->execute();

    if ($stmt_check->rowCount() > 0) {
        // Jika user sudah ada, UPDATE passwordnya
        $message .= "User 'admin' sudah ada. Mengupdate password...<br>";
        $query_update = "UPDATE admin SET password = :password WHERE username = :username";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->bindParam(':password', $hashed_password);
        $stmt_update->bindParam(':username', $admin_username);

        if ($stmt_update->execute()) {
            $message .= "<b>Password untuk user 'admin' berhasil direset menjadi 'pplg1'.</b>";
            $message_type = 'success';
        } else {
            $message .= "<b>Gagal mengupdate password.</b>";
            $message_type = 'error';
        }
    } else {
        // Jika user belum ada, BUAT BARU
        $message .= "User 'admin' tidak ditemukan. Membuat user baru...<br>";
        $query_insert = "INSERT INTO admin (username, password) VALUES (:username, :password)";
        $stmt_insert = $db->prepare($query_insert);
        $stmt_insert->bindParam(':username', $admin_username);
        $stmt_insert->bindParam(':password', $hashed_password);

        if ($stmt_insert->execute()) {
            $message .= "<b>User 'admin' dengan password 'pplg1' berhasil dibuat.</b>";
            $message_type = 'success';
        } else {
            $message .= "<b>Gagal membuat user admin baru.</b>";
            $message_type = 'error';
        }
    }
} catch (PDOException $e) {
    // Tangkap error jika koneksi gagal
    $message = "Gagal terhubung ke database. Pastikan pengaturan di `config/database.php` sudah benar.<br>Error: " . $e->getMessage();
    $message_type = 'error';
} catch (Exception $e) {
    $message = "Terjadi error: " . $e->getMessage();
    $message_type = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin Account</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
        .message { padding: 20px; border-radius: 5px; margin-top: 20px; line-height: 1.6; }
        .message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .message.info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .login-link { display: inline-block; margin-top: 20px; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .delete-notice { margin-top: 20px; font-size: 0.9em; color: #721c24; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Account Setup</h1>
        <p>Skrip ini akan memastikan akun admin Anda siap digunakan.</p>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
        
        <?php if ($message_type === 'success'): ?>
            <a href="admin/login.php" class="login-link">Lanjutkan ke Halaman Login</a>
            <p class="delete-notice">PENTING: Setelah berhasil login, segera hapus file `setup_admin.php` ini dari server Anda demi keamanan!</p>
        <?php endif; ?>
    </div>
</body>
</html>