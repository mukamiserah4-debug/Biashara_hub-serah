<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);$date=required_value($i,'sale_date');
if($id<1||!$date)json_error('Sale ID and sale date are required');
$total=max(0,(float)($i['total']??0));$paid=max(0,(float)($i['paid_amount']??0));$paid=min($paid,$total);$status=$paid<=0?'unpaid':($paid<$total?'partial':'paid');
try{$pdo=db();$s=$pdo->prepare("UPDATE sales SET customer_id=:cid,sale_number=:number,sale_date=:date,subtotal=:subtotal,discount=:discount,tax=:tax,total=:total,paid_amount=:paid,payment_status=:status,notes=:notes WHERE id=:id AND business_id=:bid");
$s->execute(['cid'=>($i['customer_id']??null)?(int)$i['customer_id']:null,'number'=>clean_input($i['sale_number']??''),'date'=>$date,'subtotal'=>(float)($i['subtotal']??$total),'discount'=>(float)($i['discount']??0),'tax'=>(float)($i['tax']??0),'total'=>$total,'paid'=>$paid,'status'=>$status,'notes'=>clean_input($i['notes']??null),'id'=>$id,'bid'=>$auth['business_id']]);
$s->rowCount()?json_success('Sale updated'):json_error('Sale not found',404);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to update sale',500);}
