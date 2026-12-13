<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_home();
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
try {
    if (!$id) throw new RuntimeException('ID aset tidak valid.');
    $pdo = db();
    $stmt = $pdo->prepare('SELECT file_path FROM multimedia WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) throw new RuntimeException('Aset tidak ditemukan.');
    $delete = $pdo->prepare('DELETE FROM multimedia WHERE id = ?');
    $delete->execute([$id]);
    delete_local_file((string)$item['file_path']);
    $_SESSION['flash'] = ['type'=>'success','message'=>'Aset berhasil dihapus.'];
} catch (Throwable $e) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Gagal menghapus aset: ' . $e->getMessage()];
}
redirect_home();
