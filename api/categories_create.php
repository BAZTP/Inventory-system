<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$name = trim($_POST['name'] ?? '');
$desc = trim($_POST['description'] ?? '');
if($name==='') json_out(["ok"=>false,"error"=>"Nombre requerido"], 400);

$stmt = $mysqli->prepare("INSERT INTO categories(name, description) VALUES(?,?)");
$stmt->bind_param("ss", $name, $desc);
if(!$stmt->execute()) json_out(["ok"=>false,"error"=>$stmt->error], 500);

json_out(["ok"=>true, "id"=>$mysqli->insert_id]);
