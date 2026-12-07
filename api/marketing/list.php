<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();$page=max(1,(int)($_GET['page']??1));$limit=20;$offset=($page-1)*$limit;
try{$pdo=db();$count=$pdo->prepare("SELECT COUNT(*) FROM campaigns WHERE business_id=:bid");$count->execute(['bid'=>$auth['business_id']]);$total=(int)$count->fetchColumn();
$stmt=$pdo->prepare("SELECT * FROM campaigns WHERE business_id=:bid ORDER BY start_date DESC LIMIT :limit OFFSET :offset");$stmt->bindValue(':bid',$auth['business_id'],PDO::PARAM_INT);$stmt->bindValue(':limit',$limit,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);$stmt->execute();
$items=$stmt->fetchAll();$summary=$pdo->prepare("SELECT COUNT(*) campaigns,SUM(budget) budget,SUM(reach_count) reach,SUM(leads_count) leads,SUM(conversions_count) conversions,SUM(revenue_generated) revenue FROM campaigns WHERE business_id=:bid");$summary->execute(['bid'=>$auth['business_id']]);$totals=$summary->fetch();
json_success('Campaigns loaded',['items'=>$items,'summary'=>$totals,'pagination'=>['page'=>$page,'limit'=>$limit,'total'=>$total,'pages'=>(int)ceil($total/$limit)]]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load campaigns',500);}
