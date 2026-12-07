<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();
try{$pdo=db();$stmt=$pdo->prepare("SELECT metric_month,total_sales,sales_growth_pct,total_customers,new_customers,customer_growth_pct,cost_of_goods,total_expenses,profitability,operational_efficiency_pct,overall_growth_index FROM performance_metrics WHERE business_id=:bid ORDER BY metric_month ASC LIMIT 12");
$stmt->execute(['bid'=>$auth['business_id']]);$metrics=$stmt->fetchAll();
json_success('Monthly performance loaded',['items'=>$metrics]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load monthly performance',500);}