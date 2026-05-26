<div class="dash">
  <aside class="dash-side">
    <div class="brand"><a class="gf-logo" href="/">GYM<span>FIT</span></a></div>
    <div class="user-mini">
      <img src="https://i.pravatar.cc/100?img=12" alt="">
      <div><small class="text-secondary d-block">Entrenador</small><strong><?= esc($_SESSION['user']['nombre'] ?? '') ?></strong></div>
    </div>
    <ul class="menu">
      <li><a href="/entrenador"><i class="bi bi-people-fill"></i> Clientes</a></li>
      <li><a class="active" href="/rutinas/historial"><i class="bi bi-list-check"></i> Rutinas</a></li>
      <li><a href="/reportes"><i class="bi bi-graph-up"></i> Reportes</a></li>
      <li><a href="#"><i class="bi bi-gear"></i> Configuración</a></li>
    </ul>
    <div class="logout"><a href="#" onclick="logout();return false;"><i class="bi bi-box-arrow-left"></i> Cerrar sesión</a></div>
  </aside>

  <main class="dash-main">
    <h3 class="fw-bold mb-1">Historial de rutinas</h3>
    <p class="text-secondary mb-4">Todas las rutinas que has asignado a tus clientes</p>

    <div class="gf-card">
      <?php if (count($routines) > 0): ?>
        <div class="table-responsive">
          <table class="table table-dark table-striped table-hover mb-0">
            <thead>
              <tr>
                <th>Cliente</th>
                <th>Email</th>
                <th>Asignada</th>
                <th>Contenido</th>
                <th>Observaciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($routines as $r): ?>
              <tr>
                <td><strong><?= esc($r['cliente_nombre']) ?></strong></td>
                <td><small class="text-secondary"><?= esc($r['cliente_email']) ?></small></td>
                <td><small><?= date('d/m/Y H:i', strtotime($r['asignada_en'])) ?></small></td>
                <td><small class="text-secondary" style="max-width:250px;display:inline-block;white-space:pre-wrap;overflow:hidden;text-overflow:ellipsis;"><?= esc(mb_substr($r['contenido'], 0, 100)) ?><?= mb_strlen($r['contenido']) > 100 ? '...' : '' ?></small></td>
                <td><small class="text-secondary"><?= esc(mb_substr($r['observaciones'] ?? '', 0, 80)) ?></small></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-center text-muted py-4">Aún no has asignado ninguna rutina</div>
      <?php endif; ?>
    </div>
  </main>
</div>
