<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Reportes - Inventario</title>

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
      <h1 class="h3 mb-1">Reportes</h1>
      <div class="text-secondary small">Bajo stock + Top movimientos</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-light" href="dashboard.php">Dashboard</a>
      <a class="btn btn-outline-light" href="products.php">Productos</a>
      <a class="btn btn-outline-light" href="stock.php">Stock</a>
    </div>
  </div>

  <div class="row g-3">
    <!-- Bajo stock -->
    <div class="col-12 col-lg-6">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">📉 Bajo stock</h2>
            <button class="btn btn-sm btn-outline-light" type="button" id="btnLow">Actualizar</button>
          </div>

          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Cat</th>
                  <th>Stock</th>
                  <th>Mín</th>
                </tr>
              </thead>
              <tbody id="lowBody"></tbody>
            </table>
          </div>

          <div class="text-secondary small mt-2" id="lowMsg"></div>
        </div>
      </div>
    </div>

    <!-- Top movimientos -->
    <div class="col-12 col-lg-6">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">🔥 Top movimientos</h2>
            <div class="d-flex gap-2 flex-wrap">
              <input id="from" type="date" class="form-control">
              <input id="to" type="date" class="form-control">
              <button class="btn btn-sm btn-outline-light" type="button" id="btnTop">Actualizar</button>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Movs</th>
                  <th>Total qty</th>
                </tr>
              </thead>
              <tbody id="topBody"></tbody>
            </table>
          </div>

          <div class="text-secondary small mt-2" id="topMsg"></div>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="assets/app.js"></script>
<script>
  async function loadLowStock(){
    const tb = document.querySelector("#lowBody");
    tb.innerHTML = "";
    const data = await apiGet("../api/reports_low_stock.php");
    if(!data.ok){
      tb.innerHTML = `<tr><td colspan="5">${escHtml(data.error||"Error")}</td></tr>`;
      return;
    }
    const rows = data.rows || [];
    rows.forEach(r=>{
      tb.insertAdjacentHTML("beforeend", `
        <tr>
          <td>${escHtml(r.sku)}</td>
          <td><b>${escHtml(r.name)}</b></td>
          <td class="text-secondary">${escHtml(r.category_name||"")}</td>
          <td><span class="badge text-bg-warning">${escHtml(r.stock)}</span></td>
          <td class="text-secondary">${escHtml(r.min_stock)}</td>
        </tr>
      `);
    });
    if(rows.length===0) tb.innerHTML = `<tr><td colspan="5" class="text-secondary">No hay productos bajo stock.</td></tr>`;
    document.querySelector("#lowMsg").textContent = "Total: " + rows.length;
  }

  async function loadTopMoves(){
    const tb = document.querySelector("#topBody");
    tb.innerHTML = "";
    const from = document.querySelector("#from").value.trim();
    const to = document.querySelector("#to").value.trim();

    const data = await apiGet(`../api/reports_top_moves.php?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`);
    if(!data.ok){
      tb.innerHTML = `<tr><td colspan="5">${escHtml(data.error||"Error")}</td></tr>`;
      return;
    }
    const rows = data.rows || [];
    rows.forEach((r,i)=>{
      tb.insertAdjacentHTML("beforeend", `
        <tr>
          <td class="text-secondary">${i+1}</td>
          <td>${escHtml(r.sku)}</td>
          <td><b>${escHtml(r.name)}</b></td>
          <td><span class="badge text-bg-info">${escHtml(r.total_moves)}</span></td>
          <td class="text-secondary">${escHtml(r.total_qty)}</td>
        </tr>
      `);
    });
    if(rows.length===0) tb.innerHTML = `<tr><td colspan="5" class="text-secondary">Sin datos.</td></tr>`;
    document.querySelector("#topMsg").textContent = "Top: " + rows.length;
  }

  document.querySelector("#btnLow").addEventListener("click", loadLowStock);
  document.querySelector("#btnTop").addEventListener("click", loadTopMoves);
  document.querySelector("#from").addEventListener("change", loadTopMoves);
  document.querySelector("#to").addEventListener("change", loadTopMoves);

  window.addEventListener("load", ()=>{
    loadLowStock();
    loadTopMoves();
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
