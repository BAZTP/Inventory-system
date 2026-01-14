<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$id = intval($_POST['id'] ?? 0);
$sku = trim($_POST['sku'] ?? '');
$name = trim($_POST['name'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0) ?: null;
$unit = trim($_POST['unit'] ?? 'unit');
$cost_cents = (int)round(floatval($_POST['cost_usd'] ?? 0)*100);
$price_cents = (int)round(floatval($_POST['price_usd'] ?? 0)*100);
$min_stock = intval($_POST['min_stock'] ?? 0);
$status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

if($id<=0) json_out(["ok"=>false,"error"=>"ID inválido"], 400);

$stmt = $mysqli->prepare("
  UPDATE products
  SET sku=?, name=?, category_id=?, unit=?, cost_cents=?, price_cents=?, min_stock=?, status=?, updated_at=NOW()
  WHERE id=?
");
$stmt->bind_param("ssisssisi", $sku, $name, $category_id, $unit, $cost_cents, $price_cents, $min_stock, $status, $id);
if(!$stmt->execute()) json_out(["ok"=>false,"error"=>$stmt->error], 500);

json_out(["ok"=>true]);
