<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/response.php';
$payload=json_decode(file_get_contents('php://input'),true);
if(!is_array($payload))json_error('Invalid callback payload',400);
$callback=$payload['Body']['stkCallback']??[];$checkout=(string)($callback['CheckoutRequestID']??'');
if($checkout==='')json_error('Missing CheckoutRequestID',400);
try{$pdo=db();$stmt=$pdo->prepare("SELECT id,provider_response FROM payments WHERE JSON_UNQUOTE(JSON_EXTRACT(provider_response,'$.checkout_request_id'))=:checkout AND method='mpesa' LIMIT 1");
$stmt->execute(['checkout'=>$checkout]);$payment=$stmt->fetch();if(!$payment)json_error('Payment request not found',404);
$resultCode=(int)($callback['ResultCode']??-1);$status=$resultCode===0?'completed':'failed';
$details=$callback['CallbackMetadata']['Item']??[];$receipt='';foreach($details as $item){if(($item['Name']??'')==='MpesaReceiptNumber')$receipt=(string)$item['Value'];}
$provider=array_merge(json_decode((string)$payment['provider_response'],true)?:[],$callback);
$update=$pdo->prepare("UPDATE payments SET status=:status,reference=COALESCE(NULLIF(:receipt,''),reference),provider_response=:provider,paid_at=CASE WHEN :status='completed' THEN NOW() ELSE paid_at END WHERE id=:id");
$update->execute(['status'=>$status,'receipt'=>$receipt,'provider'=>json_encode($provider),'id'=>$payment['id']]);
json_success('M-Pesa callback processed',['status'=>$status]);}catch(Throwable $e){error_log($e->getMessage());json_error('Callback processing failed',500);}