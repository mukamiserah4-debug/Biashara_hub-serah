<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/validator.php';
require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$input=array_merge($_POST,read_json_body());$id=(int)($input['id']??0);$name=required_value($input,'name');
if($id<1||!$name)json_error('Customer ID and name are required');
try{$pdo=db();$stmt=$pdo->prepare("UPDATE customers SET name=:name,phone=:phone,email=:email,location=:location,customer_type=:type,notes=:notes WHERE id=:id AND business_id=:bid");
$stmt->execute(['name'=>$name,'phone'=>clean_input($input['phone']??null),'email'=>clean_input($input['email']??null),'location'=>clean_input($input['location']??null),'type'=>($input['customer_type']??'individual'),'notes'=>clean_input($input['notes']??null),'id'=>$id,'bid'=>$auth['business_id']]);
$stmt->rowCount()?json_success('Customer updated'):json_error('Customer not found',404);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to update customer',500);}
