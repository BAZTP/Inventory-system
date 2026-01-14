<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$id = intval($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if(!$p) json_out(["ok"=>false,"error"=>"No existe"], 404);
json_out(["ok"=>true, "product"=>$p]);
