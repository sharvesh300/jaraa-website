<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

admin_session();
try {
    ensure_local_storage();
} catch (Throwable $error) {
    error_log($error->getMessage());
    admin_json_response(['error' => 'Local file storage is unavailable. Check folder permissions.'], 500);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = (string)($_GET['action'] ?? '');

if ($method === 'GET' && $action === 'state') {
    admin_json_response([
        'loggedIn' => !empty($_SESSION['admin_user']),
        'csrf' => $_SESSION['csrf'] ?? '',
    ]);
}

if ($method === 'POST') {
    $data = request_data();
    $action = (string)($data['action'] ?? '');

    if ($action === 'login') {
        $adminPath = JARAA_STORAGE . '/admin.json';
        if (!is_file($adminPath)) {
            admin_json_response(['error' => 'Admin account is not configured. Open setup.php on this computer first.'], 503);
        }
        $adminRaw = file_get_contents($adminPath);
        $admin = $adminRaw === false ? null : json_decode($adminRaw, true);
        $username = trim((string)($data['username'] ?? ''));
        $password = (string)($data['password'] ?? '');
        if (!is_array($admin) || !isset($admin['username'], $admin['passwordHash'])
            || !hash_equals((string)$admin['username'], $username)
            || !password_verify($password, (string)$admin['passwordHash'])) {
            usleep(300000);
            admin_json_response(['error' => 'Invalid username or password.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['admin_user'] = $username;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        admin_json_response(['ok' => true, 'csrf' => $_SESSION['csrf']]);
    }

    require_admin();
    require_csrf($data);

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        admin_json_response(['ok' => true]);
    }

    if ($action === 'change_credentials') {
        $adminPath = JARAA_STORAGE . '/admin.json';
        $adminRaw = is_file($adminPath) ? file_get_contents($adminPath) : false;
        $admin = $adminRaw === false ? null : json_decode($adminRaw, true);
        if (!is_array($admin) || !isset($admin['username'], $admin['passwordHash'])) {
            admin_json_response(['error' => 'The admin account could not be verified.'], 500);
        }

        $currentUsername = (string)$admin['username'];
        $currentPassword = (string)($data['currentPassword'] ?? '');
        $newUsername = trim((string)($data['newUsername'] ?? ''));
        $newPassword = (string)($data['newPassword'] ?? '');
        $confirmation = (string)($data['confirmation'] ?? '');
        if (!hash_equals($currentUsername, (string)$_SESSION['admin_user'])) {
            admin_json_response(['error' => 'Your admin session is no longer valid. Sign in again.'], 401);
        }
        if (!password_verify($currentPassword, (string)$admin['passwordHash'])) {
            admin_json_response(['error' => 'The current password is incorrect.'], 401);
        }
        if ($newUsername !== '' && !preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $newUsername)) {
            admin_json_response(['error' => 'Username must be 3-40 characters and use letters, numbers, dots, underscores, or hyphens.'], 422);
        }
        if ($newPassword !== '' && (strlen($newPassword) < 12 || strlen($newPassword) > 72)) {
            admin_json_response(['error' => 'The new password must be between 12 and 72 bytes.'], 422);
        }
        if ($newPassword !== '' && !hash_equals($newPassword, $confirmation)) {
            admin_json_response(['error' => 'The password confirmation does not match.'], 422);
        }
        if ($newPassword === '' && $confirmation !== '') {
            admin_json_response(['error' => 'Enter a new password before confirming it.'], 422);
        }

        $usernameChanged = $newUsername !== '' && !hash_equals($currentUsername, $newUsername);
        $passwordChanged = $newPassword !== '' && !password_verify($newPassword, (string)$admin['passwordHash']);
        if (!$usernameChanged && !$passwordChanged) {
            admin_json_response(['error' => 'Enter a different username or a new password.'], 422);
        }

        if ($usernameChanged) {
            $admin['username'] = $newUsername;
        }
        if ($passwordChanged) {
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            if (!is_string($newPasswordHash)) {
                admin_json_response(['error' => 'Could not hash the new password.'], 500);
            }
            $admin['passwordHash'] = $newPasswordHash;
        }

        $adminJson = json_encode($admin, JSON_PRETTY_PRINT);
        if ($adminJson === false || file_put_contents($adminPath, $adminJson, LOCK_EX) !== strlen($adminJson)) {
            error_log('Unable to update admin credentials in local storage.');
            admin_json_response(['error' => 'Unable to save admin account changes.'], 500);
        }

        session_regenerate_id(true);
        $_SESSION['admin_user'] = (string)$admin['username'];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        admin_json_response(['ok' => true, 'csrf' => $_SESSION['csrf']]);
    }

    $lock = fopen(JARAA_STORAGE . '/content.lock', 'c');
    if ($lock === false || !flock($lock, LOCK_EX)) {
        admin_json_response(['error' => 'Unable to lock local content storage.'], 500);
    }

    $oldImage = null;
    try {
        $content = read_site_content();
        if ($action === 'save_settings') {
            $phone = clean_text($data['phone'] ?? null, 50, 'Phone');
            $email = clean_text($data['email'] ?? null, 254, 'Email');
            $company = clean_text($data['company'] ?? null, 160, 'Company name');
            $address = clean_text($data['address'] ?? null, 500, 'Address');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                admin_json_response(['error' => 'Enter a valid contact email address.'], 422);
            }
            $content['settings'] = compact('phone', 'email', 'company', 'address');
        } elseif ($action === 'upload_gallery') {
            $images = save_uploaded_images();
            if (count($images) === 0) {
                admin_json_response(['error' => 'Choose at least one image to upload.'], 422);
            }
            $title = isset($data['title']) && trim((string)$data['title']) !== ''
                ? clean_text($data['title'], 120, 'Image caption')
                : '';
            foreach ($images as $image) {
                $content['gallery'][] = [
                    'id' => bin2hex(random_bytes(12)),
                    'title' => $title,
                    'image' => $image,
                ];
            }
        } elseif ($action === 'delete_gallery') {
            $id = clean_text($data['id'] ?? null, 40, 'Image');
            $found = false;
            $content['gallery'] = array_values(array_filter($content['gallery'], static function ($item) use ($id, &$found, &$oldImage): bool {
                if (($item['id'] ?? '') === $id) {
                    $found = true;
                    $oldImage = $item['image'] ?? null;
                    return false;
                }
                return true;
            }));
            if (!$found) {
                admin_json_response(['error' => 'That gallery image no longer exists.'], 404);
            }
        } elseif ($action === 'save_post') {
            $title = clean_text($data['title'] ?? null, 180, 'Blog title');
            $body = clean_text($data['body'] ?? null, 30000, 'Blog article');
            $date = clean_text($data['date'] ?? null, 10, 'Publish date');
            $dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
                admin_json_response(['error' => 'Choose a valid publish date.'], 422);
            }
            $excerpt = isset($data['excerpt']) && trim((string)$data['excerpt']) !== ''
                ? clean_text($data['excerpt'], 500, 'Summary')
                : (preg_match('/^.{0,200}/us', preg_replace('/\s+/u', ' ', $body), $excerptMatch) === 1
                    ? $excerptMatch[0]
                    : $body);
            $id = trim((string)($data['id'] ?? ''));
            if ($id !== '' && !preg_match('/^[a-f0-9-]{8,40}$|^[a-z0-9-]{3,80}$/', $id)) {
                admin_json_response(['error' => 'Invalid blog post identifier.'], 422);
            }
            $index = null;
            foreach ($content['posts'] as $key => $post) {
                if (($post['id'] ?? '') === $id && $id !== '') {
                    $index = $key;
                    $oldImage = $post['image'] ?? null;
                    break;
                }
            }
            if ($id === '') {
                $id = bin2hex(random_bytes(12));
            } elseif ($index === null) {
                admin_json_response(['error' => 'That blog post no longer exists.'], 404);
            }
            $uploadedImage = save_uploaded_image();
            $existingImage = $index === null ? '' : (string)($content['posts'][$index]['image'] ?? '');
            $post = [
                'id' => $id,
                'title' => $title,
                'date' => $date,
                'excerpt' => $excerpt,
                'body' => $body,
                'image' => $uploadedImage ?? $existingImage,
                'published' => in_array($data['published'] ?? '', [true, '1', 1], true),
            ];
            if ($index === null) {
                $content['posts'][] = $post;
            } else {
                $content['posts'][$index] = $post;
            }
            $oldImage = $uploadedImage === null ? null : $oldImage;
        } elseif ($action === 'delete_post') {
            $id = clean_text($data['id'] ?? null, 40, 'Blog post');
            $found = false;
            $content['posts'] = array_values(array_filter($content['posts'], static function ($item) use ($id, &$found, &$oldImage): bool {
                if (($item['id'] ?? '') === $id) {
                    $found = true;
                    $oldImage = $item['image'] ?? null;
                    return false;
                }
                return true;
            }));
            if (!$found) {
                admin_json_response(['error' => 'That blog post no longer exists.'], 404);
            }
        } elseif ($action === 'save_job') {
            $title = clean_text($data['title'] ?? null, 160, 'Job title');
            $location = clean_text($data['location'] ?? null, 160, 'Job location');
            $employmentType = clean_text($data['employmentType'] ?? null, 80, 'Employment type');
            $description = clean_text($data['description'] ?? null, 12000, 'Job description');
            $email = clean_text($data['email'] ?? null, 254, 'Application email');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                admin_json_response(['error' => 'Enter a valid application email address.'], 422);
            }
            $id = trim((string)($data['id'] ?? ''));
            if ($id !== '' && !preg_match('/^[a-f0-9-]{8,40}$|^[a-z0-9-]{3,80}$/', $id)) {
                admin_json_response(['error' => 'Invalid job identifier.'], 422);
            }
            $index = null;
            foreach ($content['jobs'] as $key => $job) {
                if (($job['id'] ?? '') === $id && $id !== '') {
                    $index = $key;
                    break;
                }
            }
            if ($id === '') {
                $id = bin2hex(random_bytes(12));
            } elseif ($index === null) {
                admin_json_response(['error' => 'That job vacancy no longer exists.'], 404);
            }
            $job = [
                'id' => $id,
                'title' => $title,
                'location' => $location,
                'employmentType' => $employmentType,
                'description' => $description,
                'email' => $email,
                'active' => in_array($data['active'] ?? '', [true, '1', 1], true),
            ];
            if ($index === null) {
                $content['jobs'][] = $job;
            } else {
                $content['jobs'][$index] = $job;
            }
        } elseif ($action === 'delete_job') {
            $id = clean_text($data['id'] ?? null, 40, 'Job vacancy');
            $before = count($content['jobs']);
            $content['jobs'] = array_values(array_filter($content['jobs'], static fn($item): bool => ($item['id'] ?? '') !== $id));
            if (count($content['jobs']) === $before) {
                admin_json_response(['error' => 'That job vacancy no longer exists.'], 404);
            }
        } elseif ($action === 'delete_enquiry') {
            $id = clean_text($data['id'] ?? null, 40, 'Enquiry');
            $before = count($content['enquiries']);
            $content['enquiries'] = array_values(array_filter($content['enquiries'], static fn($item): bool => ($item['id'] ?? '') !== $id));
            if (count($content['enquiries']) === $before) {
                admin_json_response(['error' => 'That enquiry no longer exists.'], 404);
            }
        } else {
            admin_json_response(['error' => 'Unknown admin action.'], 400);
        }

        save_site_content($content);
        delete_local_upload($oldImage);
        admin_json_response(['ok' => true]);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        admin_json_response(['error' => 'Unable to save this change to local storage.'], 500);
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

if ($method === 'GET' && $action === 'content') {
    require_admin();
    admin_json_response(['content' => read_site_content()]);
}

admin_json_response(['error' => 'Unsupported request.'], 405);
