<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/role_check.php';require_once __DIR__.'/../../includes/validator.php';require_once __DIR__.'/../../includes/csrf.php';
$auth=auth_check();role_check($auth,['admin','owner']);csrf_require();$i=array_merge($_POST,read_json_body());$id=(int)($i['id']??0);if($id<1)json_error('User ID is required');
$status=validate_enum($i['status']??'active',['active','inactive'])?$i['status']:'active';
$params=['status'=>$status,'id'=>$id,'bid'=>$auth['business_id']];$sql="UPDATE users SET status=:status";
if(array_key_exists('role',$i)){
    if(!validate_enum($i['role'],['admin','owner','staff']))json_error('Invalid user role');
    $sql.=",role=:role";$params['role']=$i['role'];
}
$sql.=" WHERE id=:id AND business_id=:bid";
try{$pdo=db();$s=$pdo->prepare($sql);$s->execute($params);$s->rowCount()?json_success('User updated'):json_error('User not found or unchanged',404);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to update user',500);}
