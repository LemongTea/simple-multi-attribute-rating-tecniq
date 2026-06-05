<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='kriteria';
$edit = null;
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM kriteria WHERE id=?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('kriteria.php');
}
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM kriteria WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [trim($_POST['kode']), trim($_POST['nama']), $_POST['atribut'], (float)$_POST['bobot']];
    if ($id) {
        $stmt = $pdo->prepare('UPDATE kriteria SET kode=?, nama=?, atribut=?, bobot=? WHERE id=?');
        $stmt->execute([...$data, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO kriteria (kode,nama,atribut,bobot) VALUES (?,?,?,?)');
        $stmt->execute($data);
    }
    redirect('kriteria.php');
}
$rows = $pdo->query('SELECT * FROM kriteria ORDER BY kode')->fetchAll();
$total = array_sum(array_map(fn($r)=>(float)$r['bobot'], $rows));
include __DIR__ . '/includes/header.php';
?>
<div class="grid lg:grid-cols-3 gap-6">
  <form method="post" class="bg-white rounded-xl border shadow-sm p-5 space-y-4">
    <h3 class="font-semibold text-lg"><?= $edit ? 'Edit' : 'Tambah' ?> Kriteria</h3>
    <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <div><label class="text-sm">Kode</label><input name="kode" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['kode'] ?? '') ?>" required></div>
    <div><label class="text-sm">Nama Kriteria</label><input name="nama" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['nama'] ?? '') ?>" required></div>
    <div><label class="text-sm">Atribut</label><select name="atribut" class="w-full border rounded-lg px-3 py-2"><option value="benefit" <?= (($edit['atribut'] ?? '')==='benefit')?'selected':'' ?>>Benefit</option><option value="cost" <?= (($edit['atribut'] ?? '')==='cost')?'selected':'' ?>>Cost</option></select></div>
    <div><label class="text-sm">Bobot</label><input type="number" step="0.0001" name="bobot" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['bobot'] ?? '') ?>" required></div>
    <button class="bg-blue-600 text-white rounded-lg px-4 py-2">Simpan</button>
    <?php if($edit): ?><a href="kriteria.php" class="ml-2 text-sm text-slate-500">Batal</a><?php endif; ?>
  </form>
  <div class="lg:col-span-2 bg-white rounded-xl border shadow-sm overflow-hidden">
    <div class="p-5 border-b flex justify-between"><h3 class="font-semibold">Data Kriteria</h3><span class="text-sm">Total bobot: <b><?= e($total) ?></b></span></div>
    <div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Atribut</th><th class="p-3 text-right">Bobot</th><th class="p-3">Aksi</th></tr></thead><tbody>
      <?php foreach($rows as $r): ?><tr class="border-t"><td class="p-3"><?= e($r['kode']) ?></td><td class="p-3"><?= e($r['nama']) ?></td><td class="p-3"><?= e($r['atribut']) ?></td><td class="p-3 text-right"><?= e($r['bobot']) ?></td><td class="p-3 text-center"><a class="text-blue-600" href="?edit=<?= $r['id'] ?>">Edit</a> <a class="text-red-600 ml-2" onclick="return confirm('Hapus data?')" href="?delete=<?= $r['id'] ?>">Hapus</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
