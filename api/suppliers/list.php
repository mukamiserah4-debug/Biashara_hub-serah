<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';
$auth=auth_check();$search=clean_input($_GET['search']??'');$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$where='business_id=:bid';$params=['bid'=>$auth['business_id']];if($search!==''){ $where.=" AND (name LIKE :s OR contact_person LIKE :s OR phone LIKE :s OR email LIKE :s)";$params['s']='%'.$search.'%';}
$c=$pdo->prepare("SELECT COUNT(*) FROM suppliers WHERE $where");$c->execute($params);$total=(int)$c->fetchColumn();
$stmt=$pdo->prepare("SELECT * FROM suppliers WHERE $where ORDER BY name LIMIT :limit OFFSET :offset");foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v,PDO::PARAM_STR);$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);$stmt->execute();
json_success('Suppliers loaded',['items'=>$stmt->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load suppliers',500);}
