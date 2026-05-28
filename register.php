<?php
session_start();
require_once("config/koneksi.php");

$popup_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim           = trim($_POST["nim"]);
    $nama_lengkap  = trim($_POST["nama_lengkap"]);
    $email         = trim($_POST["email"]);
    $password      = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role          = "user"; 

    $stmt = $conn->prepare("SELECT id FROM users WHERE nim = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $nim, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $popup_message = "NIM atau Email sudah digunakan.";
    } else {
        $insert = $conn->prepare("INSERT INTO users (nim, nama_lengkap, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("sssss", $nim, $nama_lengkap, $email, $password, $role);

        if ($insert->execute()) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.php';</script>";
            exit;
        } else {
            $popup_message = "Terjadi kesalahan saat menyimpan data: " . $conn->error;
        }
        $insert->close();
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
    <title>Register - Lapor.Kan!</title>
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
                <li><a href="login.php" class="btn-login">LOGIN</a></li>
                <li><a href="register.php" class="btn-register active">REGISTER</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="register-page">
    <div class="register-container">
        <div class="register-header">
            <h2>Lapor.Kan!</h2>
            <p>Portal Register</p>
        </div>
        <div class="register-form-wrapper">
            <form action="register.php" method="POST" class="register-form">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>">
                </div>
                <div class="input-group">
                    <i class="fas fa-id-card"></i>
                    <input type="text" id="nim" name="nim" placeholder="NIM" required value="<?php echo isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : ''; ?>">
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="E-mail" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-submit-register">Register</button>
            </form>
            <p class="login-link">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container footer-content">
        <div class="footer-info">
            <h3>Hubungi Kami - Portal Aduan Fasilitas Kampus</h3>
            <p>Kementerian Komunikasi dan Digital</p>
            <p>Jl. Akses Kampus, Menara Demokrasi Lantai 11</p>
            <p>Gambir, Jakarta Pusat, 10110</p>
            <p>Email: laporkan@emailkampusmu.go.id</p>
        </div>
        <div class="footer-quote">
            <p>Kami siap membantu Anda dalam menciptakan lingkungan kampus yang nyaman dan tertata.</p>
        </div>
    </div>
</footer>

<?php if (!empty($popup_message)): ?>
<script>
    alert("<?php echo addslashes($popup_message); ?>");
</script>
<?php endif; ?>

</body>
</html>