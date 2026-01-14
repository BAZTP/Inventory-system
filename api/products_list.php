<?php
require_once __DIR__."/../config/db.php";
require_once __DIR__."/_json.php";

$q = trim($_GET['q'] ?? '');
$cat = intval($_GET['category_id'] ?? 0);
$status = trim($_GET['status'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$pageSize = min(50, max(5, intval($_GET['page_size'] ?? 10)));
$off = ($page-1)*$pageSize;

$where = " WHERE 1=1 ";
$params = [];
$types = "";

if($q!==''){
  $where .= " AND (p.name LIKE ? OR p.sku LIKE ?) ";
  $like = "%$q%";
  $params[]=$like; $params[]=$like;
  $types.="ss";
}
if($cat>0){
  $where .= " AND p.category_id=? ";
  $params[]=$cat;
  $types.="i";
}
if($status==='active' || $status==='inactive'){
  $where .= " AND p.status=? ";
  $params[]=$status;
  $types.="s";
}

$sqlCount = "SELECT COUNT(*) c FROM products p $where";
$stmt = $mysqli->prepare($sqlCount);
if($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);

$sql = "
  SELECT p.*, c.name AS category_name
  FROM products p
  LEFT JOIN categories c ON c.id=p.category_id
  $where
  ORDER BY p.created_at DESC
  LIMIT $pageSize OFFSET $off
";
$stmt = $mysqli->prepare($sql);
if($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$rows=[];
while($row=$res->fetch_assoc()) $rows[]=$row;

$pages = max(1, (int)ceil($total/$pageSize));
json_out(["ok"=>true, "products"=>$rows, "pagination"=>["page"=>$page,"pages"=>$pages,"total"=>$total]]);
