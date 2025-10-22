<?php require_once __DIR__ . '/../init.php'; require_login();
$region_id = (int)($_GET['region_id'] ?? 0);
$where = ""; $args = [];
if($region_id){ $where = "WHERE p.region_id = ?"; $args[] = $region_id; }

$sql = "SELECT p.*, r.name AS region_name FROM populations p 
        JOIN regions r ON r.id = p.region_id
        $where
        ORDER BY r.name, p.year DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($args);
$rows = $stmt->fetchAll();

$regions = $pdo->query("SELECT * FROM regions ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Populations</h1>
  <div class="d-flex gap-2">
    <form class="d-flex" method="get">
      <select class="form-select" name="region_id" onchange="this.form.submit()">
        <option value="0">All Regions</option>
        <?php foreach($regions as $r): ?>
          <option value="<?php echo e($r['id']); ?>" <?php if($region_id==$r['id']) echo 'selected'; ?> >
            <?php echo e($r['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </form>
    <?php if(is_admin()): ?>
      <a class="btn btn-primary" href="create.php">+ Add Record</a>
      <a class="btn btn-outline-secondary" href="import.php">Import CSV</a>
      <a class="btn btn-outline-success" href="export.php<?php echo $region_id? '?region_id='.$region_id : '' ?>">Export CSV</a>
    <?php endif; ?>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Region</th><th>Year</th><th>Total</th><th>Male</th><th>Female</th>
          <th>0-14</th><th>15-64</th><th>65+</th>
          <?php if(is_admin()): ?><th>Actions</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $row): ?>
        <tr>
          <td><?php echo e($row['region_name']); ?></td>
          <td><?php echo e($row['year']); ?></td>
          <td><?php echo number_format((int)$row['total_population']); ?></td>
          <td><?php echo number_format((int)$row['male']); ?></td>
          <td><?php echo number_format((int)$row['female']); ?></td>
          <td><?php echo number_format((int)$row['age_0_14']); ?></td>
          <td><?php echo number_format((int)$row['age_15_64']); ?></td>
          <td><?php echo number_format((int)$row['age_65_plus']); ?></td>
          <?php if(is_admin()): ?>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo e($row['id']); ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo e($row['id']); ?>" onclick="return confirm('Delete this record?')">Delete</a>
          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
