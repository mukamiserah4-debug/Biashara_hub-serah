<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailerException;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/mail.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/validator.php';

$auth = auth_check();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_error('Method not allowed', 405);
}
csrf_require();

$input = $_POST;
if ($input === []) {
    $input = read_json_body();
}
$recipient = clean_input($input['recipient_contact'] ?? '');
$recipientName = clean_input($input['recipient_name'] ?? '');
$subject = required_value($input, 'subject') ?? 'Message from BiasharaHub';
$body = required_value($input, 'body');
$recipientType = $input['recipient_type'] ?? 'other';
$recipientId = filter_var($input['recipient_id'] ?? null, FILTER_VALIDATE_INT);

if (!validate_email((string) $recipient) || !$body) {
    json_error('Enter a valid recipient email address and message');
}
if (!validate_enum($recipientType, ['customer', 'supplier', 'user', 'other'])) {
    json_error('Invalid recipient type');
}

$mailerPath = __DIR__ . '/../../vendor/autoload.php';
try {
    $mail = mail_config();
} catch (Throwable $exception) {
    error_log('BiasharaHub mail configuration error: ' . $exception->getMessage());
    json_error('Mail configuration is invalid', 500);
}
$failure = null;
if (!is_file($mailerPath)) {
    $failure = 'PHPMailer is not installed. Run Composer install in the project folder.';
} elseif (
    $mail['host'] === ''
    || !validate_email($mail['username'])
    || $mail['password'] === ''
    || !validate_email($mail['from_email'])
) {
    $failure = 'SMTP is not configured. Set MAIL_USERNAME, MAIL_PASSWORD and MAIL_FROM in config/local.php or the server environment.';
} elseif (!in_array($mail['encryption'], ['tls', 'ssl'], true)) {
    $failure = 'MAIL_ENCRYPTION must be either tls or ssl.';
}

try {
    $pdo = db();
    $insert = $pdo->prepare(
        "INSERT INTO messages
         (business_id, sent_by, recipient_type, recipient_id, recipient_name, recipient_contact,
          channel, subject, body, status, provider_response)
         VALUES
         (:business_id, :sent_by, :recipient_type, :recipient_id, :recipient_name, :recipient_contact,
          'email', :subject, :body, 'queued', :provider_response)"
    );
    $insert->execute([
        'business_id' => $auth['business_id'],
        'sent_by' => $auth['id'],
        'recipient_type' => $recipientType,
        'recipient_id' => $recipientId === false ? null : $recipientId,
        'recipient_name' => $recipientName !== '' ? $recipientName : null,
        'recipient_contact' => $recipient,
        'subject' => $subject,
        'body' => $body,
        'provider_response' => json_encode(['provider' => 'smtp', 'status' => 'queued']),
    ]);
    $messageId = (int) $pdo->lastInsertId();

    if ($failure !== null) {
        $failed = $pdo->prepare(
            "UPDATE messages SET status='failed', provider_response=:response
             WHERE id=:id AND business_id=:business_id"
        );
        $failed->execute([
            'response' => json_encode(['provider' => 'smtp', 'status' => 'failed', 'error' => $failure]),
            'id' => $messageId,
            'business_id' => $auth['business_id'],
        ]);
        json_error($failure, 503, ['id' => $messageId, 'status' => 'failed']);
    }

    require_once $mailerPath;
    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $mail['host'];
    $mailer->SMTPAuth = true;
    $mailer->Username = $mail['username'];
    $mailer->Password = $mail['password'];
    $mailer->Port = $mail['port'];
    $mailer->Timeout = max(5, min(60, $mail['timeout']));
    $mailer->SMTPSecure = $mail['encryption'] === 'ssl'
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mailer->CharSet = PHPMailer::CHARSET_UTF8;
    $mailer->setFrom($mail['from_email'], $mail['from_name']);
    $mailer->addAddress($recipient, (string) $recipientName);
    $mailer->Subject = $subject;
    $mailer->Body = $body;
    $mailer->isHTML(false);
    $mailer->send();

    $sent = $pdo->prepare(
        "UPDATE messages SET status='sent', sent_at=NOW(), provider_response=:response
         WHERE id=:id AND business_id=:business_id"
    );
    $sent->execute([
        'response' => json_encode(['provider' => 'smtp', 'status' => 'sent']),
        'id' => $messageId,
        'business_id' => $auth['business_id'],
    ]);

    json_success('Email sent successfully', ['id' => $messageId, 'status' => 'sent'], 201);
} catch (MailerException $exception) {
    if (isset($pdo, $messageId)) {
        $failed = $pdo->prepare(
            "UPDATE messages SET status='failed', provider_response=:response
             WHERE id=:id AND business_id=:business_id"
        );
        $failed->execute([
            'response' => json_encode(['provider' => 'smtp', 'status' => 'failed']),
            'id' => $messageId,
            'business_id' => $auth['business_id'],
        ]);
    }
    error_log('BiasharaHub SMTP delivery failed: ' . $exception->getMessage());
    json_error('Email could not be delivered. Check SMTP settings and try again.', 502);
} catch (Throwable $exception) {
    if (isset($pdo, $messageId)) {
        $failed = $pdo->prepare(
            "UPDATE messages SET status='failed', provider_response=:response
             WHERE id=:id AND business_id=:business_id AND status='queued'"
        );
        $failed->execute([
            'response' => json_encode(['provider' => 'smtp', 'status' => 'failed']),
            'id' => $messageId,
            'business_id' => $auth['business_id'],
        ]);
    }
    error_log('BiasharaHub email error: ' . $exception->getMessage());
    json_error('Unable to process email delivery', 500);
}
