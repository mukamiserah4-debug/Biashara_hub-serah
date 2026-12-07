<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);$category=required_value($i,'category');$description=required_value($i,'description');
if($id<1||!$category||!$description)json_error('Expense ID, category and description are required');
try{$pdo=db();$s=$pdo->prepare("UPDATE expenses SET category=:category,description=:description,amount=:amount,expense_date=:date,payment_method=:method,receipt_path=:receipt WHERE id=:id AND business_id=:bid");
$s->execute(['category'=>$category,'description'=>$description,'amount'=>(float)($i['amount']??0),'date'=>required_value($i,'expense_date')??date('Y-m-d'),'method'=>($i['payment_method']??'cash'),'receipt'=>clean_input($i['receipt_path']??null),'id'=>$id,'bid'=>$auth['business_id']]);
$s->rowCount()?json_success('Expense updated'):json_error('Expense not found',404);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to update expense',500);}
