<?php require_once __DIR__ . '/init.php'; require_login();

// Stats
$totalRegions = $pdo->query("SELECT COUNT(*) AS c FROM regions")->fetch()['c'] ?? 0;
$totalPopulation = $pdo->query("SELECT COALESCE(SUM(total_population),0) AS t FROM populations")->fetch()['t'] ?? 0;
$latestYear = $pdo->query("SELECT MAX(year) AS y FROM populations")->fetch()['y'] ?? null;

include __DIR__ . '/includes/header.php'; ?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Regions</div>
            <div class="fs-4 fw-bold"><?php echo e($totalRegions); ?></div>
          </div>
          <div class="display-6">🗺️</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Total Population (all years)</div>
            <div class="fs-4 fw-bold"><?php echo number_format((int)$totalPopulation); ?></div>
          </div>
          <div class="display-6">👥</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Latest Data Year</div>
            <div class="fs-4 fw-bold"><?php echo e($latestYear ?? '—'); ?></div>
          </div>
          <div class="display-6">📅</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center">
      <h2 class="h5 mb-0">Population Trend</h2>
      <a class="btn btn-sm btn-outline-primary" href="reports/overview.php">Open Reports</a>
    </div>
    <canvas id="trend" height="100"></canvas>
  </div>
</div>

<script>
fetch('api/chart_data.php')
  .then(r => r.json())
  .then(d => {
    const ctx = document.getElementById('trend');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: d.labels,
        datasets: d.datasets
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
      }
    });
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
