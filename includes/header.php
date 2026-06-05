<?php $current = $current ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMART Laptop</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div class="min-h-screen flex">
  <aside class="w-72 bg-white border-r border-slate-200 hidden md:block">
    <div class="p-6 border-b">
      <h1 class="text-xl font-bold text-blue-700">CRM SMART</h1>
      <p class="text-sm text-slate-500">Rekomendasi Laptop</p>
    </div>
    <nav class="p-4 space-y-2">
      <a href="dashboard.php" class="block px-4 py-2 rounded-lg <?= active('dashboard',$current) ?>">Dashboard</a>
      <a href="kriteria.php" class="block px-4 py-2 rounded-lg <?= active('kriteria',$current) ?>">Data Kriteria</a>
      <a href="subkriteria.php" class="block px-4 py-2 rounded-lg <?= active('subkriteria',$current) ?>">Data Subkriteria</a>
      <a href="alternatif.php" class="block px-4 py-2 rounded-lg <?= active('alternatif',$current) ?>">Data Laptop</a>
      <a href="perhitungan.php" class="block px-4 py-2 rounded-lg <?= active('perhitungan',$current) ?>">Perhitungan SMART</a>
      <a href="laporan.php" class="block px-4 py-2 rounded-lg <?= active('laporan',$current) ?>">Laporan Ranking</a>
      <a href="logout.php" class="block px-4 py-2 rounded-lg text-red-600 hover:bg-red-50">Logout</a>
    </nav>
  </aside>
  <main class="flex-1">
    <header class="bg-white border-b px-6 py-4 flex justify-between items-center sticky top-0 z-10">
      <div>
        <h2 class="font-semibold">Sistem Pendukung Keputusan Metode SMART</h2>
        <p class="text-xs text-slate-500">Simple Multi Attribute Rating Technique</p>
      </div>
      <div class="text-sm text-slate-600">Login sebagai: <b><?= e($_SESSION['user']['name'] ?? 'Admin') ?></b></div>
    </header>
    <div class="p-6">
