<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../includes/auth_check.php';
$auth=auth_check();
try{$pdo=db();$month=date('Y-m-01');$previous=date('Y-m-01',strtotime('-1 month'));
$salesMonth=$pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE business_id=:bid AND sale_date>=:start AND sale_date<:end");
$salesMonth->execute(['bid'=>$auth['business_id'],'start'=>$month,'end'=>date('Y-m-d',strtotime('+1 month',strtotime($month)))]);$currentSales=(float)$salesMonth->fetchColumn();
$salesPrev=$pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE business_id=:bid AND sale_date>=:start AND sale_date<:end");
$salesPrev->execute(['bid'=>$auth['business_id'],'start'=>$previous,'end'=>$month]);$previousSales=(float)$salesPrev->fetchColumn();
$salesGrowth=$previousSales>0?round(($currentSales-$previousSales)/$previousSales*100,2):($currentSales>0?100.0:0.0);
$customerPrev=$pdo->prepare("SELECT COUNT(*) FROM customers WHERE business_id=:bid AND created_at<:start");$customerPrev->execute(['bid'=>$auth['business_id'],'start'=>$month]);$totalCustomersLastMonth=(int)$customerPrev->fetchColumn();
$newCustomers=$pdo->prepare("SELECT COUNT(*) FROM customers WHERE business_id=:bid AND created_at>=:start AND created_at<:end");
$newCustomers->execute(['bid'=>$auth['business_id'],'start'=>$month,'end'=>date('Y-m-d',strtotime('+1 month',strtotime($month)))]);$newCustomersCount=(int)$newCustomers->fetchColumn();
$customerGrowth=$totalCustomersLastMonth>0?round($newCustomersCount/$totalCustomersLastMonth*100,2):($newCustomersCount>0?100.0:0.0);
$cogs=$pdo->prepare("SELECT COALESCE(SUM(si.quantity*si.cost_price),0) FROM sale_items si JOIN sales s ON s.id=si.sale_id WHERE si.business_id=:bid AND s.sale_date>=:start AND s.sale_date<:end");
$cogs->execute(['bid'=>$auth['business_id'],'start'=>$month,'end'=>date('Y-m-d',strtotime('+1 month',strtotime($month)))]);$costOfGoods=(float)$cogs->fetchColumn();
$expenses=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE business_id=:bid AND expense_date>=:start AND expense_date<:end");
$expenses->execute(['bid'=>$auth['business_id'],'start'=>$month,'end'=>date('Y-m-d',strtotime('+1 month',strtotime($month)))]);$totalExpenses=(float)$expenses->fetchColumn();
$profitability=round($currentSales-($costOfGoods+$totalExpenses),2);$efficiency=$currentSales>0?round($totalExpenses/$currentSales*100,2):0.0;
$allCustomers=$pdo->prepare("SELECT COUNT(*) FROM customers WHERE business_id=:bid");$allCustomers->execute(['bid'=>$auth['business_id']]);$totalCustomers=(int)$allCustomers->fetchColumn();
$profitMargin=$currentSales>0?round($profitability/$currentSales*100,2):0.0;$overall=round(($salesGrowth+$customerGrowth+$profitMargin)/(3),2);
$existing=$pdo->prepare("SELECT id FROM performance_metrics WHERE business_id=:bid AND metric_month=:month");
$existing->execute(['bid'=>$auth['business_id'],'month'=>$month]);
if($existing->fetchColumn()){
    $upsert=$pdo->prepare("UPDATE performance_metrics SET total_sales=:sales,sales_growth_pct=:sg,total_customers=:total,new_customers=:new_customer,customer_growth_pct=:cg,cost_of_goods=:cogs,total_expenses=:expenses,profitability=:profit,operational_efficiency_pct=:eff,overall_growth_index=:overall WHERE business_id=:bid AND metric_month=:month");
}else{
    $upsert=$pdo->prepare("INSERT INTO performance_metrics (business_id,metric_month,total_sales,sales_growth_pct,total_customers,new_customers,customer_growth_pct,cost_of_goods,total_expenses,profitability,operational_efficiency_pct,overall_growth_index) VALUES (:bid,:month,:sales,:sg,:total,:new_customer,:cg,:cogs,:expenses,:profit,:eff,:overall)");
}
$upsert->execute(['bid'=>$auth['business_id'],'month'=>$month,'sales'=>$currentSales,'sg'=>$salesGrowth,'total'=>$totalCustomers,'new_customer'=>$newCustomersCount,'cg'=>$customerGrowth,'cogs'=>$costOfGoods,'expenses'=>$totalExpenses,'profit'=>$profitability,'eff'=>$efficiency,'overall'=>$overall]);
json_success('Performance summary loaded',['sales'=>['current'=>$currentSales,'previous'=>$previousSales,'growth_pct'=>$salesGrowth],'customers'=>['total'=>$totalCustomers,'new'=>$newCustomersCount,'growth_pct'=>$customerGrowth],'profitability'=>$profitability,'profit_margin_pct'=>$profitMargin,'cost_of_goods'=>$costOfGoods,'expenses'=>$totalExpenses,'operational_efficiency'=>['expense_pct'=>$efficiency],'overall_growth_index'=>$overall]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to calculate performance',500);}