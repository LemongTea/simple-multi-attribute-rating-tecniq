<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='laporan';
$data = calculateSmart($pdo);
include __DIR__.'/includes/header.php';
?>
<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
  <div class="p-5 border-b flex justify-between items-center"><div><h3 class="font-semibold text-lg">Laporan Ranking Rekomendasi Laptop</h3><p class="text-sm text-slate-500">Diurutkan berdasarkan nilai akhir tertinggi.</p></div><button onclick="window.print()" class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm">Cetak</button></div>
  <?php if(isset($_GET['saved'])): ?><div class="m-5 p-3 rounded-lg bg-green-50 text-green-700 text-sm">Hasil berhasil disimpan ke tabel hasil.</div><?php endif; ?>
  <div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Ranking</th><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Laptop</th><th class="p-3 text-left">Processor</th><th class="p-3 text-right">Harga</th><th class="p-3 text-right">Nilai Akhir</th></tr></thead><tbody>
  <?php foreach($data['ranking'] as $r): $a=$r['alternatif']; ?><tr class="border-t"><td class="p-3 font-bold"><?= $r['ranking'] ?></td><td class="p-3"><?= e($a['kode']) ?></td><td class="p-3"><?= e($a['merek']) ?></td><td class="p-3"><?= e($a['processor']) ?></td><td class="p-3 text-right"><?= rupiah($a['harga']) ?></td><td class="p-3 text-right font-semibold"><?= number_format($r['nilai_akhir'],3) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>
<style>@media print{aside,header,button{display:none!important}.p-6{padding:0!important}body{background:#fff!important}.shadow-sm{box-shadow:none!important}}</style>
<?php include __DIR__.'/includes/footer.php'; ?>
