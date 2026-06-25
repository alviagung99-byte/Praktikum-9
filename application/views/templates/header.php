<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Praktikum 8 CI3'; ?></title>
    <style>
        body{font-family:Arial,sans-serif;background:#f4f7fb;margin:0;color:#222}.container{max-width:1100px;margin:auto;padding:25px}.top{background:#2563eb;color:white;padding:22px}.top h1{margin:0}.nav{background:white;padding:14px 25px;box-shadow:0 2px 8px rgba(0,0,0,.08)}.nav a{margin-right:15px;text-decoration:none;color:#2563eb;font-weight:bold}.card{background:white;border-radius:12px;padding:22px;margin-bottom:18px;box-shadow:0 2px 10px rgba(0,0,0,.06)}.btn{display:inline-block;padding:9px 14px;border-radius:7px;text-decoration:none;border:0;cursor:pointer}.btn-primary{background:#2563eb;color:white}.btn-danger{background:#dc2626;color:white}.btn-warning{background:#f59e0b;color:#111}.btn-info{background:#0891b2;color:white}table{width:100%;border-collapse:collapse;background:white}th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left}th{background:#2563eb;color:white}input,textarea{width:100%;padding:10px;border:1px solid #bbb;border-radius:6px;box-sizing:border-box}label{font-weight:bold;margin-top:12px;display:block}.alert{padding:12px;border-radius:8px;margin-bottom:15px}.success{background:#dcfce7;color:#166534}.error{background:#fee2e2;color:#991b1b}.post-img{max-width:100px;border-radius:8px}.detail-img{max-width:450px;width:100%;border-radius:10px}.footer{text-align:center;color:#666;padding:20px}
    </style>
</head>
<body>
<div class="top"><div class="container"><h1>Praktikum 8 - CodeIgniter 3 CRUD</h1><p>MVC, Login, Dashboard, CRUD, dan Upload File</p></div></div>
<div class="nav"><a href="<?= base_url('dashboard'); ?>">Dashboard</a><a href="<?= base_url('posts'); ?>">Data Post</a><a href="<?= base_url('posts/create'); ?>">Tambah Data</a><a href="<?= base_url('auth/logout'); ?>">Logout</a></div>
<div class="container">
<?php if ($this->session->flashdata('success')): ?><div class="alert success"><?= $this->session->flashdata('success'); ?></div><?php endif; ?>
<?php if ($this->session->flashdata('error')): ?><div class="alert error"><?= $this->session->flashdata('error'); ?></div><?php endif; ?>
