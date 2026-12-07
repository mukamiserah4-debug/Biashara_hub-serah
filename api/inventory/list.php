<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';
$auth=auth_check();$search=clean_input($_GET['search']??'');$low=$_GET['low']=='1';$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$where='p.business_id=:bid';$p=['bid'=>$auth['business_id']];if($search!==''){$where.=" AND (p.name LIKE :s OR p.sku LIKE :s OR p.category LIKE :s)";$p['s']='%'.$search.'%';}if($low)$where.=" AND p.stock_quantity <= p.reorder_level";
$c=$pdo->prepare("SELECT COUNT(*) FROM products p WHERE $where");$c->execute($p);$total=(int)$c->fetchColumn();
$sql="SELECT p.*,s.name supplier_name FROM products p LEFT JOIN suppliers s ON s.id=p.supplier_id WHERE $where ORDER BY p.name LIMIT :limit OFFSET :offset";
$s=$pdo->prepare($sql);foreach($p as $k=>$v)$s->bindValue(':'.$k,$v,PDO::PARAM_STR);$s->bindValue(':limit',$limit,PDO::PARAM_INT);$s->bindValue(':offset',$offset,PDO::PARAM_INT);$s->execute();
json_success('Inventory loaded',['items'=>$s->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load inventory',500);}
