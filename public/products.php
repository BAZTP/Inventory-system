<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Productos - Inventario</title>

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
      <h1 class="h3 mb-1">Productos</h1>
      <div class="text-secondary small">Sistema de Inventario</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-light" href="categories.php">Categorías</a>
      <a class="btn btn-outline-light" href="dashboard.php">Dashboard</a>
    </div>
  </div>

  <div class="row g-3">
    <!-- LISTA -->
    <div class="col-12 col-lg-8">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Listado</h2>

          <!-- filtros -->
          <div class="row g-2 align-items-center mb-3">
            <div class="col-12 col-lg-4">
              <input id="q" class="form-control form-control-lg" placeholder="Buscar por nombre o SKU">
            </div>
            <div class="col-6 col-lg-3">
              <select id="f_cat" class="form-select form-select-lg"></select>
            </div>
            <div class="col-6 col-lg-2">
              <select id="f_status" class="form-select form-select-lg">
                <option value="">Todos</option>
                <option value="active">Activos</option>
                <option value="inactive">Inactivos</option>
              </select>
            </div>
            <div class="col-6 col-lg-2">
              <select id="pageSize" class="form-select form-select-lg">
                <option value="10" selected>10</option>
                <option value="20">20</option>
                <option value="50">50</option>
              </select>
            </div>
            <div class="col-6 col-lg-1 d-grid">
              <button id="btnFilter" class="btn btn-primary btn-lg" type="button">OK</button>
            </div>
          </div>

          <!-- tabla -->
          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" id="tbl">
              <thead>
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Categoría</th>
                  <th>Stock</th>
                  <th>Mín</th>
                  <th>Precio</th>
                  <th>Estado</th>
                  <th class="text-end" style="width:190px;">Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <!-- paginación -->
          <div class="d-flex align-items-center justify-content-end gap-2 mt-3">
            <button id="prev" class="btn btn-outline-light" type="button">←</button>
            <div class="text-secondary small" id="pageInfo"></div>
            <button id="next" class="btn btn-outline-light" type="button">→</button>
          </div>
        </div>
      </div>
    </div>

    <!-- FORM -->
    <div class="col-12 col-lg-4">
      <div class="card rounded-4 shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h2 class="h5 mb-0" id="formTitle">Crear producto</h2>
            <span class="badge text-bg-secondary">CRUD</span>
          </div>

          <form id="prodForm" class="row g-3">
            <input type="hidden" name="id" id="id">

            <div class="col-12">
              <label class="form-label">SKU *</label>
              <input name="sku" id="sku" class="form-control" required maxlength="60" placeholder="SKU-0001">
            </div>

            <div class="col-12">
              <label class="form-label">Nombre *</label>
              <input name="name" id="name" class="form-control" required maxlength="150">
            </div>

            <div class="col-12">
              <label class="form-label">Categoría</label>
              <select name="category_id" id="category_id" class="form-select"></select>
            </div>

            <div class="col-6">
              <label class="form-label">Unidad</label>
              <input name="unit" id="unit" class="form-control" maxlength="30" placeholder="unit / box / kg">
            </div>

            <div class="col-6">
              <label class="form-label">Mín stock</label>
              <input name="min_stock" id="min_stock" type="number" min="0" class="form-control" value="0">
            </div>

            <div class="col-6">
              <label class="form-label">Costo (USD)</label>
              <input name="cost_usd" id="cost_usd" type="number" step="0.01" min="0" class="form-control" value="0.00">
            </div>

            <div class="col-6">
              <label class="form-label">Precio (USD)</label>
              <input name="price_usd" id="price_usd" type="number" step="0.01" min="0" class="form-control" value="0.00">
            </div>

            <div class="col-12">
              <label class="form-label">Estado</label>
              <select name="status" id="status" class="form-select">
                <option value="active">Activo</option>
                <option value="inactive">Inactivo</option>
              </select>
              <div class="form-text text-secondary">Stock se controla en el módulo Stock.</div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
              <button type="button" id="btnReset" class="btn btn-outline-light">Limpiar</button>
              <button class="btn btn-success" id="btnSave">Guardar</button>
            </div>

            <div class="text-secondary small" id="msg"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="assets/app.js"></script>
<script>
  let PAGE = 1;

  function fillCats(selectEl, cats, includeAll){
    selectEl.innerHTML = "";
    if(includeAll){
      const o = document.createElement("option");
      o.value = "0";
      o.textContent = "Todas";
      selectEl.appendChild(o);
    }else{
      const o = document.createElement("option");
      o.value = "0";
      o.textContent = "Sin categoría";
      selectEl.appendChild(o);
    }
    cats.forEach(c=>{
      const opt = document.createElement("option");
      opt.value = c.id;
      opt.textContent = c.name;
      selectEl.appendChild(opt);
    });
  }

  async function loadCategories(){
    const data = await apiGet("../api/categories_list.php");
    const cats = data.ok ? (data.categories||[]) : [];
    fillCats(document.querySelector("#f_cat"), cats, true);
    fillCats(document.querySelector("#category_id"), cats, false);
  }

  function resetForm(){
    document.querySelector("#prodForm").reset();
    document.querySelector("#id").value = "";
    document.querySelector("#formTitle").textContent = "Crear producto";
    document.querySelector("#msg").textContent = "";
  }

  function currentFilters(){
    return {
      q: document.querySelector("#q").value.trim(),
      category_id: document.querySelector("#f_cat").value,
      status: document.querySelector("#f_status").value,
      page_size: document.querySelector("#pageSize").value
    };
  }

  async function loadProducts(){
    const f = currentFilters();
    const url =
      `../api/products_list.php?q=${encodeURIComponent(f.q)}`+
      `&category_id=${encodeURIComponent(f.category_id)}`+
      `&status=${encodeURIComponent(f.status)}`+
      `&page=${PAGE}`+
      `&page_size=${encodeURIComponent(f.page_size)}`;

    const data = await apiGet(url);
    const tb = document.querySelector("#tbl tbody");
    tb.innerHTML = "";

    if(!data.ok){
      tb.innerHTML = `<tr><td colspan="8">${escHtml(data.error||"Error")}</td></tr>`;
      document.querySelector("#pageInfo").textContent = "";
      return;
    }

    const rows = data.products || [];
    rows.forEach(p=>{
      const low = Number(p.stock) <= Number(p.min_stock) ? ` <span class="badge text-bg-warning">Bajo</span>` : ``;
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${escHtml(p.sku)}</td>
        <td><b>${escHtml(p.name)}</b></td>
        <td class="text-secondary">${escHtml(p.category_name || "")}</td>
        <td>${escHtml(p.stock)}${low}</td>
        <td>${escHtml(p.min_stock)}</td>
        <td>${moneyCents(p.price_cents)} USD</td>
        <td>${p.status==='active' ? `<span class="badge text-bg-success">active</span>` : `<span class="badge text-bg-secondary">inactive</span>`}</td>
        <td class="text-end">
          <button class="btn btn-sm btn-outline-info me-2" type="button" onclick="editProduct(${p.id})">Editar</button>
          <button class="btn btn-sm btn-outline-danger" type="button" onclick="deleteProduct(${p.id}, '${escHtml(p.name).replace(/'/g,"&#039;")}')">Eliminar</button>
        </td>
      `;
      tb.appendChild(tr);
    });

    if(rows.length===0){
      tb.innerHTML = `<tr><td colspan="8" class="text-secondary">Sin resultados.</td></tr>`;
    }

    const pag = data.pagination || {page:1,pages:1,total:0};
    document.querySelector("#pageInfo").textContent = `Página ${pag.page} / ${pag.pages} (total: ${pag.total})`;
    document.querySelector("#prev").disabled = PAGE<=1;
    document.querySelector("#next").disabled = PAGE>=pag.pages;
  }

  async function editProduct(id){
    const data = await apiGet(`../api/products_get.php?id=${id}`);
    if(!data.ok) return alert(data.error||"Error");

    const p = data.product;

    document.querySelector("#formTitle").textContent = "Editar producto";
    document.querySelector("#id").value = p.id;
    document.querySelector("#sku").value = p.sku || "";
    document.querySelector("#name").value = p.name || "";
    document.querySelector("#category_id").value = p.category_id ? String(p.category_id) : "0";
    document.querySelector("#unit").value = p.unit || "unit";
    document.querySelector("#min_stock").value = p.min_stock ?? 0;
    document.querySelector("#cost_usd").value = (Number(p.cost_cents||0)/100).toFixed(2);
    document.querySelector("#price_usd").value = (Number(p.price_cents||0)/100).toFixed(2);
    document.querySelector("#status").value = p.status || "active";

    window.scrollTo({top: 0, behavior:"smooth"});
  }

  async function deleteProduct(id, name){
    if(!confirm(`¿Eliminar producto "${name}"?`)) return;
    const fd = new FormData();
    fd.append("id", id);

    const data = await apiPost("../api/products_delete.php", fd);
    if(!data.ok) return alert(data.error || "Error");

    PAGE = 1;
    loadProducts();
  }

  document.querySelector("#btnFilter").addEventListener("click", ()=>{ PAGE=1; loadProducts(); });
  document.querySelector("#q").addEventListener("keydown",(e)=>{ if(e.key==="Enter"){ PAGE=1; loadProducts(); }});
  document.querySelector("#f_cat").addEventListener("change", ()=>{ PAGE=1; loadProducts(); });
  document.querySelector("#f_status").addEventListener("change", ()=>{ PAGE=1; loadProducts(); });
  document.querySelector("#pageSize").addEventListener("change", ()=>{ PAGE=1; loadProducts(); });

  document.querySelector("#prev").addEventListener("click", ()=>{ if(PAGE>1){ PAGE--; loadProducts(); }});
  document.querySelector("#next").addEventListener("click", ()=>{ PAGE++; loadProducts(); });

  document.querySelector("#btnReset").addEventListener("click", resetForm);

  document.querySelector("#prodForm").addEventListener("submit", async (e)=>{
    e.preventDefault();
    const fd = new FormData(e.target);

    if(fd.get("category_id")==="0") fd.set("category_id","");

    const isEdit = (document.querySelector("#id").value || "") !== "";
    const url = isEdit ? "../api/products_update.php" : "../api/products_create.php";

    const data = await apiPost(url, fd);
    document.querySelector("#msg").textContent = data.ok ? (isEdit ? "Actualizado ✅" : "Creado ✅") : (data.error||"Error");

    if(data.ok){
      resetForm();
      PAGE=1;
      loadProducts();
    }
  });

  window.addEventListener("load", async ()=>{
    await loadCategories();
    await loadProducts();
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
