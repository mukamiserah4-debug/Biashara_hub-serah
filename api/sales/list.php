<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';
$auth=auth_check();$search=clean_input($_GET['search']??'');$from=clean_input($_GET['from']??'');$to=clean_input($_GET['to']??'');$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$where='s.business_id=:bid';$p=['bid'=>$auth['business_id']];if($search!==''){$where.=" AND (s.sale_number LIKE :s OR c.name LIKE :s)";$p['s']='%'.$search.'%';}if($from!==''){$where.=" AND s.sale_date>=:from";$p['from']=$from;}if($to!==''){$where.=" AND s.sale_date<=:to";$p['to']=$to;}
$c=$pdo->prepare("SELECT COUNT(*) FROM sales s LEFT JOIN customers c ON c.id=s.customer_id WHERE $where");$c->execute($p);$total=(int)$c->fetchColumn();
$sql="SELECT s.*,c.name customer_name,(SELECT COUNT(*) FROM sale_items si WHERE si.sale_id=s.id) item_count FROM sales s LEFT JOIN customers c ON c.id=s.customer_id WHERE $where ORDER BY s.sale_date DESC,s.id DESC LIMIT :limit OFFSET :offset";
$q=$pdo->prepare($sql);foreach($p as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$limit,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
json_success('Sales loaded',['items'=>$q->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load sales',500);}
