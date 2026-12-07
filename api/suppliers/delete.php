<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);if($id<1)json_error('Supplier ID is required');
try{$pdo=db();$s=$pdo->prepare("DELETE FROM suppliers WHERE id=:id AND business_id=:bid");$s->execute(['id'=>$id,'bid'=>$auth['business_id']]);$s->rowCount()?json_success('Supplier deleted'):json_error('Supplier not found',404);}catch(Throwable $e){json_error('Unable to delete supplier',500);}
