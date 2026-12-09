<!-- template/header.php (Modul Praktikum 10, bagian 7.2) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP</title>
    <style>
        body { font-family: sans-serif; margin: 0; }
        header { background: #1f6f54; color: #fff; padding: 12px 20px; }
        header h1 { margin: 0; font-size: 22px; }
        .layout { display: flex; }
        nav { width: 200px; background: #f2f2f2; padding: 16px; }
        nav a { display: block; margin-bottom: 10px; color: #1f6f54; }
        main { flex: 1; padding: 20px; }
        footer { background: #eee; padding: 10px 20px; text-align: center; }
        .error { color: #b00020; }
        .sukses { color: #1f6f54; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
