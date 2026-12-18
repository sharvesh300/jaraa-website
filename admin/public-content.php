<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Cache-Control: no-store');
    $contentType = strtolower(trim(explode(';', (string)($_SERVER['CONTENT_TYPE'] ?? ''))[0]));
    if ($contentType !== 'application/json') {
        admin_json_response(['error' => 'Submit the enquiry using the website form.'], 415);
    }

    $data = request_data();
    if (($data['action'] ?? '') !== 'submit_enquiry') {
        admin_json_response(['error' => 'Unsupported request.'], 400);
    }
    if (isset($data['website']) && is_string($data['website']) && trim($data['website']) !== '') {
        admin_json_response(['error' => 'Unable to submit the enquiry.'], 422);
    }

    $name = clean_text($data['name'] ?? null, 120, 'Name');
    $phone = clean_text($data['phone'] ?? null, 40, 'Phone number');
    $service = clean_text($data['service'] ?? null, 40, 'Service');
    if (!in_array($service, ['Machine Shop', 'Die Casting', 'Fabrication', 'Multiple services'], true)) {
        admin_json_response(['error' => 'Choose a valid service.'], 422);
    }
    $message = $data['message'] ?? '';
    if (!is_string($message)) {
        admin_json_response(['error' => 'Project details must be text.'], 422);
    }
    $message = trim($message);
    $messageLength = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : strlen($message);
    if ($messageLength > 5000) {
        admin_json_response(['error' => 'Project details must be 5000 characters or fewer.'], 422);
    }

    try {
        ensure_local_storage();
        $lock = fopen(JARAA_STORAGE . '/content.lock', 'c');
        if ($lock === false || !flock($lock, LOCK_EX)) {
            if ($lock !== false) {
                fclose($lock);
            }
            admin_json_response(['error' => 'Unable to save the enquiry right now. Please try again.'], 500);
        }

        try {
            $content = read_site_content();
            array_unshift($content['enquiries'], [
                'id' => bin2hex(random_bytes(12)),
                'name' => $name,
                'phone' => $phone,
                'service' => $service,
                'message' => $message,
                'createdAt' => date(DATE_ATOM),
            ]);
            save_site_content($content);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    } catch (Throwable $error) {
        error_log($error->getMessage());
        admin_json_response(['error' => 'Unable to save the enquiry right now. Please try again.'], 500);
    }

    admin_json_response(['ok' => true], 201);
}

try {
    $content = read_site_content();
    $posts = array_values(array_filter($content['posts'], static function ($post): bool {
        return !empty($post['published']);
    }));
    admin_json_response([
        'settings' => $content['settings'],
        'gallery' => $content['gallery'],
        'posts' => $posts,
    ]);
} catch (Throwable $error) {
    error_log($error->getMessage());
    admin_json_response(['error' => 'Website content is temporarily unavailable.'], 500);
}
