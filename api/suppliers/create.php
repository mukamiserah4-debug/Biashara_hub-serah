<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$name=required_value($i,'name');if(!$name)json_error('Supplier name is required');
try{$pdo=db();$s=$pdo->prepare("INSERT INTO suppliers (business_id,name,contact_person,phone,email,location,notes) VALUES (:bid,:name,:person,:phone,:email,:location,:notes)");
$s->execute(['bid'=>$auth['business_id'],'name'=>$name,'person'=>clean_input($i['contact_person']??null),'phone'=>clean_input($i['phone']??null),'email'=>clean_input($i['email']??null),'location'=>clean_input($i['location']??null),'notes'=>clean_input($i['notes']??null)]);
json_success('Supplier created',['id'=>(int)$pdo->lastInsertId()],201);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to create supplier',500);}
