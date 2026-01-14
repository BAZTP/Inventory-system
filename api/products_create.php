<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$sku = trim($_POST['sku'] ?? '');
$name = trim($_POST['name'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0) ?: null;
$unit = trim($_POST['unit'] ?? 'unit');
$cost_cents = (int)round(floatval($_POST['cost_usd'] ?? 0)*100);
$price_cents = (int)round(floatval($_POST['price_usd'] ?? 0)*100);
$min_stock = intval($_POST['min_stock'] ?? 0);
$status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

if($sku==='' || $name==='') json_out(["ok"=>false,"error"=>"SKU y Nombre requeridos"], 400);

$stmt = $mysqli->prepare("
  INSERT INTO products(sku,name,category_id,unit,cost_cents,price_cents,min_stock,status)
  VALUES(?,?,?,?,?,?,?,?)
");
$stmt->bind_param("ssisssis", $sku, $name, $category_id, $unit, $cost_cents, $price_cents, $min_stock, $status);
if(!$stmt->execute()) json_out(["ok"=>false,"error"=>$stmt->error], 500);

json_out(["ok"=>true, "id"=>$mysqli->insert_id]);
