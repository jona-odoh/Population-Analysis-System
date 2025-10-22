<?php require_once __DIR__ . '/../init.php'; require_login(); require_admin();
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare("DELETE FROM populations WHERE id=?")->execute([$id]);
$_SESSION['flash']=['type'=>'success','msg'=>'Record deleted'];
redirect('populations/index.php');
