<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();
$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;$method=$_GET['method']??'';
try{$pdo=db();$where='p.business_id=:bid';$params=['bid'=>$auth['business_id']];
if(in_array($method,['mpesa','bank','card','cash'],true)){$where.=" AND p.method=:method";$params['method']=$method;}
$count=$pdo->prepare("SELECT COUNT(*) FROM payments p WHERE $where");$count->execute($params);$total=(int)$count->fetchColumn();
$stmt=$pdo->prepare("SELECT p.*,s.sale_number FROM payments p LEFT JOIN sales s ON s.id=p.sale_id WHERE $where ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset");
foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v,PDO::PARAM_STR);$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);$stmt->execute();
json_success('Payments loaded',['items'=>$stmt->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load payments',500);}