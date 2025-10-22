<?php require_once __DIR__ . '/../init.php'; require_login();

$regions = $pdo->query("SELECT * FROM regions ORDER BY name")->fetchAll();
$latestYear = $pdo->query("SELECT MAX(year) FROM populations")->fetchColumn();

// Top 10 regions by latest year
$stmt = $pdo->prepare("SELECT r.name, p.total_population
                       FROM populations p JOIN regions r ON r.id=p.region_id
                       WHERE p.year=?
                       ORDER BY p.total_population DESC
                       LIMIT 10");
$stmt->execute([$latestYear]);
$top = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Reports Overview</h1>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6">Top 10 Regions by Population (<?php echo e($latestYear ?? '—'); ?>)</h2>
        <canvas id="top10" height="300"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6">Age Group Shares (Latest Year)</h2>
        <form class="row g-2 mb-2" method="get" id="ageForm">
          <div class="col-8">
            <select class="form-select" name="region_id" id="region_id">
              <?php foreach($regions as $r): ?>
                <option value="<?php echo e($r['id']); ?>"><?php echo e($r['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-4">
            <button class="btn btn-outline-primary w-100">Update</button>
          </div>
        </form>
        <canvas id="agePie" height="300"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
fetch('../api/chart_data.php').then(r=>r.json()).then(all=>{
  // use latest dataset values to build top10 (sum of latest year per region)
  const latestIndex = all.labels.length - 1;
  const items = all.datasets.map(d => ({ name: d.label, value: d.data[latestIndex] || 0 }));
  items.sort((a,b)=>b.value-a.value);
  const top = items.slice(0,10);
  new Chart(document.getElementById('top10'),{
    type:'bar',
    data:{ labels: top.map(i=>i.name), datasets:[{ label:'Population', data: top.map(i=>i.value)}] },
    options:{ plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
  });
});

const ageCanvas = document.getElementById('agePie');
async function loadAge(){
  const fd = new FormData(document.getElementById('ageForm'));
  const rid = fd.get('region_id');
  const res = await fetch('region_age.php?region_id='+rid);
  const d = await res.json();
  new Chart(ageCanvas,{
    type:'pie',
    data:{
      labels:['0-14','15-64','65+'],
      datasets:[{ data:[d.a0_14, d.a15_64, d.a65_plus] }]
    }
  });
}
document.getElementById('ageForm').addEventListener('submit', (e)=>{ e.preventDefault(); loadAge(); });
loadAge();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
