<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Stock - Inventario</title>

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
      <h1 class="h3 mb-1">Stock</h1>
      <div class="text-secondary small">Entradas / Salidas / Ajustes + Kardex</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-light" href="dashboard.php">Dashboard</a>
      <a class="btn btn-outline-light" href="products.php">Productos</a>
      <a class="btn btn-outline-light" href="categories.php">Categorías</a>
      <a class="btn btn-outline-light" href="reports.php">Reportes</a>
    </div>
  </div>

  <div class="row g-3">
    <!-- MOVIMIENTO -->
    <div class="col-12 col-lg-5">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-2">Registrar movimiento</h2>
          <div class="text-secondary small mb-3">Busca un producto, elige tipo y cantidad.</div>

          <div class="input-group mb-2">
            <input id="qFind" class="form-control" placeholder="Buscar producto (SKU o nombre)">
            <button class="btn btn-primary" type="button" id="btnFind">Buscar</button>
          </div>

          <div id="pickBox" class="small text-secondary"></div>

          <div id="moveBox" style="display:none;" class="mt-3">
            <div class="alert alert-secondary">
              <div><b id="pName">Producto:</b></div>
              <div class="small text-secondary" id="pHint">—</div>
            </div>

            <form id="moveForm" class="row g-2">
              <input type="hidden" name="product_id" id="product_id">

              <div class="col-12 col-md-5">
                <label class="form-label">Tipo</label>
                <select name="move_type" id="move_type" class="form-select">
                  <option value="in">Entrada</option>
                  <option value="out">Salida</option>
                  <option value="adjust">Ajuste (set)</option>
                </select>
              </div>

              <div class="col-12 col-md-7">
                <label class="form-label">Cantidad</label>
                <input name="qty" id="qty" type="number" min="1" class="form-control" value="1">
                <div class="form-text text-secondary">
                  En “Ajuste (set)”, qty = <b>nuevo stock</b>.
                </div>
              </div>

              <div class="col-12">
                <label class="form-label">Motivo</label>
                <input name="reason" id="reason" class="form-control" maxlength="120" placeholder="Compra / Venta / Conteo físico...">
              </div>

              <div class="col-12">
                <label class="form-label">Nota</label>
                <input name="note" id="note" class="form-control" maxlength="200" placeholder="Opcional">
              </div>

              <div class="col-12">
                <label class="form-label">Registrado por</label>
                <input name="created_by" id="created_by" class="form-control" maxlength="120" placeholder="Tu nombre (opcional)">
              </div>

              <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <button type="button" class="btn btn-outline-light" id="btnClear">Limpiar</button>
                <button class="btn btn-success">Registrar</button>
              </div>

              <div class="text-secondary small mt-2" id="msgMove"></div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- KARDEX -->
    <div class="col-12 col-lg-7">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">Kardex (movimientos)</h2>
            <div class="d-flex gap-2 flex-wrap">
              <input id="from" type="date" class="form-control">
              <input id="to" type="date" class="form-control">
              <button class="btn btn-outline-light" type="button" id="btnReload">Actualizar</button>
            </div>
          </div>

          <div class="text-secondary small mb-2" id="kHint">Selecciona un producto para ver su kardex.</div>

          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>Fecha</th>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Tipo</th>
                  <th>Cantidad</th>
                  <th>Motivo</th>
                  <th>Nota</th>
                  <th>Por</th>
                </tr>
              </thead>
              <tbody id="kBody"></tbody>
            </table>
          </div>

          <div class="text-secondary small mt-2" id="kMsg"></div>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="assets/app.js"></script>
<script>
  let selectedProductId = 0;

  function pickProduct(p){
    selectedProductId = Number(p.id);
    document.querySelector("#moveBox").style.display = "block";
    document.querySelector("#product_id").value = selectedProductId;

    document.querySelector("#pName").textContent = "Producto: " + (p.name || "");
    document.querySelector("#pHint").textContent = `SKU: ${p.sku || "-"} | Stock: ${p.stock ?? 0} | Min: ${p.min_stock ?? 0}`;

    document.querySelector("#kHint").textContent = `Kardex para: ${p.name}`;
    loadKardex();
  }

  async function findProducts(){
    const q = document.querySelector("#qFind").value.trim();
    if(q.length < 2){
      document.querySelector("#pickBox").textContent = "Escribe al menos 2 caracteres.";
      return;
    }
    const data = await apiGet(`../api/products_list.php?q=${encodeURIComponent(q)}&page=1&page_size=10`);
    if(!data.ok){ document.querySelector("#pickBox").textContent = data.error || "Error"; return; }

    const list = data.products || [];
    if(list.length===0){ document.querySelector("#pickBox").textContent = "No hay resultados."; return; }

    document.querySelector("#pickBox").innerHTML = list.map(p=>{
      const safeName = escHtml(p.name).replace(/'/g,"&#039;");
      return `
        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
          <div>
            <div><b>${escHtml(p.name)}</b></div>
            <div class="text-secondary small">${escHtml(p.sku)} | Stock: ${escHtml(p.stock)} | Min: ${escHtml(p.min_stock)}</div>
          </div>
          <button class="btn btn-sm btn-outline-info" type="button"
            onclick='pickProduct(${JSON.stringify(p).replaceAll("'", "\\'")})'>
            Seleccionar
          </button>
        </div>
      `;
    }).join("");
  }

  async function loadKardex(){
    const tb = document.querySelector("#kBody");
    tb.innerHTML = "";
    if(!selectedProductId){
      tb.innerHTML = `<tr><td colspan="8" class="text-secondary">Selecciona un producto.</td></tr>`;
      return;
    }

    const from = document.querySelector("#from").value.trim();
    const to = document.querySelector("#to").value.trim();

    const data = await apiGet(`../api/stock_moves_list.php?product_id=${selectedProductId}&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`);
    if(!data.ok){
      tb.innerHTML = `<tr><td colspan="8">${escHtml(data.error||"Error")}</td></tr>`;
      return;
    }

    const rows = data.moves || [];
    rows.forEach(m=>{
      const badge =
        m.move_type==='in' ? 'success' :
        m.move_type==='out' ? 'danger' : 'warning';

      const name = m.name || '';
      const sku = m.sku || '';
      tb.insertAdjacentHTML("beforeend", `
        <tr>
          <td>${escHtml(m.created_at||"")}</td>
          <td>${escHtml(sku)}</td>
          <td><b>${escHtml(name)}</b></td>
          <td><span class="badge text-bg-${badge}">${escHtml(m.move_type)}</span></td>
          <td>${escHtml(m.qty)}</td>
          <td class="text-secondary">${escHtml(m.reason||"")}</td>
          <td class="text-secondary">${escHtml(m.note||"")}</td>
          <td class="text-secondary">${escHtml(m.created_by||"")}</td>
        </tr>
      `);
    });

    if(rows.length===0){
      tb.innerHTML = `<tr><td colspan="8" class="text-secondary">Sin movimientos.</td></tr>`;
    }

    document.querySelector("#kMsg").textContent = "Mostrando: " + rows.length;
  }

  document.querySelector("#btnFind").addEventListener("click", findProducts);
  document.querySelector("#qFind").addEventListener("keydown",(e)=>{ if(e.key==="Enter") findProducts(); });
  document.querySelector("#btnReload").addEventListener("click", loadKardex);
  document.querySelector("#from").addEventListener("change", loadKardex);
  document.querySelector("#to").addEventListener("change", loadKardex);

  document.querySelector("#btnClear").addEventListener("click", ()=>{
    document.querySelector("#moveForm").reset();
    document.querySelector("#msgMove").textContent = "";
  });

  document.querySelector("#moveForm").addEventListener("submit", async (e)=>{
    e.preventDefault();
    const fd = new FormData(e.target);

    const data = await apiPost("../api/stock_move.php", fd);
    document.querySelector("#msgMove").textContent = data.ok
      ? `✅ Stock antes: ${data.stock_before} → ahora: ${data.stock_after}`
      : (data.error || "Error");

    if(data.ok){
      await loadKardex();
      // refresca hint stock del producto
      const pData = await apiGet(`../api/products_get.php?id=${selectedProductId}`);
      if(pData.ok){
        const p = pData.product;
        document.querySelector("#pHint").textContent = `SKU: ${p.sku || "-"} | Stock: ${p.stock ?? 0} | Min: ${p.min_stock ?? 0}`;
      }
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
