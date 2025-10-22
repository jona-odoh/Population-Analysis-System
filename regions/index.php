<?php require_once __DIR__ . '/../init.php'; require_login();
$regions = $pdo->query("SELECT * FROM regions ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Regions</h1>
  <?php if(is_admin()): ?><a class="btn btn-primary" href="create.php">+ Add Region</a><?php endif; ?>
</div>
<div class="card shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($regions as $r): ?>
        <tr>
          <td><?php echo e($r['id']); ?></td>
          <td><?php echo e($r['name']); ?></td>
          <td><?php echo e($r['code']); ?></td>
          <td>
            <a class="btn btn-sm btn-outline-secondary" href="../populations/index.php?region_id=<?php echo e($r['id']); ?>">View Data</a>
            <?php if(is_admin()): ?>
              <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo e($r['id']); ?>">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo e($r['id']); ?>" onclick="return confirm('Delete this region?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
