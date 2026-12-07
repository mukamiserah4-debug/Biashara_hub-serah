<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/validator.php';
$auth=auth_check();
$search=clean_input($_GET['search']??'');
$page=max(1,(int)($_GET['page']??1)); $limit=min(100,max(10,(int)($_GET['limit']??20)));
$offset=($page-1)*$limit;
try{$pdo=db();
$where='business_id=:business_id'; $params=['business_id'=>$auth['business_id']];
if($search!==''){$where.=" AND (name LIKE :search OR phone LIKE :search OR email LIKE :search)";$params['search']='%'.$search.'%';}
$count=$pdo->prepare("SELECT COUNT(*) FROM customers WHERE $where");$count->execute($params);
$total=(int)$count->fetchColumn();
$sql="SELECT * FROM customers WHERE $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt=$pdo->prepare($sql);foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);
$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);$stmt->execute();
json_success('Customers loaded',['items'=>$stmt->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);
}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load customers',500);}
