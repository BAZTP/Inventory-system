<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$where = " WHERE 1=1 ";
$params = [];
$types = "";

if($from !== ''){
  $where .= " AND DATE(m.created_at) >= ? ";
  $params[] = $from; $types .= "s";
}
if($to !== ''){
  $where .= " AND DATE(m.created_at) <= ? ";
  $params[] = $to; $types .= "s";
}

$sql = "
  SELECT m.product_id, p.sku, p.name, SUM(m.qty) AS total_qty, COUNT(*) AS total_moves
  FROM stock_moves m
  JOIN products p ON p.id=m.product_id
  $where
  GROUP BY m.product_id, p.sku, p.name
  ORDER BY total_moves DESC, total_qty DESC
  LIMIT 15
";
$stmt = $mysqli->prepare($sql);
if($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while($row = $res->fetch_assoc()) $rows[] = $row;

json_out(["ok"=>true, "rows"=>$rows]);
