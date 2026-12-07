<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();
$month=($_GET['month']??date('Y-m')).'-01';if(!preg_match('/^\d{4}-\d{2}-01$/',$month))json_error('Invalid month');
try{$pdo=db();
$nextMonth=date('Y-m-d',strtotime('+1 month',strtotime($month)));
$sales=$pdo->prepare("SELECT sale_number,sale_date,customer_id,subtotal,discount,tax,total,paid_amount,payment_status FROM sales WHERE business_id=:bid AND sale_date>=:start AND sale_date<:end ORDER BY sale_date");
$sales->execute(['bid'=>$auth['business_id'],'start'=>$month,'end'=>$nextMonth]);$rows=$sales->fetchAll();
header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="biasharahub-sales-'.$month.'.csv"');
$out=fopen('php://output','w');fputcsv($out,['sale_number','sale_date','customer_id','subtotal','discount','tax','total','paid_amount','payment_status']);
foreach($rows as $row)fputcsv($out,$row);exit;}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to export report',500);}
