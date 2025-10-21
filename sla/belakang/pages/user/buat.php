<?php
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
?>
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="text-capitalize">Buat data user</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../action/user/store.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="nama_petugasInput" class="form-label">Nama</label>
                                <input type="text" name="nama_petugas" class="form-control" id="nama_petugasInput" placeholder="masukkan nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="emailInput" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="emailInput" placeholder="masukkan email anda" required>
                            </div>
                            <div class="mb-3">
                                <label for="passwordInput" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control" id="passwordInput" placeholder="masukkan password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" aria-label="Default select example" name="role" required>
                                    <option selected>Buka ini untuk memilih menu</option>
                                    <option value="admin">Admin</option>
                                    <option value="petugas">Petugas</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success" name="tombol">Tambah</button>
                            <a href="./index.php" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const togglePassword = document.querySelector("#togglePassword");
    const passwordInput = document.querySelector("#passwordInput");
    const icon = togglePassword.querySelector("i");

    togglePassword.addEventListener("click", function() {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);

        // ganti icon sesuai state
        if (type === "password") {
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    });
</script>
<?php
include '../../partial/footer.php';
include '../../partial/script.php';
?>