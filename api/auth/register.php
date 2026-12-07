<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/validator.php';
require_once __DIR__ . '/../../includes/csrf.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_error('Method not allowed', 405);
}

$input = $_POST;
if ($input === []) {
    $input = read_json_body();
}
$businessName = required_value($input, 'business_name');
$businessType = required_value($input, 'business_type') ?? 'Retail';
$county = required_value($input, 'county');
$phone = required_value($input, 'phone');
$email = required_value($input, 'email');
$ownerName = required_value($input, 'owner_name');
$password = is_string($input['password'] ?? null) ? $input['password'] : '';
$passwordConfirmation = is_string($input['password_confirmation'] ?? null) ? $input['password_confirmation'] : '';

if (!$businessName || !$ownerName || !$email || !$password) {
    json_error('Business name, owner name, email and password are required');
}
if (!validate_email($email)) {
    json_error('Enter a valid email address');
}
if ($phone && !validate_kenyan_phone($phone)) {
    json_error('Enter a valid Kenyan phone number');
}
if (strlen($password) < 8) {
    json_error('Password must be at least 8 characters');
}
if ($password !== $passwordConfirmation) {
    json_error('Passwords do not match');
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $businessCheck = $pdo->prepare('SELECT id FROM businesses WHERE email = :email LIMIT 1');
    $businessCheck->execute(['email' => strtolower($email)]);
    if ($businessCheck->fetch()) {
        $pdo->rollBack();
        json_error('A business with this email already exists', 409);
    }

    $business = $pdo->prepare(
        'INSERT INTO businesses (name, email, phone, county, business_type)
         VALUES (:name, :email, :phone, :county, :business_type)'
    );
    $business->execute([
        'name' => $businessName,
        'email' => strtolower($email),
        'phone' => $phone,
        'county' => $county,
        'business_type' => $businessType,
    ]);
    $businessId = (int) $pdo->lastInsertId();

    $owner = $pdo->prepare(
        'INSERT INTO users (business_id, name, email, phone, password_hash, role, status)
         VALUES (:business_id, :name, :email, :phone, :password_hash, :role, :status)'
    );
    $owner->execute([
        'business_id' => $businessId,
        'name' => $ownerName,
        'email' => strtolower($email),
        'phone' => $phone,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'owner',
        'status' => 'active',
    ]);
    $ownerId = (int) $pdo->lastInsertId();

    $activity = $pdo->prepare(
        'INSERT INTO activity_log (business_id, user_id, action, entity_type, entity_id, details, ip_address)
         VALUES (:business_id, :user_id, :action, :entity_type, :entity_id, :details, :ip_address)'
    );
    $activity->execute([
        'business_id' => $businessId,
        'user_id' => $ownerId,
        'action' => 'business_registered',
        'entity_type' => 'business',
        'entity_id' => $businessId,
        'details' => 'Business and owner account created',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    $pdo->commit();

    session_regenerate_id(true);
    $_SESSION['user_id'] = $ownerId;
    $_SESSION['business_id'] = $businessId;
    $_SESSION['role'] = 'owner';
    $_SESSION['user_name'] = $ownerName;

    json_success('Registration successful', [
        'csrf_token' => csrf_token(),
        'user' => ['id' => $ownerId, 'name' => $ownerName, 'email' => strtolower($email), 'role' => 'owner'],
        'business' => ['id' => $businessId, 'name' => $businessName],
    ], 201);
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Registration error: ' . $exception->getMessage());
    json_error('Registration could not be completed', 500);
}