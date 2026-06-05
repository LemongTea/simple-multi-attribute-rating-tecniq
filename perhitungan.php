<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='perhitungan';
$data = calculateSmart($pdo);
if(isset($_POST['save_result'])){
  $pdo->exec('TRUNCATE TABLE hasil');
  $stmt=$pdo->prepare('INSERT INTO hasil (alternatif_id,nilai_akhir,ranking) VALUES (?,?,?)');
  foreach($data['ranking'] as $r){ $stmt->execute([$r['alternatif']['id'], $r['nilai_akhir'], $r['ranking']]); }
  redirect('laporan.php?saved=1');
}
include __DIR__.'/includes/header.php';
?>
<div class="space-y-6">
  <div class="bg-white rounded-xl border shadow-sm p-5">
    <div class="flex justify-between items-center mb-4"><h3 class="font-semibold text-lg">Normalisasi Bobot Kriteria</h3><form method="post"><button name="save_result" value="1" class="bg-green-600 text-white rounded-lg px-4 py-2 text-sm">Simpan Hasil ke Database</button></form></div>
    <div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Kriteria</th><th class="p-3 text-left">Atribut</th><th class="p-3 text-right">Bobot</th><th class="p-3 text-right">Rumus</th><th class="p-3 text-right">Ternormalisasi</th></tr></thead><tbody>
    <?php foreach($data['kriteria'] as $k): $nw=$data['normalisasi_bobot'][$k['kode']]??0; ?><tr class="border-t"><td class="p-3"><?= e($k['kode']) ?></td><td class="p-3"><?= e($k['nama']) ?></td><td class="p-3"><?= e($k['atribut']) ?></td><td class="p-3 text-right"><?= e($k['bobot']) ?></td><td class="p-3 text-right"><?= e($k['bobot']) ?>/<?= e($data['total_bobot']) ?></td><td class="p-3 text-right font-medium"><?= number_format($nw,3) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>

  <div class="bg-white rounded-xl border shadow-sm overflow-hidden">
    <div class="p-5 border-b"><h3 class="font-semibold text-lg">Utility dan Nilai Akhir</h3></div>
    <div class="overflow-x-auto"><table class="w-full text-xs"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Rank</th><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Laptop</th><th class="p-3">U C1</th><th class="p-3">U C2</th><th class="p-3">U C3</th><th class="p-3">U C4</th><th class="p-3">C1*w</th><th class="p-3">C2*w</th><th class="p-3">C3*w</th><th class="p-3">C4*w</th><th class="p-3 text-right">Hasil</th></tr></thead><tbody>
    <?php foreach($data['ranking'] as $r): $a=$r['alternatif']; ?><tr class="border-t hover:bg-slate-50"><td class="p-3 font-bold"><?= $r['ranking'] ?></td><td class="p-3"><?= e($a['kode']) ?></td><td class="p-3 min-w-52"><?= e($a['merek']) ?></td><td class="p-3 text-center"><?= number_format($r['utility']['C1'],3) ?></td><td class="p-3 text-center"><?= number_format($r['utility']['C2'],3) ?></td><td class="p-3 text-center"><?= number_format($r['utility']['C3'],3) ?></td><td class="p-3 text-center"><?= number_format($r['utility']['C4'],3) ?></td><td class="p-3 text-center"><?= number_format($r['weighted']['C1'],3) ?></td><td class="p-3 text-center"><?= number_format($r['weighted']['C2'],3) ?></td><td class="p-3 text-center"><?= number_format($r['weighted']['C3'],3) ?></td><td class="p-3 text-center"><?= number_format($r['weighted']['C4'],3) ?></td><td class="p-3 text-right font-semibold"><?= number_format($r['nilai_akhir'],3) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
