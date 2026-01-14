<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$product_id = intval($_POST['product_id'] ?? 0);
$type = trim($_POST['move_type'] ?? '');
$qty = intval($_POST['qty'] ?? 0);
$reason = trim($_POST['reason'] ?? '');
$note = trim($_POST['note'] ?? '');
$by = trim($_POST['created_by'] ?? 'system');

if($product_id<=0) json_out(["ok"=>false,"error"=>"product_id inválido"], 400);
if(!in_array($type, ['in','out','adjust'], true)) json_out(["ok"=>false,"error"=>"move_type inválido"], 400);
if($qty<=0) json_out(["ok"=>false,"error"=>"qty debe ser > 0"], 400);

$mysqli->begin_transaction();

try{
  // stock actual
  $st = $mysqli->prepare("SELECT stock FROM products WHERE id=? FOR UPDATE");
  $st->bind_param("i",$product_id);
  $st->execute();
  $p = $st->get_result()->fetch_assoc();
  if(!$p) throw new Exception("Producto no existe");

  $stock = (int)$p['stock'];
  $newStock = $stock;

  if($type==='in') $newStock = $stock + $qty;
  if($type==='out'){
    if($qty > $stock) throw new Exception("Stock insuficiente");
    $newStock = $stock - $qty;
  }
  if($type==='adjust'){
    // adjust = set stock a qty? (más útil: qty = nuevo stock)
    $newStock = $qty;
  }

  $st = $mysqli->prepare("UPDATE products SET stock=?, updated_at=NOW() WHERE id=?");
  $st->bind_param("ii", $newStock, $product_id);
  $st->execute();

  $st = $mysqli->prepare("INSERT INTO stock_moves(product_id, move_type, qty, reason, note, created_by) VALUES(?,?,?,?,?,?)");
  $st->bind_param("isisss", $product_id, $type, $qty, $reason, $note, $by);
  $st->execute();

  $mysqli->commit();
  json_out(["ok"=>true, "stock_before"=>$stock, "stock_after"=>$newStock]);
}catch(Throwable $e){
  $mysqli->rollback();
  json_out(["ok"=>false,"error"=>$e->getMessage()], 400);
}
