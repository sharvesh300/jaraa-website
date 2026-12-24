<?php
declare(strict_types=1);

const JARAA_STORAGE = __DIR__ . '/../storage';
const JARAA_UPLOADS = __DIR__ . '/../uploads';

function ensure_local_storage(): void
{
    foreach ([JARAA_STORAGE, JARAA_UPLOADS] as $directory) {
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create local content storage.');
        }
    }

    $contentPath = JARAA_STORAGE . '/content.json';
    if (!is_file($contentPath)) {
        save_site_content(default_site_content());
    }
}

function default_site_content(): array
{
    return [
        'settings' => [
            'phone' => '+91 790-027-6002',
            'email' => 'prasanna.s@jaraaglobal.in',
            'company' => 'JARAA Global Engineering Private Limited',
            'address' => 'Plot No. E 19-J, SIPCOT Industrial Park Phase-II, Expansion-II, Moranapalli Village, Hosur-635109, Tamil Nadu, India.',
        ],
        'gallery' => [],
        'posts' => [[
            'id' => 'steel-casting-guide',
            'title' => 'Mastering the Craft: A Comprehensive Guide to Steel Metal Casting',
            'date' => '2024-01-04',
            'excerpt' => 'Explore steel casting fundamentals, mold making, CNC machining, quality assurance, sustainability, and applications.',
            'body' => "Introduction\nEmbark on a journey through the intricate world of steel metal casting, exploring the fundamental aspects, advanced techniques, and diverse applications that make this manufacturing process an indispensable player in the production of high-quality metal components.\n\n2. The Art of Mold Making: Patterns, Cores, and Molding Techniques\nExplore the intricacies of mold making in steel casting, covering the various patterns, cores, and molding techniques employed in the process. Precision in mold design is essential for dimensional accuracy and directly affects the quality of the final product.\n\n3. From Furnace to Foundry: The Steel Casting Process Unveiled\nFollow the step-by-step steel casting process, from melting the metal in the furnace to pouring and solidifying it in the foundry. Critical parameters such as temperature, pouring rate, cooling control, and alloy composition influence casting quality and efficiency.\n\n4. Precision in Practice: CNC Machining in Steel Casting\nCNC machining refines and enhances cast steel components. Computer numerical control is used to achieve tight tolerances, intricate geometries, consistent finishes, and the dimensional accuracy required by demanding applications.\n\n5. Quality Assurance in Steel Casting: Inspections and Testing\nReliable steel cast products require rigorous quality control. Non-destructive testing, visual inspection, dimensional checks, and material verification help confirm product integrity before components enter service.\n\n6. The Green Revolution: Sustainable Practices in Steel Metal Casting\nSustainability is increasingly important in steel casting. Recycling programs, responsible material sourcing, process optimization, and energy-efficient furnace technologies can reduce waste and lower the environmental footprint of casting operations.\n\n7. Innovation Spotlight: 3D Printing and Steel Metal Casting\nAdditive manufacturing is influencing pattern production, rapid prototyping, and complex mold design. 3D printing can shorten development time and improve design flexibility, while traditional casting expertise remains essential for scalable, repeatable production.\n\n8. Applications Across Industries: The Versatility of Steel Metal Casting\nSteel casting supports automotive, aerospace, construction, energy, rail, medical, and general engineering applications. Its strength, durability, and design flexibility make it suitable for structural components, machinery, housings, and specialized assemblies.\n\nConclusion\nSteel metal casting remains a cornerstone of metal manufacturing. Its continued evolution combines traditional foundry knowledge with CNC machining, digital tooling, testing technology, and more sustainable production practices.",
            'image' => 'https://www.jaraaglobal.com/assets/img/banner/blog/blog-details/mastering-the-craft.jpg',
            'published' => true,
        ]],
        'jobs' => [],
        'enquiries' => [],
    ];
}

function read_site_content(): array
{
    ensure_local_storage();
    $path = JARAA_STORAGE . '/content.json';
    $raw = file_get_contents($path);
    if ($raw === false) {
        throw new RuntimeException('Unable to read local content storage.');
    }
    $content = json_decode($raw, true);
    if (!is_array($content) || !isset($content['settings'], $content['gallery'], $content['posts'], $content['jobs'])) {
        throw new RuntimeException('Local content storage is invalid JSON or has an unsupported structure.');
    }
    if (!isset($content['enquiries'])) {
        $content['enquiries'] = [];
    } elseif (!is_array($content['enquiries'])) {
        throw new RuntimeException('Local enquiry storage is invalid.');
    }
    return $content;
}

function save_site_content(array $content): void
{
    if (!is_dir(JARAA_STORAGE) && !mkdir(JARAA_STORAGE, 0750, true) && !is_dir(JARAA_STORAGE)) {
        throw new RuntimeException('Unable to create local content storage.');
    }
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        throw new RuntimeException('Unable to encode content for local storage.');
    }

    $path = JARAA_STORAGE . '/content.json';
    $temporary = $path . '.' . bin2hex(random_bytes(6)) . '.tmp';
    if (file_put_contents($temporary, $json, LOCK_EX) === false) {
        throw new RuntimeException('Unable to write content to local storage.');
    }
    if (!rename($temporary, $path)) {
        unlink($temporary);
        throw new RuntimeException('Unable to save content to local storage.');
    }
}

function admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function admin_json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function request_data(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return $_POST;
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $_POST;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_user'])) {
        admin_json_response(['error' => 'Please sign in to continue.'], 401);
    }
}

function require_csrf(array $data): void
{
    $token = (string)($data['csrf'] ?? '');
    if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], $token)) {
        admin_json_response(['error' => 'Your session expired. Refresh the page and try again.'], 403);
    }
}

function clean_text($value, int $maxLength, string $field): string
{
    if (!is_string($value)) {
        admin_json_response(['error' => $field . ' is required.'], 422);
    }
    $value = trim($value);
    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    if ($value === '' || $length > $maxLength) {
        admin_json_response(['error' => $field . ' must be between 1 and ' . $maxLength . ' characters.'], 422);
    }
    return $value;
}

function save_uploaded_image(string $field = 'image'): ?string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        admin_json_response(['error' => 'The image upload did not complete successfully.'], 422);
    }
    if ((int)$file['size'] > 8 * 1024 * 1024) {
        admin_json_response(['error' => 'Images must be 8 MB or smaller.'], 422);
    }

    $imageInfo = getimagesize($file['tmp_name']);
    $mime = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($extensions[$mime])) {
        admin_json_response(['error' => 'Upload a valid JPG, PNG, WEBP, or GIF image.'], 422);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $destination = JARAA_UPLOADS . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        admin_json_response(['error' => 'The server could not save the uploaded image.'], 500);
    }
    return 'uploads/' . $filename;
}

function save_uploaded_images(string $field = 'image'): array
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'])) {
        $image = save_uploaded_image($field);
        return $image === null ? [] : [$image];
    }

    $files = $_FILES[$field];
    $saved = [];
    $count = count($files['name']);
    for ($index = 0; $index < $count; $index++) {
        if ((int)$files['error'][$index] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ((int)$files['error'][$index] !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$index])) {
            admin_json_response(['error' => 'One of the image uploads did not complete successfully.'], 422);
        }
        if ((int)$files['size'][$index] > 8 * 1024 * 1024) {
            admin_json_response(['error' => 'Images must be 8 MB or smaller.'], 422);
        }

        $imageInfo = getimagesize($files['tmp_name'][$index]);
        $mime = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        if (!isset($extensions[$mime])) {
            admin_json_response(['error' => 'Upload valid JPG, PNG, WEBP, or GIF images.'], 422);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $destination = JARAA_UPLOADS . '/' . $filename;
        if (!move_uploaded_file($files['tmp_name'][$index], $destination)) {
            admin_json_response(['error' => 'The server could not save one of the uploaded images.'], 500);
        }
        $saved[] = 'uploads/' . $filename;
    }
    return $saved;
}

function delete_local_upload(?string $path): void
{
    if (!is_string($path) || !preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|webp|gif)$~', $path)) {
        return;
    }
    $absolutePath = __DIR__ . '/../' . $path;
    if (is_file($absolutePath) && !unlink($absolutePath)) {
        error_log('Unable to remove uploaded image: ' . basename($absolutePath));
    }
}
