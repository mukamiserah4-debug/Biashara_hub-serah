<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();csrf_require();$i=array_merge($_POST,read_json_body());$items=is_array($i['items']??null)?$i['items']:[];$saleDate=required_value($i,'sale_date');
if(!$saleDate||count($items)<1)json_error('Sale date and at least one item are required');
try{$pdo=db();$pdo->beginTransaction();
$subtotal=0.0;$costTotal=0.0;$prepared=[];
foreach($items as $item){$productId=(int)($item['product_id']??0);$qty=(int)($item['quantity']??0);if($productId<1||$qty<1)throw new InvalidArgumentException('Invalid sale item');
$p=$pdo->prepare("SELECT id,name,cost_price,selling_price,stock_quantity FROM products WHERE id=:id AND business_id=:bid AND status='active'");
$p->execute(['id'=>$productId,'bid'=>$auth['business_id']]);$product=$p->fetch();if(!$product)throw new InvalidArgumentException('Product not found');if((int)$product['stock_quantity']<$qty)throw new InvalidArgumentException('Insufficient stock for '.$product['name']);
$price=(float)($item['unit_price']??$product['selling_price']);$line=$qty*$price;$subtotal+=$line;$costTotal+=($qty*(float)$product['cost_price']);$prepared[]=['product'=>$product,'qty'=>$qty,'price'=>$price,'line'=>$line];}
$discount=max(0,(float)($i['discount']??0));$tax=max(0,(float)($i['tax']??0));$total=max(0,$subtotal-$discount+$tax);$paid=max(0,(float)($i['paid_amount']??$total));$paid=min($paid,$total);$status=$paid<=0?'unpaid':($paid<$total?'partial':'paid');
$saleNumber=$i['sale_number']??'INV-'.date('Ymd').'-'.str_pad((string)random_int(1,9999),4,'0',STR_PAD_LEFT);
$s=$pdo->prepare("INSERT INTO sales (business_id,customer_id,created_by,sale_number,sale_date,subtotal,discount,tax,total,paid_amount,payment_status,notes) VALUES (:bid,:cid,:uid,:number,:date,:subtotal,:discount,:tax,:total,:paid,:status,:notes)");
$s->execute(['bid'=>$auth['business_id'],'cid'=>($i['customer_id']??null)?(int)$i['customer_id']:null,'uid'=>$auth['id'],'number'=>clean_input($saleNumber),'date'=>$saleDate,'subtotal'=>$subtotal,'discount'=>$discount,'tax'=>$tax,'total'=>$total,'paid'=>$paid,'status'=>$status,'notes'=>clean_input($i['notes']??null)]);
$saleId=(int)$pdo->lastInsertId();
$lineStmt=$pdo->prepare("INSERT INTO sale_items (business_id,sale_id,product_id,product_name,quantity,unit_price,cost_price,line_total) VALUES (:bid,:sid,:pid,:name,:qty,:price,:cost,:line)");
$stockStmt=$pdo->prepare("UPDATE products SET stock_quantity=stock_quantity-:qty WHERE id=:pid AND business_id=:bid");
foreach($prepared as $row){$lineStmt->execute(['bid'=>$auth['business_id'],'sid'=>$saleId,'pid'=>$row['product']['id'],'name'=>$row['product']['name'],'qty'=>$row['qty'],'price'=>$row['price'],'cost'=>$row['product']['cost_price'],'line'=>$row['line']]);
$stockStmt->execute(['qty'=>$row['qty'],'pid'=>$row['product']['id'],'bid'=>$auth['business_id']]);}
$pdo->commit();json_success('Sale created',['id'=>$saleId,'total'=>$total],201);
}catch(InvalidArgumentException $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();json_error($e->getMessage(),422);}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());json_error('Unable to create sale',500);}
