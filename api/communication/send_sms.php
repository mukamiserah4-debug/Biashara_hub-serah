<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$contact=clean_input($i['recipient_contact']??'');$body=required_value($i,'body');
if(!validate_kenyan_phone((string)$contact)||!$body)json_error('Enter a valid Kenyan number and message');
$provider=['mode'=>'africas-talking-sandbox','configured'=>(bool)getenv('AT_API_KEY')];
try{$pdo=db();$s=$pdo->prepare("INSERT INTO messages (business_id,sent_by,recipient_type,recipient_id,recipient_name,recipient_contact,channel,subject,body,status,provider_response,sent_at) VALUES (:bid,:uid,:rtype,:rid,:rname,:contact,'sms',NULL,:body,'simulated',:provider,NOW())");
$s->execute(['bid'=>$auth['business_id'],'uid'=>$auth['id'],'rtype'=>($i['recipient_type']??'customer'),'rid'=>($i['recipient_id']??null)?(int)$i['recipient_id']:null,'rname'=>clean_input($i['recipient_name']??null),'contact'=>$contact,'body'=>$body,'provider'=>json_encode($provider)]);
json_success('SMS logged successfully',['id'=>(int)$pdo->lastInsertId(),'simulated'=>true],201);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to log SMS',500);}