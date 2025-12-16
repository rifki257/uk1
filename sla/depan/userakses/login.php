<?php
session_start();

// Kalau sudah login, langsung ke dashboard
if (!empty($_SESSION['user_id'])) {
    header("Location: ../user/login_proses.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        rel="icon"
        href="./partial/foto/hahehong.png"
        type="image/x-icon" />

</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">
<a href=""></a>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4 text-primary">Login</h3>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                        <?php endif; ?>

                        <form action="../user/login_proses.php" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username / Email</label>
                                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username anda" required>
                            </div>
                            <div class="mb-3 position-relative">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password" required>

                                <!-- Icon toggle mata -->
                                <span id="togglePassword" style="position: absolute; top: 38px; right: 10px; cursor: pointer;">
                                    👁️
                                </span>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <p class="text-center mt-3">
                            Belum punya akun? <a href="./register.php">Register</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Ganti icon sesuai state
            togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
        });
    </script>
</body>

</html>