<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$sql = "
  SELECT p.id, p.sku, p.name, p.stock, p.min_stock, p.status, c.name AS category_name
  FROM products p
  LEFT JOIN categories c ON c.id=p.category_id
  WHERE p.status='active' AND p.stock <= p.min_stock
  ORDER BY (p.min_stock - p.stock) DESC, p.name ASC
  LIMIT 200
";
$r = $mysqli->query($sql);
$rows = [];
while($row = $r->fetch_assoc()) $rows[] = $row;

json_out(["ok"=>true, "rows"=>$rows]);
