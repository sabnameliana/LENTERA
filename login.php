<?php
session_start();
include "config/koneksi.php";

$error = "";
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "gagal") {
        $error = "Username atau password salah. Silakan coba lagi.";
    } elseif ($_GET['pesan'] == "belum_login") {
        $error = "Silakan login terlebih dahulu untuk mengakses sistem.";
    }
}

if (isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = md5($_POST['password']);

    // Sesuaikan nama tabel 't_admin' jika berbeda di database
    $query = mysqli_query($conn, "SELECT * FROM t_admin WHERE username='$username' AND password='$password' LIMIT 1");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        session_regenerate_id(true);

        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['status'] = "login";
        $_SESSION['role'] = $data['role'];
        $_SESSION['id_pelatih'] = $data['id_pelatih'];

        if ($data['role'] == "admin") {
            header("Location: dashboard_admin.php");
        } elseif ($data['role'] == "guru") {
            header("Location: index_guru.php");
        } else {
            header("Location: dashboard_admin.php");
        }
        exit();
    } else {
        header("Location: login.php?pesan=gagal");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Sesuaikan path CSS Bootstrap 5 kamu jika berbeda -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        :root {
            --primary: #8B5A2B;
            --primary-dark: #6F451E;
            --dark: #2C1E11;
            --light: #FDFBF7;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #FDFBF7 0%, #F2E6D5 100%);
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 860px;
            border: 1px solid #eadcc8;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(44, 30, 17, 0.1);
            background: #ffffff;
        }

        .login-brand-side {
            background: linear-gradient(160deg, var(--primary) 0%, var(--dark) 100%);
            color: #ffffff;
            padding: 40px 28px;
        }

        .login-brand-side img {
            width: 88px;
            height: 88px;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.95);
            padding: 10px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(139, 90, 43, 0.18);
        }

        .btn-lentera-login {
            background-color: var(--primary);
            border: none;
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 11px 18px;
            border-radius: 10px;
            transition: 0.25s;
        }

        .btn-lentera-login:hover,
        .btn-lentera-login:focus {
            background-color: var(--primary-dark);
            color: #ffffff;
        }

        .toggle-pw-btn {
            cursor: pointer;
            background-color: #faf7f2;
            border-color: #ced4da;
            color: #5c4b3c;
        }
    </style>
</head>

<body>

    <div class="login-card row g-0">
        <div class="col-md-5 login-brand-side d-flex flex-column justify-content-center align-items-center text-center">
            <img src="assets/img/tari_logo.png" alt="Logo Sanggar Lentera" class="mb-3">
            <h2 class="h4 fw-bold mb-1">Sanggar Seni Lentera</h2>
            <p class="small mb-0" style="color: #ead8c3;">Sistem Informasi Manajemen &amp; Kegiatan Tari</p>
        </div>

        <div class="col-md-7 p-4 p-sm-5 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Login ke Akun</h1>
                <p class="text-muted small mb-0">Masuk menggunakan akun admin atau pelatih terdaftar.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
                    <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form action="" method="POST" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label fw-medium small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-medium small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button class="btn toggle-pw-btn" type="button" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                            <i class="fa-regular fa-eye-slash" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-lentera-login">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> LOGIN
                    </button>
                </div>

                <div class="text-center">
                    <a href="index.php" class="text-decoration-none small text-muted">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Utama
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sesuaikan path JS Bootstrap 5 kamu jika berbeda -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePasswordBtn = document.querySelector("#togglePassword");
        const passwordInput = document.querySelector("#password");
        const toggleIcon = document.querySelector("#toggleIcon");

        togglePasswordBtn.addEventListener("click", function() {
            const isPassword = passwordInput.getAttribute("type") === "password";
            passwordInput.setAttribute("type", isPassword ? "text" : "password");
            toggleIcon.classList.toggle("fa-eye-slash", !isPassword);
            toggleIcon.classList.toggle("fa-eye", isPassword);
        });
    </script>

</body>

</html>