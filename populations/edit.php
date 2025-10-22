<?php require_once __DIR__ . '/../init.php'; require_login(); require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM populations WHERE id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if(!$item){ $_SESSION['flash']=['type'=>'danger','msg'=>'Record not found']; redirect('populations/index.php'); }
$regions = $pdo->query("SELECT * FROM regions ORDER BY name")->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt = $pdo->prepare("UPDATE populations SET region_id=?, year=?, total_population=?, male=?, female=?, age_0_14=?, age_15_64=?, age_65_plus=? WHERE id=?");
    $stmt->execute([
        (int)$_POST['region_id'],
        (int)$_POST['year'],
        (int)$_POST['total_population'],
        (int)$_POST['male'],
        (int)$_POST['female'],
        (int)$_POST['age_0_14'],
        (int)$_POST['age_15_64'],
        (int)$_POST['age_65_plus'],
        $id
    ]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Record updated'];
    redirect('populations/index.php');
}

include __DIR__ . '/../includes/header.php'; ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Edit Population Record</h1>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Region</label>
          <select class="form-select" name="region_id" required>
            <?php foreach($regions as $r): ?>
              <option value="<?php echo e($r['id']); ?>" <?php if($item['region_id']==$r['id']) echo 'selected'; ?> >
                <?php echo e($r['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Year</label>
          <input type="number" name="year" class="form-control" value="<?php echo e($item['year']); ?>" min="1900" max="2100" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Total</label>
          <input type="number" name="total_population" class="form-control" value="<?php echo e($item['total_population']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Male</label>
          <input type="number" name="male" class="form-control" value="<?php echo e($item['male']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Female</label>
          <input type="number" name="female" class="form-control" value="<?php echo e($item['female']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Age 0-14</label>
          <input type="number" name="age_0_14" class="form-control" value="<?php echo e($item['age_0_14']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Age 15-64</label>
          <input type="number" name="age_15_64" class="form-control" value="<?php echo e($item['age_15_64']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Age 65+</label>
          <input type="number" name="age_65_plus" class="form-control" value="<?php echo e($item['age_65_plus']); ?>" required>
        </div>
      </div>
      <button class="btn btn-primary mt-3">Update</button>
      <a class="btn btn-light mt-3" href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
