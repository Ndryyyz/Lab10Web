<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular - Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        header { background: #1f4e79; color: #fff; padding: 12px 24px; }
        header h1 { margin: 0; font-size: 22px; }
        .layout { display: flex; min-height: 70vh; }
        nav { width: 200px; background: #dbe7f3; padding: 16px; }
        nav a { display: block; padding: 8px 0; color: #1f4e79; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { flex: 1; padding: 20px 24px; background: #fff; }
        table { border-collapse: collapse; }
        table.data { width: 100%; }
        table.data th, table.data td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        table.data th { background: #eef3f8; }
        td { padding: 4px 8px; }
        input[type=text], input[type=email], input[type=password], input[type=number], input[type=date], select, textarea { padding: 6px; width: 260px; }
        button { padding: 7px 16px; cursor: pointer; }
        .pesan { padding: 8px 12px; background: #e7f5e9; border: 1px solid #9ccfa3; margin-bottom: 12px; }
        .error { background: #fdeaea; border-color: #e0a0a0; }
        footer { text-align: center; padding: 12px; background: #eee; font-size: 13px; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>