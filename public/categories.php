<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Categorías - Inventario</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background:#0b1220; }
    .card{ background: rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.08); }
    .table thead th{ white-space:nowrap; }
    .table td{ vertical-align:middle; }
    .muted{ color:#9ca3af; }
  </style>
</head>
<body class="text-light">
<div class="container py-4">

  <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h3 mb-1">Categorías</h1>
      <div class="text-secondary small">Sistema de Inventario</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-light" href="products.php">Productos</a>
      <a class="btn btn-outline-light" href="dashboard.php">Dashboard</a>
    </div>
  </div>

  <div class="row g-3">
    <!-- Listado -->
    <div class="col-12 col-lg-7">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">Listado</h2>
            <button class="btn btn-sm btn-outline-light" id="btnReload" type="button">Actualizar</button>
          </div>

          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" id="tbl">
              <thead>
                <tr>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>Creado</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="text-secondary small mt-2" id="msg"></div>
        </div>
      </div>
    </div>

    <!-- Crear -->
    <div class="col-12 col-lg-5">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-2">Crear categoría</h2>

          <form id="catForm" class="row g-3">
            <div class="col-12">
              <label class="form-label">Nombre *</label>
              <input name="name" class="form-control" required maxlength="120" placeholder="Ej: Electrónica">
            </div>

            <div class="col-12">
              <label class="form-label">Descripción</label>
              <input name="description" class="form-control" maxlength="200" placeholder="Opcional">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-outline-light" id="btnReset">Limpiar</button>
              <button class="btn btn-success">Crear</button>
            </div>

            <div class="text-secondary small" id="msgCreate"></div>
          </form>

          <div class="muted small mt-3">
            Tip: las categorías se usan para filtrar y ordenar productos.
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="assets/app.js"></script>
<script>
  async function loadCats(){
    const data = await apiGet("../api/categories_list.php");
    const tb = document.querySelector("#tbl tbody");
    tb.innerHTML = "";

    if(!data.ok){
      tb.innerHTML = `<tr><td colspan="3">${escHtml(data.error||"Error")}</td></tr>`;
      document.querySelector("#msg").textContent = "Error cargando.";
      return;
    }

    const rows = data.categories || [];
    rows.forEach(c=>{
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td><b>${escHtml(c.name)}</b></td>
        <td class="text-secondary">${escHtml(c.description||"")}</td>
        <td class="text-secondary">${escHtml(c.created_at||"")}</td>
      `;
      tb.appendChild(tr);
    });

    if(rows.length===0){
      tb.innerHTML = `<tr><td colspan="3" class="text-secondary">Sin categorías.</td></tr>`;
    }
    document.querySelector("#msg").textContent = "OK ✅";
  }

  document.querySelector("#btnReload").addEventListener("click", loadCats);

  document.querySelector("#btnReset").addEventListener("click", ()=>{
    document.querySelector("#catForm").reset();
    document.querySelector("#msgCreate").textContent = "";
  });

  document.querySelector("#catForm").addEventListener("submit", async (e)=>{
    e.preventDefault();
    const fd = new FormData(e.target);

    const data = await apiPost("../api/categories_create.php", fd);
    document.querySelector("#msgCreate").textContent = data.ok ? "Categoría creada ✅" : (data.error||"Error");

    if(data.ok){
      e.target.reset();
      loadCats();
    }
  });

  window.addEventListener("load", loadCats);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
