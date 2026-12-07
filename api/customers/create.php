<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/response.php';
require_once __DIR__.'/../../includes/validator.php';
require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$input=array_merge($_POST,read_json_body());
$name=required_value($input,'name');if(!$name)json_error('Customer name is required');
$phone=clean_input($input['phone']??null);$email=clean_input($input['email']??null);
if($phone&&$phone!==''&&!validate_kenyan_phone((string)$phone))json_error('Enter a valid Kenyan phone number');
if($email&&$email!==''&&!validate_email((string)$email))json_error('Enter a valid email address');
$type=validate_enum($input['customer_type']??'individual',['individual','business'])?($input['customer_type']??'individual'):'individual';
try{$pdo=db();$stmt=$pdo->prepare("INSERT INTO customers (business_id,name,phone,email,location,customer_type,notes) VALUES (:bid,:name,:phone,:email,:location,:type,:notes)");
$stmt->execute(['bid'=>$auth['business_id'],'name'=>$name,'phone'=>$phone,'email'=>$email,'location'=>clean_input($input['location']??null),'type'=>$type,'notes'=>clean_input($input['notes']??null)]);
$id=(int)$pdo->lastInsertId();json_success('Customer created',['id'=>$id],201);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to create customer',500);}
