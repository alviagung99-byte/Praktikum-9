<head>
    <link rel="stylesheet" href="<?= base_url('assets/css/sidebar.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">SmartEduInclusion</div>
        <div class="logo-subtitle">Admin Portal</div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="<?= base_url('dashboard') ?>" 
                class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
                    <i class="fas fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('users') ?>" 
                class="nav-link <?= ($this->uri->segment(1) == 'users') ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    Manajemen Pengguna
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= base_url('logout') ?>" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</aside>