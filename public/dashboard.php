<?php
require_once __DIR__ . "/../config/db.php";

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function scalarInt($mysqli, $sql){
  $r = $mysqli->query($sql);
  if(!$r) return 0;
  $row = $r->fetch_row();
  return $row ? (int)$row[0] : 0;
}

function moneyCents($c){ return "$" . number_format(((int)$c)/100, 2); }

$totalProducts = scalarInt($mysqli, "SELECT COUNT(*) FROM products");
$activeProducts = scalarInt($mysqli, "SELECT COUNT(*) FROM products WHERE status='active'");
$lowStock = scalarInt($mysqli, "SELECT COUNT(*) FROM products WHERE status='active' AND stock <= min_stock");

$stockValueCost = scalarInt($mysqli, "SELECT COALESCE(SUM(stock * cost_cents),0) FROM products WHERE status='active'");
$stockValuePrice = scalarInt($mysqli, "SELECT COALESCE(SUM(stock * price_cents),0) FROM products WHERE status='active'");

// Movimientos hoy
$movesToday = scalarInt($mysqli, "SELECT COUNT(*) FROM stock_moves WHERE DATE(created_at)=CURDATE()");

// últimos movimientos
$lastMoves = [];
$sql = "
  SELECT m.created_at, m.move_type, m.qty, m.reason, m.created_by,
         p.sku, p.name
  FROM stock_moves m
  JOIN products p ON p.id=m.product_id
  ORDER BY m.created_at DESC
  LIMIT 8
";
if($r = $mysqli->query($sql)){
  while($row = $r->fetch_assoc()) $lastMoves[] = $row;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Dashboard - Inventario</title>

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
      <h1 class="h3 mb-1">Dashboard</h1>
      <div class="text-secondary small">Sistema de Inventario</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-light" href="products.php">Productos</a>
      <a class="btn btn-outline-light" href="categories.php">Categorías</a>
      <a class="btn btn-outline-light" href="stock.php">Stock</a>
      <a class="btn btn-outline-light" href="reports.php">Reportes</a>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <div class="text-secondary small">Productos</div>
          <div class="display-6 fw-semibold"><?= (int)$totalProducts ?></div>
          <div class="muted small">Activos: <b><?= (int)$activeProducts ?></b></div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <div class="text-secondary small">Bajo stock</div>
          <div class="display-6 fw-semibold"><?= (int)$lowStock ?></div>
          <div class="muted small">Stock ≤ mínimo</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <div class="text-secondary small">Valor stock (costo)</div>
          <div class="display-6 fw-semibold"><?= moneyCents($stockValueCost) ?></div>
          <div class="muted small">Σ(stock × costo)</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <div class="text-secondary small">Movimientos hoy</div>
          <div class="display-6 fw-semibold"><?= (int)$movesToday ?></div>
          <div class="muted small">Entradas / salidas / ajustes</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-lg-7">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">Últimos movimientos</h2>
            <a class="btn btn-sm btn-outline-light" href="stock.php">Ver stock</a>
          </div>

          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>Fecha</th>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th>Tipo</th>
                  <th>Qty</th>
                  <th>Motivo</th>
                  <th>Por</th>
                </tr>
              </thead>
              <tbody>
                <?php if(count($lastMoves)===0): ?>
                  <tr><td colspan="7" class="text-secondary">Sin movimientos.</td></tr>
                <?php else: foreach($lastMoves as $m): ?>
                  <?php
                    $badge = $m['move_type']==='in' ? 'success' : ($m['move_type']==='out' ? 'danger' : 'warning');
                  ?>
                  <tr>
                    <td><?= esc($m['created_at']) ?></td>
                    <td><?= esc($m['sku']) ?></td>
                    <td><b><?= esc($m['name']) ?></b></td>
                    <td><span class="badge text-bg-<?= $badge ?>"><?= esc($m['move_type']) ?></span></td>
                    <td><?= esc($m['qty']) ?></td>
                    <td class="text-secondary"><?= esc($m['reason'] ?? '') ?></td>
                    <td class="text-secondary"><?= esc($m['created_by'] ?? '') ?></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>

    <div class="col-12 col-lg-5">
      <div class="card rounded-4 shadow-sm h-100">
        <div class="card-body">
          <h2 class="h5 mb-2">Valor stock (venta)</h2>
          <div class="display-6 fw-semibold"><?= moneyCents($stockValuePrice) ?></div>
          <div class="muted small mb-3">Σ(stock × precio)</div>

          <div class="alert alert-secondary mb-0">
            Consejo: usa <b>Reportes</b> para ver “Bajo stock” y “Top movimientos”.
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
