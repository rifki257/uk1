<?php
session_start();

// kalau sudah login, jangan boleh register lagi
if (isset($_SESSION['username'])) {
    header("Location: ../dashboard/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4 text-success">Register</h3>
                        <form action="../user/register_proses.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="@gmail.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telp</label>
                                <input type="text" name="telp" class="form-control" placeholder="0123456789" required>
                            </div>
                            <div class="mb-3 position-relative">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password" required>

                                <!-- Icon toggle mata -->
                                <span id="togglePassword" style="position: absolute; top: 38px; right: 10px; cursor: pointer;">
                                    👁️
                                </span>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Register</button>
                            <p class="text-center mt-3">
                                Sudah punya akun? <a href="login.php">Login</a>
                            </p>
                        </form>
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