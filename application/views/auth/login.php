<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Modal</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>
<style>
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        animation: slideDown 0.3s ease;
    }

    .alert-error {
        background-color: #f8d7da;
        border-left: 4px solid #dc3545;
        color: #721c24;
    }

    .error-text {
        color: #ef4444;
        font-size: 13px;
        margin-top: 4px;
        display: block;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<body>
    <!-- Overlay -->
    <div class="modal-overlay show" id="modalLogin">
        <div class="modal-box">
            <h2>Masuk</h2>
            <p class="subtitle">Silakan login ke akun Anda</p>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-error">
                    ✗ <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert" style="background:#d4edda;border-left:4px solid #28a745;color:#155724;">
                    ✓ <?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            
            <form id="loginForm" method="POST" action="<?= base_url('auth/login') ?>">
               <label>Email</label>
               <input type="email" id="emailInput" name="email" placeholder="email@example.com">
               <?= form_error('email', '<small class="error-text">', '</small>') ?><br>

               <label>Password</label>
               <input type="password" id="passwordInput" name="password" placeholder="********">
               
               <button type="submit" class="submit-btn" id="submitBtn">Login</button>
            </form>

            

            <p class="footer-text">
                Belum punya akun? <a href="<?= base_url('auth/register') ?>">Daftar</a>
            </p>
        </div>
    </div>
</body>

</html>