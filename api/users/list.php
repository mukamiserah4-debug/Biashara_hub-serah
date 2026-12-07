<?php
declare(strict_types=1);require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../includes/auth_check.php';require_once __DIR__.'/../../includes/role_check.php';
$auth=auth_check();role_check($auth,['admin','owner']);try{$pdo=db();$s=$pdo->prepare("SELECT id,name,email,phone,role,status,last_login_at,created_at FROM users WHERE business_id=:bid ORDER BY created_at DESC");$s->execute(['bid'=>$auth['business_id']]);json_success('Users loaded',['items'=>$s->fetchAll()]);}catch(Throwable $e){error_log($e->getMessage());json_error('Unable to load users',500);}
