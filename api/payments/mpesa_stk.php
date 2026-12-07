<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/validator.php';
require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());
$phone=clean_input($i['phone']??'');$amount=(float)($i['amount']??0);
if(!validate_kenyan_phone((string)$phone)||$amount<=0)json_error('Enter a valid Kenyan phone number and amount');
$phone=(string)$phone;if(str_starts_with($phone,'0'))$phone='254'.substr($phone,1);elseif(str_starts_with($phone,'+254'))$phone='254'.substr($phone,4);
$sandbox=(bool)(getenv('MPESA_CONSUMER_KEY') && getenv('MPESA_CONSUMER_SECRET'));
$reference='BH'.strtoupper(substr(bin2hex(random_bytes(5)),0,10));$checkout='ws_'.$reference;
try{$pdo=db();$stmt=$pdo->prepare("INSERT INTO payments (business_id,recorded_by,payer_name,phone,method,amount,reference,status,provider_response) VALUES (:bid,:uid,:payer,:phone,'mpesa',:amount,:reference,'pending',:response)");
$response=['mode'=>$sandbox?'daraja-sandbox':'simulation','checkout_request_id'=>$checkout,'status'=>'pending'];
$stmt->execute(['bid'=>$auth['business_id'],'uid'=>$auth['id'],'payer'=>clean_input($i['payer_name']??null),'phone'=>$phone,'amount'=>$amount,'reference'=>$reference,'response'=>json_encode($response)]);
json_success('M-Pesa STK request created',['id'=>(int)$pdo->lastInsertId(),'checkout_request_id'=>$checkout,'reference'=>$reference,'simulated'=>!$sandbox,'sandbox'=>$sandbox]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to start M-Pesa request',500);}