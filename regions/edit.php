<?php require_once __DIR__ . '/../init.php'; require_login(); require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM regions WHERE id=?");
$stmt->execute([$id]);
$region = $stmt->fetch();
if(!$region){ $_SESSION['flash']=['type'=>'danger','msg'=>'Region not found']; redirect('regions/index.php'); }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $stmt = $pdo->prepare("UPDATE regions SET name=?, code=? WHERE id=?");
    $stmt->execute([$name,$code,$id]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Region updated'];
    redirect('regions/index.php');
}

include __DIR__ . '/../includes/header.php'; ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Edit Region</h1>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?php echo e($region['name']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Code</label>
          <input class="form-control" name="code" value="<?php echo e($region['code']); ?>" maxlength="10">
        </div>
      </div>
      <button class="btn btn-primary mt-3">Update</button>
      <a class="btn btn-light mt-3" href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
