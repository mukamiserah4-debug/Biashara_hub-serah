<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$count=$pdo->prepare("SELECT COUNT(*) FROM messages WHERE business_id=:bid");$count->execute(['bid'=>$auth['business_id']]);$total=(int)$count->fetchColumn();
$s=$pdo->prepare("SELECT * FROM messages WHERE business_id=:bid ORDER BY created_at DESC LIMIT :limit OFFSET :offset");$s->bindValue(':bid',$auth['business_id'],PDO::PARAM_INT);$s->bindValue(':limit',$limit,PDO::PARAM_INT);$s->bindValue(':offset',$offset,PDO::PARAM_INT);$s->execute();
json_success('Messages loaded',['items'=>$s->fetchAll(),'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load messages',500);}
