<div class="dash">
  <aside class="dash-side">
    <div class="brand"><a class="gf-logo" href="/">GYM<span>FIT</span></a></div>
    <div class="user-mini">
      <img src="https://i.pravatar.cc/100?img=15" alt="">
      <div><small class="text-secondary d-block">Cliente</small><strong id="meName"><?= esc($user['nombre']) ?></strong></div>
    </div>
    <ul class="menu">
      <li><a class="active" href="/cliente"><i class="bi bi-clipboard-check"></i> Mi rutina</a></li>
      <li><a href="#"><i class="bi bi-graph-up-arrow"></i> Progreso</a></li>
      <li><a href="#"><i class="bi bi-person"></i> Perfil</a></li>
    </ul>
    <div class="logout"><a href="#" onclick="logout();return false;"><i class="bi bi-box-arrow-left"></i> Cerrar sesión</a></div>
  </aside>

  <main class="dash-main">
    <h3 class="fw-bold">Mi rutina</h3>
    <p class="text-secondary">Aquí puedes ver tu rutina asignada por tu entrenador</p>

    <div class="gf-card mb-3">
      <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check gf-red"></i> Rutina asignada</h5>
      <div id="rutinaBox" class="routine-block text-secondary">Cargando...</div>
    </div>

    <div class="gf-card">
      <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-quote gf-red"></i> Observaciones de tu entrenador</h6>
      <div id="obsBox" class="observation-block text-light">—</div>
      <small class="text-secondary d-block mt-3" id="meta"></small>
    </div>
  </main>
</div>

<script>
(async () => {
  const u = await requireRole('cliente');
  if (!u) return;
  document.getElementById('meName').textContent = u.nombre;

  try {
    const r = await api('api/rutinas');
    if (r.rutina) {
      document.getElementById('rutinaBox').textContent = r.rutina.contenido;
      document.getElementById('obsBox').textContent = r.rutina.observaciones || 'Sin observaciones';
      const fecha = new Date(r.rutina.asignada_en).toLocaleDateString();
      document.getElementById('meta').textContent = `Asignada el ${fecha} por ${r.rutina.entrenador_nombre}`;
    } else {
      document.getElementById('rutinaBox').textContent = 'Aún no tienes una rutina asignada. Contacta a tu entrenador.';
    }
  } catch(e){ toast(e.message, 'error'); }
})();
</script>
