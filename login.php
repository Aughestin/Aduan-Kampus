<?php
session_start();
require_once("config/koneksi.php");

$popup_message = "";

$admin_email = "admin@kampusmu.com";
$admin_password = "admin123";
$admin_nama = "Administrator";
$admin_id_default = 1;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifier = trim($_POST['nim']);
    $password   = trim($_POST['password']);
    $redirect   = $_POST['redirect'] ?? 'index.php';

    if ($identifier === $admin_email && $password === $admin_password) {
        session_unset();
        session_destroy();
        session_start();

        $_SESSION['user_id']       = $admin_id_default;
        $_SESSION['nama_lengkap']  = $admin_nama;
        $_SESSION['role']          = "admin";
        $_SESSION['admin_id']      = $admin_id_default;

        echo "<script>
            alert('Login Admin berhasil! Selamat datang, $admin_nama');
            window.location.href = 'admin/dashboard_admin.php';
        </script>";
        exit;
    }

    $query = "SELECT id, nama_lengkap, nim, email, password, role FROM users WHERE nim = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            session_unset();
            session_destroy();
            session_start();

            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role']         = $user['role'];

            echo "<script>
                alert('Login berhasil! Selamat datang, {$user['nama_lengkap']}');
                window.location.href = '$redirect';
            </script>";
            exit;
        } else {
            $popup_message = "Password salah!";
        }
    } else {
        $popup_message = "Akun tidak ditemukan!";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Portal Login</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="profil.php">PROFILE</a></li>
                <li><a href="about.php">ABOUT</a></li>
            </ul>
            <ul class="auth-buttons">
                <li><a href="login.php" class="btn-login active">LOGIN</a></li>
                <li><a href="register.php" class="btn-register">REGISTER</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="login-page">
    <div class="login-container">
        <div class="login-header">
            <h2>Lapor.Kan!</h2>
            <p>Portal Login</p>
        </div>

        <div class="login-form-wrapper">
            <form action="login.php" method="POST" class="login-form">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="nim" name="nim" placeholder="NIM atau Email" required>
                </div>

                <div class="input-group password-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <span class="toggle-password" onclick="togglePasswordVisibility()">
                        <i class="fas fa-eye-slash" id="password-toggle-icon"></i>
                    </span>
                </div>

                <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? 'index.php') ?>">

                <button type="submit" class="btn-submit">Login</button>
            </form>
            <p class="register-link">Belum punya akun? <a href="register.php">Daftar sekarang!</a></p>
        </div>
    </div>

    <div class="login-illustration left-illustration">
        <img src="assets/images/phone_complaint.png" alt="Phone Complaint Illustration">
    </div>
    <div class="login-illustration right-illustration">
        <img src="assets/images/complaint_docs.png" alt="Complaint Documents Illustration">
    </div>
</main>

<footer class="footer">
    <div class="container footer-content">
        <div class="footer-info">
            <h3>Hubungi Kami - Portal Aduan Fasilitas Kampus</h3>
            <p>Kementerian Komunikasi dan Digital</p>
            <p>Jl. Akses Kampus, Menara Demokrasi, Lantai 11</p>
            <p>Jl. Merdeka Selatan No. 14, RT 11/RW 2, Gambir, Jakarta Pusat, 10110</p>
            <p>Email: laporkan@emailkampusmu.go.id</p>
        </div>
        <div class="footer-quote">
            <p>Kami siap membantu Anda dalam menciptakan lingkungan kampus yang lebih nyaman dan tertata melalui platform laporan yang mudah dan responsif.</p>
        </div>
    </div>
</footer>

<script>
function togglePasswordVisibility() {
    const passwordField = document.getElementById('password');
    const passwordToggleIcon = document.getElementById('password-toggle-icon');

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordToggleIcon.classList.remove('fa-eye-slash');
        passwordToggleIcon.classList.add('fa-eye');
    } else {
        passwordField.type = 'password';
        passwordToggleIcon.classList.remove('fa-eye');
        passwordToggleIcon.classList.add('fa-eye-slash');
    }
}
</script>

<?php if (!empty($popup_message)): ?>
<script>
    // Memastikan alert muncul setelah DOM selesai di-render sepenuhnya
    document.addEventListener("DOMContentLoaded", function() {
        alert("<?php echo addslashes($popup_message); ?>");
    });
</script>
<?php endif; ?>

</body>
</html>