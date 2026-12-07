<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);if($id<1)json_error('Sale ID is required');
try{$pdo=db();$pdo->beginTransaction();
$items=$pdo->prepare("SELECT product_id,quantity FROM sale_items WHERE sale_id=:id AND business_id=:bid");$items->execute(['id'=>$id,'bid'=>$auth['business_id']]);$rows=$items->fetchAll();
$restore=$pdo->prepare("UPDATE products SET stock_quantity=stock_quantity+:qty WHERE id=:pid AND business_id=:bid");
foreach($rows as $row){if($row['product_id'])$restore->execute(['qty'=>$row['quantity'],'pid'=>$row['product_id'],'bid'=>$auth['business_id']]);}
$delete=$pdo->prepare("DELETE FROM sales WHERE id=:id AND business_id=:bid");$delete->execute(['id'=>$id,'bid'=>$auth['business_id']]);if(!$delete->rowCount()){$pdo->rollBack();json_error('Sale not found',404);}
$pdo->commit();json_success('Sale deleted');}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());json_error('Unable to delete sale',500);}
