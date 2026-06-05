<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='dashboard';
$countKriteria = $pdo->query('SELECT COUNT(*) FROM kriteria')->fetchColumn();
$countSub = $pdo->query('SELECT COUNT(*) FROM sub_kriteria')->fetchColumn();
$countAlt = $pdo->query('SELECT COUNT(*) FROM alternatif')->fetchColumn();
include __DIR__ . '/includes/header.php';
?>
<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-xl p-5 shadow-sm border"><p class="text-sm text-slate-500">Kriteria</p><h3 class="text-3xl font-bold"><?= $countKriteria ?></h3></div>
  <div class="bg-white rounded-xl p-5 shadow-sm border"><p class="text-sm text-slate-500">Subkriteria</p><h3 class="text-3xl font-bold"><?= $countSub ?></h3></div>
  <div class="bg-white rounded-xl p-5 shadow-sm border"><p class="text-sm text-slate-500">Data Laptop</p><h3 class="text-3xl font-bold"><?= $countAlt ?></h3></div>
</div>
<div class="bg-white rounded-xl p-6 shadow-sm border">
  <h3 class="text-lg font-semibold mb-3">Alur SMART</h3>
  <ol class="list-decimal pl-5 space-y-1 text-sm text-slate-700">
    <li>Menentukan kriteria dan bobot.</li>
    <li>Normalisasi bobot: bobot / total bobot.</li>
    <li>Menentukan nilai parameter alternatif.</li>
    <li>Menghitung utility benefit/cost.</li>
    <li>Menghitung nilai akhir dan ranking.</li>
  </ol>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
