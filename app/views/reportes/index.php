<div class="dash">
  <aside class="dash-side">
    <div class="brand"><a class="gf-logo" href="/">GYM<span>FIT</span></a></div>
    <div class="user-mini">
      <img src="https://i.pravatar.cc/100?img=12" alt="">
      <div><small class="text-secondary d-block">Entrenador</small><strong><?= esc($_SESSION['user']['nombre'] ?? '') ?></strong></div>
    </div>
    <ul class="menu">
      <li><a href="/entrenador"><i class="bi bi-people-fill"></i> Clientes</a></li>
      <li><a href="/rutinas/historial"><i class="bi bi-list-check"></i> Rutinas</a></li>
      <li><a class="active" href="/reportes"><i class="bi bi-graph-up"></i> Reportes</a></li>
      <li><a href="#"><i class="bi bi-gear"></i> Configuración</a></li>
    </ul>
    <div class="logout"><a href="#" onclick="logout();return false;"><i class="bi bi-box-arrow-left"></i> Cerrar sesión</a></div>
  </aside>

  <main class="dash-main">
    <h3 class="fw-bold mb-1">Reportes estadísticos</h3>
    <p class="text-secondary mb-4">Visualiza métricas e históricos del sistema</p>

    <div class="row g-4">

      <!-- Reporte 1: Usuarios por rol -->
      <div class="col-lg-6">
        <div class="gf-card">
          <h5 class="fw-bold mb-3"><i class="bi bi-people-fill gf-red"></i> Usuarios por rol</h5>
          <div class="table-responsive mb-3">
            <table class="table table-dark table-sm mb-0">
              <thead>
                <tr><th>Rol</th><th class="text-end">Total</th><th class="text-end">%</th></tr>
              </thead>
              <tbody>
                <?php foreach ($usersByRole as $row): ?>
                <tr>
                  <td><?= esc($row['rol']) ?></td>
                  <td class="text-end"><?= (int) $row['total'] ?></td>
                  <td class="text-end"><?= round((float) $row['porcentaje'], 1) ?>%</td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <canvas id="chartUsersByRole" height="200"></canvas>
        </div>
      </div>

      <!-- Reporte 2: Rutinas por fecha -->
      <div class="col-lg-6">
        <div class="gf-card">
          <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check gf-red"></i> Rutinas asignadas (30 días)</h5>
          <div class="table-responsive mb-3">
            <table class="table table-dark table-sm mb-0">
              <thead>
                <tr><th>Fecha</th><th class="text-end">Rutinas</th><th class="text-end">Clientes</th></tr>
              </thead>
              <tbody>
                <?php foreach ($routinesByDate as $row): ?>
                <tr>
                  <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td>
                  <td class="text-end"><?= (int) $row['total'] ?></td>
                  <td class="text-end"><?= (int) $row['clientes_atendidos'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <canvas id="chartRoutinesByDate" height="200"></canvas>
        </div>
      </div>

      <!-- Reporte 3: Registros mensuales -->
      <div class="col-lg-6">
        <div class="gf-card">
          <h5 class="fw-bold mb-3"><i class="bi bi-graph-up gf-red"></i> Registros mensuales</h5>
          <div class="table-responsive mb-3">
            <table class="table table-dark table-sm mb-0">
              <thead>
                <tr><th>Mes</th><th class="text-end">Total</th><th class="text-end">Entrenadores</th><th class="text-end">Clientes</th></tr>
              </thead>
              <tbody>
                <?php foreach ($monthlyRegs as $row): ?>
                <tr>
                  <td><?= esc($row['mes']) ?></td>
                  <td class="text-end"><?= (int) $row['total'] ?></td>
                  <td class="text-end"><?= (int) $row['entrenadores'] ?></td>
                  <td class="text-end"><?= (int) $row['clientes'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <canvas id="chartMonthlyRegs" height="200"></canvas>
        </div>
      </div>

      <!-- Reporte 4: Top entrenadores -->
      <div class="col-lg-6">
        <div class="gf-card">
          <h5 class="fw-bold mb-3"><i class="bi bi-trophy gf-red"></i> Entrenadores con más clientes</h5>
          <div class="table-responsive">
            <table class="table table-dark table-sm mb-0">
              <thead>
                <tr><th>#</th><th>Nombre</th><th class="text-end">Clientes</th></tr>
              </thead>
              <tbody>
                <?php $i = 1; foreach ($topTrainers as $row): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= esc($row['nombre']) ?></td>
                  <td class="text-end"><?= (int) $row['total_clientes'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(async () => {
  const u = await requireRole('entrenador');
  if (!u) return;

  const chartOptions = {
    responsive: true,
    plugins: {
      legend: {
        labels: { color: '#f4f4f4' }
      }
    },
    scales: {
      x: { ticks: { color: '#9a9a9a' }, grid: { color: '#2a2a2a' } },
      y: { ticks: { color: '#9a9a9a' }, grid: { color: '#2a2a2a' }, beginAtZero: true }
    }
  };

  // Gráfico 1: Usuarios por rol (Doughnut)
  new Chart(document.getElementById('chartUsersByRole'), {
    type: 'doughnut',
    data: {
      labels: <?= json_encode(array_map(fn($r) => $r['rol'], $usersByRole), JSON_UNESCAPED_UNICODE) ?>,
      datasets: [{
        data: <?= json_encode(array_map(fn($r) => (int) $r['total'], $usersByRole)) ?>,
        backgroundColor: ['#e63946', '#457b9d', '#2a9d8f', '#f4a261'],
        borderColor: '#1a1a1a'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          labels: { color: '#f4f4f4' }
        }
      }
    }
  });

  // Gráfico 2: Rutinas por fecha (Line)
  new Chart(document.getElementById('chartRoutinesByDate'), {
    type: 'line',
    data: {
      labels: <?= json_encode(array_map(fn($r) => $r['fecha'], $routinesByDate), JSON_UNESCAPED_UNICODE) ?>,
      datasets: [
        {
          label: 'Rutinas',
          data: <?= json_encode(array_map(fn($r) => (int) $r['total'], $routinesByDate)) ?>,
          borderColor: '#e63946',
          backgroundColor: 'rgba(230,57,70,0.1)',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Clientes atendidos',
          data: <?= json_encode(array_map(fn($r) => (int) $r['clientes_atendidos'], $routinesByDate)) ?>,
          borderColor: '#457b9d',
          backgroundColor: 'rgba(69,123,157,0.1)',
          fill: true,
          tension: 0.3
        }
      ]
    },
    options: chartOptions
  });

  // Gráfico 3: Registros mensuales (Bar)
  new Chart(document.getElementById('chartMonthlyRegs'), {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_map(fn($r) => $r['mes'], $monthlyRegs), JSON_UNESCAPED_UNICODE) ?>,
      datasets: [
        {
          label: 'Entrenadores',
          data: <?= json_encode(array_map(fn($r) => (int) $r['entrenadores'], $monthlyRegs)) ?>,
          backgroundColor: '#e63946'
        },
        {
          label: 'Clientes',
          data: <?= json_encode(array_map(fn($r) => (int) $r['clientes'], $monthlyRegs)) ?>,
          backgroundColor: '#457b9d'
        }
      ]
    },
    options: chartOptions
  });
})();
</script>
