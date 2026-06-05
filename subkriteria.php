<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$current='subkriteria';
$edit=null;
if (isset($_GET['delete'])) { $pdo->prepare('DELETE FROM sub_kriteria WHERE id=?')->execute([(int)$_GET['delete']]); redirect('subkriteria.php'); }
if (isset($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM sub_kriteria WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)($_POST['id']??0); $data=[(int)$_POST['kriteria_id'], trim($_POST['nama']), (float)$_POST['nilai']];
    if($id){ $pdo->prepare('UPDATE sub_kriteria SET kriteria_id=?, nama=?, nilai=? WHERE id=?')->execute([...$data,$id]); }
    else { $pdo->prepare('INSERT INTO sub_kriteria (kriteria_id,nama,nilai) VALUES (?,?,?)')->execute($data); }
    redirect('subkriteria.php');
}
$kriteria=$pdo->query('SELECT * FROM kriteria ORDER BY kode')->fetchAll();
$rows=$pdo->query('SELECT sk.*, k.kode, k.nama AS nama_kriteria FROM sub_kriteria sk JOIN kriteria k ON sk.kriteria_id=k.id ORDER BY k.kode, sk.nilai')->fetchAll();
include __DIR__.'/includes/header.php';
?>
<div class="grid lg:grid-cols-3 gap-6">
<form method="post" class="bg-white rounded-xl border shadow-sm p-5 space-y-4">
<h3 class="font-semibold text-lg"><?= $edit?'Edit':'Tambah' ?> Subkriteria</h3><input type="hidden" name="id" value="<?= e($edit['id']??'') ?>">
<div><label class="text-sm">Kriteria</label><select name="kriteria_id" class="w-full border rounded-lg px-3 py-2" required><?php foreach($kriteria as $k): ?><option value="<?= $k['id'] ?>" <?= (($edit['kriteria_id']??'')==$k['id'])?'selected':'' ?>><?= e($k['kode'].' - '.$k['nama']) ?></option><?php endforeach; ?></select></div>
<div><label class="text-sm">Nama Subkriteria</label><input name="nama" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['nama']??'') ?>" required></div>
<div><label class="text-sm">Nilai</label><input type="number" step="0.0001" name="nilai" class="w-full border rounded-lg px-3 py-2" value="<?= e($edit['nilai']??'') ?>" required></div>
<button class="bg-blue-600 text-white rounded-lg px-4 py-2">Simpan</button><?php if($edit): ?><a href="subkriteria.php" class="ml-2 text-sm text-slate-500">Batal</a><?php endif; ?>
</form>
<div class="lg:col-span-2 bg-white rounded-xl border shadow-sm overflow-hidden"><div class="p-5 border-b"><h3 class="font-semibold">Data Subkriteria</h3></div><div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-3 text-left">Kriteria</th><th class="p-3 text-left">Subkriteria</th><th class="p-3 text-right">Nilai</th><th class="p-3">Aksi</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr class="border-t"><td class="p-3"><?= e($r['kode'].' - '.$r['nama_kriteria']) ?></td><td class="p-3"><?= e($r['nama']) ?></td><td class="p-3 text-right"><?= e($r['nilai']) ?></td><td class="p-3 text-center"><a class="text-blue-600" href="?edit=<?= $r['id'] ?>">Edit</a> <a class="text-red-600 ml-2" onclick="return confirm('Hapus data?')" href="?delete=<?= $r['id'] ?>">Hapus</a></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
