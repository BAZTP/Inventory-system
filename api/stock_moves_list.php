<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$product_id = intval($_GET['product_id'] ?? 0);
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$sql = "
  SELECT m.*, p.sku, p.name
  FROM stock_moves m
  JOIN products p ON p.id=m.product_id
  WHERE 1=1
";
$params=[]; $types="";

if($product_id>0){
  $sql .= " AND m.product_id=? ";
  $params[]=$product_id; $types.="i";
}
if($from!==''){
  $sql .= " AND DATE(m.created_at) >= ? ";
  $params[]=$from; $types.="s";
}
if($to!==''){
  $sql .= " AND DATE(m.created_at) <= ? ";
  $params[]=$to; $types.="s";
}
$sql .= " ORDER BY m.created_at DESC LIMIT 200";

$stmt = $mysqli->prepare($sql);
if($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$rows=[];
while($row=$res->fetch_assoc()) $rows[]=$row;
json_out(["ok"=>true, "moves"=>$rows]);
