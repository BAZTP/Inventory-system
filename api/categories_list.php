<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$r = $mysqli->query("SELECT id,name,description,created_at FROM categories ORDER BY name ASC");
$cats = [];
while($row = $r->fetch_assoc()) $cats[] = $row;
json_out(["ok"=>true, "categories"=>$cats]);
