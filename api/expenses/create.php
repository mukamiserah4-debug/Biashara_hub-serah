<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$category=required_value($i,'category');$description=required_value($i,'description');$date=required_value($i,'expense_date');$amount=(float)($i['amount']??-1);
if(!$category||!$description||!$date||$amount<0)json_error('Category, description, date and valid amount are required');
$method=validate_enum($i['payment_method']??'cash',['mpesa','bank','card','cash'])?($i['payment_method']??'cash'):'cash';
try{$pdo=db();$s=$pdo->prepare("INSERT INTO expenses (business_id,recorded_by,category,description,amount,expense_date,payment_method,receipt_path) VALUES (:bid,:uid,:category,:description,:amount,:date,:method,:receipt)");
$s->execute(['bid'=>$auth['business_id'],'uid'=>$auth['id'],'category'=>$category,'description'=>$description,'amount'=>$amount,'date'=>$date,'method'=>$method,'receipt'=>clean_input($i['receipt_path']??null)]);
json_success('Expense created',['id'=>(int)$pdo->lastInsertId()],201);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to create expense',500);}
