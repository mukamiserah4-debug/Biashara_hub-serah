<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';
$auth=auth_check();$search=clean_input($_GET['search']??'');$category=clean_input($_GET['category']??'');$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$where='business_id=:bid';$p=['bid'=>$auth['business_id']];if($search!==''){$where.=" AND (description LIKE :s OR category LIKE :s)";$p['s']='%'.$search.'%';}if($category!==''){$where.=" AND category=:category";$p['category']=$category;}
$c=$pdo->prepare("SELECT COUNT(*) FROM expenses WHERE $where");$c->execute($p);$total=(int)$c->fetchColumn();
$q=$pdo->prepare("SELECT * FROM expenses WHERE $where ORDER BY expense_date DESC,id DESC LIMIT :limit OFFSET :offset");foreach($p as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$limit,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
json_success('Expenses loaded',['items'=>$q->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load expenses',500);}
