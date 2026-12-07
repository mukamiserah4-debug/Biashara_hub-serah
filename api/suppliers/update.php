<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);$name=required_value($i,'name');if($id<1||!$name)json_error('Supplier ID and name are required');
try{$pdo=db();$s=$pdo->prepare("UPDATE suppliers SET name=:name,contact_person=:person,phone=:phone,email=:email,location=:location,notes=:notes WHERE id=:id AND business_id=:bid");
$s->execute(['name'=>$name,'person'=>clean_input($i['contact_person']??null),'phone'=>clean_input($i['phone']??null),'email'=>clean_input($i['email']??null),'location'=>clean_input($i['location']??null),'notes'=>clean_input($i['notes']??null),'id'=>$id,'bid'=>$auth['business_id']]);
$s->rowCount()?json_success('Supplier updated'):json_error('Supplier not found',404);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to update supplier',500);}
