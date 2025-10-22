<?php require_once __DIR__ . '/../init.php'; require_login(); require_admin();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['csv'])){
    if(is_uploaded_file($_FILES['csv']['tmp_name'])){
        $f = fopen($_FILES['csv']['tmp_name'], 'r');
        // expected header: region_code,year,total,male,female,age_0_14,age_15_64,age_65_plus
        $header = fgetcsv($f);
        $insert = $pdo->prepare("INSERT INTO populations(region_id,year,total_population,male,female,age_0_14,age_15_64,age_65_plus)
                                 VALUES(?,?,?,?,?,?,?,?)");
        $findRegion = $pdo->prepare("SELECT id FROM regions WHERE code = ? LIMIT 1");
        $count=0;
        while(($row = fgetcsv($f))!==false){
            [$code,$year,$total,$male,$female,$a0,$a15,$a65] = $row;
            $findRegion->execute([$code]);
            $rid = $findRegion->fetch()['id'] ?? null;
            if($rid){
                $insert->execute([(int)$rid,(int)$year,(int)$total,(int)$male,(int)$female,(int)$a0,(int)$a15,(int)$a65]);
                $count++;
            }
        }
        fclose($f);
        $_SESSION['flash']=['type'=>'success','msg'=>"Imported {$count} rows"];
        redirect('populations/index.php');
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Import CSV</h1>
    <p class="text-muted small">CSV header: <code>region_code,year,total,male,female,age_0_14,age_15_64,age_65_plus</code></p>
    <form method="post" enctype="multipart/form-data">
      <input type="file" name="csv" class="form-control" accept=".csv" required>
      <button class="btn btn-primary mt-3">Upload</button>
      <a class="btn btn-light mt-3" href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
