<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$input=array_merge($_POST,read_json_body());$id=(int)($input['id']??0);
if($id<1)json_error('Customer ID is required');
try{$pdo=db();$stmt=$pdo->prepare("DELETE FROM customers WHERE id=:id AND business_id=:bid");$stmt->execute(['id'=>$id,'bid'=>$auth['business_id']]);
$stmt->rowCount()?json_success('Customer deleted'):json_error('Customer not found',404);}catch(PDOException $e){json_error('Customer could not be deleted',409);}catch(Throwable $e){json_error('Unable to delete customer',500);}
