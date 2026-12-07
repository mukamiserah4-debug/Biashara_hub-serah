<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/role_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();role_check($auth,['admin','owner']);csrf_require();$i=array_merge($_POST,read_json_body());$name=required_value($i,'name');$email=required_value($i,'email');$password=is_string($i['password']??null)?$i['password']:'';
if(!$name||!$email||strlen($password)<8||!validate_email($email))json_error('Name, valid email and password of at least 8 characters are required');
$role=validate_enum($i['role']??'staff',['admin','owner','staff'])?$i['role']:'staff';
try{$pdo=db();$s=$pdo->prepare("INSERT INTO users (business_id,name,email,phone,password_hash,role,status) VALUES (:bid,:name,:email,:phone,:password,:role,:status)");
$s->execute(['bid'=>$auth['business_id'],'name'=>$name,'email'=>strtolower($email),'phone'=>clean_input($i['phone']??null),'password'=>password_hash($password,PASSWORD_DEFAULT),'role'=>$role,'status'=>'active']);json_success('User created',['id'=>(int)$pdo->lastInsertId()],201);}catch(PDOException $e){if($e->errorInfo[1]==1062)json_error('A user with this email already exists',409);error_log($e->getMessage());json_error('Unable to create user',500);}
