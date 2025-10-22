<?php require_once __DIR__ . '/../init.php'; require_login();
$region_id = (int)($_GET['region_id'] ?? 0);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="populations_export.csv"');

$out = fopen('php://output','w');
fputcsv($out, ['region_code','year','total','male','female','age_0_14','age_15_64','age_65_plus']);

$sql = "SELECT r.code, p.year, p.total_population, p.male, p.female, p.age_0_14, p.age_15_64, p.age_65_plus
        FROM populations p JOIN regions r ON r.id=p.region_id";
$args = [];
if($region_id){
  $sql .= " WHERE p.region_id=?";
  $args[] = $region_id;
}
$sql .= " ORDER BY r.code, p.year";
$stmt = $pdo->prepare($sql);
$stmt->execute($args);

while($row = $stmt->fetch(PDO::FETCH_NUM)){
    fputcsv($out, $row);
}
fclose($out);
exit;
