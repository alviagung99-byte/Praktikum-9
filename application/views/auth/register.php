<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
    <style>
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #f8d7da; border-left: 4px solid #dc3545; color: #721c24; }
        .error-text { color: #ef4444; font-size: 13px; display: block; margin-top: 4px; }
        select, input[type="file"] { width: 100%; padding: 10px; margin: 6px 0 12px; border: 1px solid #ddd; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="modal-overlay show" id="modalRegister">
        <div class="modal-box">
            <h2>Daftar</h2>
            <p class="subtitle">Buat akun baru</p>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-error">✗ <?= $this->session->flashdata('error'); ?></div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-error">', '</div>'); ?>

            <form method="POST" action="<?= base_url('auth/register_process') ?>" enctype="multipart/form-data">
                <label>Nama</label>
                <input type="text" name="name" placeholder="Nama lengkap" value="<?= set_value('name') ?>">
                <?= form_error('name', '<small class="error-text">', '</small>') ?>

                <label>Email</label>
                <input type="email" name="email" placeholder="email@example.com" value="<?= set_value('email') ?>">
                <?= form_error('email', '<small class="error-text">', '</small>') ?>

                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter">
                <?= form_error('password', '<small class="error-text">', '</small>') ?>

                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" placeholder="Ulangi password">
                <?= form_error('confirm_password', '<small class="error-text">', '</small>') ?>

                <label>Role</label>
                <select name="role">
                    <option value="">-- Pilih Role --</option>
                    <option value="Admin" <?= set_select('role', 'Admin') ?>>Admin</option>
                    <option value="Guru" <?= set_select('role', 'Guru') ?>>Guru</option>
                    <option value="Siswa" <?= set_select('role', 'Siswa') ?>>Siswa</option>
                    <option value="User" <?= set_select('role', 'User') ?>>User</option>
                </select>
                <?= form_error('role', '<small class="error-text">', '</small>') ?>

                <label>Foto Profil <small>(opsional)</small></label>
                <input type="file" name="fileToUpload" accept="image/*">

                <button type="submit" class="submit-btn">Daftar</button>
            </form>

            <p class="footer-text">
                Sudah punya akun? <a href="<?= base_url('auth') ?>">Login</a>
            </p>
        </div>
    </div>
</body>
</html>
