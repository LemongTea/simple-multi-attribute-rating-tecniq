<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='alternatif';
$edit=null;
if(isset($_GET['delete'])){ $pdo->prepare('DELETE FROM alternatif WHERE id=?')->execute([(int)$_GET['delete']]); redirect('alternatif.php'); }
if(isset($_GET['edit'])){ $stmt=$pdo->prepare('SELECT * FROM alternatif WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['id']??0);
  $data=[trim($_POST['kode']),trim($_POST['merek']),trim($_POST['processor']),trim($_POST['ram']),trim($_POST['penyimpanan']),(float)$_POST['harga'],trim($_POST['vga']),(float)$_POST['c1'],(float)$_POST['c2'],(float)$_POST['c3'],(float)$_POST['c4']];
  if($id){ $pdo->prepare('UPDATE alternatif SET kode=?,merek=?,processor=?,ram=?,penyimpanan=?,harga=?,vga=?,c1=?,c2=?,c3=?,c4=? WHERE id=?')->execute([...$data,$id]); }
  else { $pdo->prepare('INSERT INTO alternatif (kode,merek,processor,ram,penyimpanan,harga,vga,c1,c2,c3,c4) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($data); }
  redirect('alternatif.php');
}
$rows=$pdo->query('SELECT * FROM alternatif ORDER BY kode')->fetchAll();
include __DIR__.'/includes/header.php';
?>
<div class="bg-white rounded-xl border shadow-sm p-5 mb-6">
  <h3 class="font-semibold text-lg mb-4"><?= $edit?'Edit':'Tambah' ?> Data Laptop</h3>
  <form method="post" class="grid md:grid-cols-4 gap-4">
    <input type="hidden" name="id" value="<?= e($edit['id']??'') ?>">
    <div><label class="text-sm">Kode</label><input name="kode" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['kode']??'') ?>" required></div>
    <div><label class="text-sm">Merek / Tipe</label><input name="merek" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['merek']??'') ?>" required></div>
    <div><label class="text-sm">Processor</label><input name="processor" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['processor']??'') ?>" required></div>
    <div><label class="text-sm">RAM</label><input name="ram" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['ram']??'') ?>" required></div>
    <div><label class="text-sm">Penyimpanan</label><input name="penyimpanan" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['penyimpanan']??'') ?>" required></div>
    <div><label class="text-sm">Harga</label><input type="number" step="0.01" name="harga" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['harga']??'') ?>" required></div>
    <div class="md:col-span-2"><label class="text-sm">VGA</label><input name="vga" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['vga']??'') ?>" required></div>
    <div><label class="text-sm">C1 User</label><input type="number" step="0.0001" min="0" name="c1" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['c1']??'') ?>" required></div>
    <div><label class="text-sm">C2 Budget</label><input type="number" step="0.0001" min="0" name="c2" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['c2']??'') ?>" required></div>
    <div><label class="text-sm">C3 Ukuran Layar</label><input type="number" step="0.0001" min="0" name="c3" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['c3']??'') ?>" required></div>
    <div><label class="text-sm">C4 Penggunaan</label><input type="number" step="0.0001" min="0" name="c4" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['c4']??'') ?>" required></div>
    <div class="md:col-span-4"><button class="bg-blue-600 text-white rounded-lg px-4 py-2">Simpan</button><?php if($edit): ?><a href="alternatif.php" class="ml-2 text-sm text-slate-500">Batal</a><?php endif; ?></div>
  </form>
</div>
<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
  <div class="p-5 border-b"><h3 class="font-semibold">Data Laptop / Alternatif</h3></div>
  <div class="overflow-x-auto"><table class="w-full text-xs"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Merek</th><th class="p-3 text-left">Processor</th><th class="p-3">RAM</th><th class="p-3">Storage</th><th class="p-3 text-right">Harga</th><th class="p-3">C1</th><th class="p-3">C2</th><th class="p-3">C3</th><th class="p-3">C4</th><th class="p-3">Aksi</th></tr></thead><tbody>
  <?php foreach($rows as $r): ?><tr class="border-t hover:bg-slate-50"><td class="p-3 font-medium"><?= e($r['kode']) ?></td><td class="p-3"><?= e($r['merek']) ?></td><td class="p-3"><?= e($r['processor']) ?></td><td class="p-3 text-center"><?= e($r['ram']) ?></td><td class="p-3 text-center"><?= e($r['penyimpanan']) ?></td><td class="p-3 text-right"><?= rupiah($r['harga']) ?></td><td class="p-3 text-center"><?= e($r['c1']) ?></td><td class="p-3 text-center"><?= e($r['c2']) ?></td><td class="p-3 text-center"><?= e($r['c3']) ?></td><td class="p-3 text-center"><?= e($r['c4']) ?></td><td class="p-3 whitespace-nowrap"><a class="text-blue-600" href="?edit=<?= $r['id'] ?>">Edit</a> <a class="text-red-600 ml-2" onclick="return confirm('Hapus data?')" href="?delete=<?= $r['id'] ?>">Hapus</a></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
