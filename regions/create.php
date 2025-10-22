<?php require_once __DIR__ . '/../init.php'; require_login(); require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $stmt = $pdo->prepare("INSERT INTO regions(name,code) VALUES(?,?)");
    $stmt->execute([$name,$code]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Region added'];
    redirect('regions/index.php');
}
include __DIR__ . '/../includes/header.php'; ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Add Region</h1>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Code</label>
          <input class="form-control" name="code" maxlength="10">
        </div>
      </div>
      <button class="btn btn-primary mt-3">Save</button>
      <a class="btn btn-light mt-3" href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
