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
        .artikel-tools { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 16px 0; }
        .artikel-tools input[type="search"] { min-width: 260px; padding: 8px; }
        .artikel-tools select { padding: 8px; }
        .artikel-table { border-collapse: collapse; width: 100%; }
        .artikel-table th, .artikel-table td { border: 1px solid #ccc; padding: 6px; text-align: left; vertical-align: top; }
        #pagination { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; margin-top: 14px; }
        #pagination button { padding: 6px 10px; cursor: pointer; }
        #pagination button.active-page { background: #1f6f54; color: #fff; font-weight: bold; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
