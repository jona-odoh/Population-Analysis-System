<?php require_once __DIR__ . '/../init.php'; require_login();
header('Content-Type: application/json');
$region_id = (int)($_GET['region_id'] ?? 0);
$year = $pdo->query("SELECT MAX(year) FROM populations")->fetchColumn();
$stmt = $pdo->prepare("SELECT age_0_14, age_15_64, age_65_plus FROM populations WHERE region_id=? AND year=? LIMIT 1");
$stmt->execute([$region_id, $year]);
$row = $stmt->fetch() ?: ['age_0_14'=>0,'age_15_64'=>0,'age_65_plus'=>0];
echo json_encode([ 'a0_14'=>(int)$row['age_0_14'], 'a15_64'=>(int)$row['age_15_64'], 'a65_plus'=>(int)$row['age_65_plus'] ]);
