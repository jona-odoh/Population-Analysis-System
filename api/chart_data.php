<?php require_once __DIR__ . '/../init.php'; require_login();
header('Content-Type: application/json');

// Build dataset per region over years
$years = $pdo->query("SELECT DISTINCT year FROM populations ORDER BY year")->fetchAll(PDO::FETCH_COLUMN);
$regions = $pdo->query("SELECT id,name FROM regions ORDER BY name")->fetchAll();

$datasets = [];
$get = $pdo->prepare("SELECT year,total_population FROM populations WHERE region_id=? ORDER BY year");
foreach($regions as $r){
    $get->execute([$r['id']]);
    $byYear = $get->fetchAll();
    $map = [];
    foreach($byYear as $row){ $map[$row['year']] = (int)$row['total_population']; }
    $data = [];
    foreach($years as $y){ $data[] = $map[$y] ?? 0; }
    $datasets[] = [
        'label' => $r['name'],
        'data' => $data,
        'tension' => 0.2
    ];
}

echo json_encode([ 'labels'=>$years, 'datasets'=>$datasets ]);
