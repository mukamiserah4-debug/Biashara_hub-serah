<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
require_once __DIR__.'/../../includes/validator.php';
require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());
$method=$i['method']??'';$amount=(float)($i['amount']??0);
if(!validate_enum($method,['mpesa','bank','card','cash'])||$amount<=0)json_error('Select a payment method and enter a valid amount');
$status=validate_enum($i['status']??'completed',['pending','completed','failed','cancelled'])?$i['status']:'completed';
try{$pdo=db();$stmt=$pdo->prepare("INSERT INTO payments (business_id,sale_id,recorded_by,payer_name,phone,method,amount,reference,status,provider_response,paid_at) VALUES (:bid,:sale,:uid,:payer,:phone,:method,:amount,:reference,:status,:provider,:paid)");
$stmt->execute(['bid'=>$auth['business_id'],'sale'=>($i['sale_id']??null)?(int)$i['sale_id']:null,'uid'=>$auth['id'],'payer'=>clean_input($i['payer_name']??null),'phone'=>clean_input($i['phone']??null),'method'=>$method,'amount'=>$amount,'reference'=>clean_input($i['reference']??null),'status'=>$status,'provider'=>null,'paid'=>$status==='completed'?date('Y-m-d H:i:s'):null]);
json_success('Payment recorded',['id'=>(int)$pdo->lastInsertId()],201);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to record payment',500);}