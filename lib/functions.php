<?php
declare(strict_types=1);
 
/** Escape mọi thứ trước khi in ra HTML (chống XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
 
/** Chuyển hướng 303 rồi dừng hẳn (Post/Redirect/Get). */
function redirect_to(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}
 
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}
 
/* ---------- CSRF ---------- */
 
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
 
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
 
/** Gọi ở đầu mọi nhánh POST. Sai token -> 403 và dừng. */
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('403 — CSRF token không hợp lệ. Hãy tải lại trang và thử lại.');
    }
}
 
/* ---------- Flash message (hiện 1 lần sau redirect) ---------- */
 
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}
 
function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}


function validate_item(array $input): array
{
    $errors = [];

    $title = trim((string)($input['title'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $category = (string)($input['category'] ?? '');
    $location = trim((string)($input['location'] ?? ''));
    $foundDate = (string)($input['found_date'] ?? '');

    if (mb_strlen($title) < 3 ||
        mb_strlen($title) > 120) {
        $errors['title'] = 'Tiêu đề phải từ 3–120 ký tự.';
    }

    if (mb_strlen($description) < 10 ||
        mb_strlen($description) > 1000) {
        $errors['description'] =
            'Mô tả phải từ 10–1000 ký tự.';
    }

    if (!isset(CATEGORIES[$category])) {
        $errors['category'] = 'Danh mục không hợp lệ.';
    }

    if (mb_strlen($location) < 2 ||
        mb_strlen($location) > 100) {
        $errors['location'] =
            'Nơi nhặt phải từ 2–100 ký tự.';
    }

    $date = DateTime::createFromFormat(
        '!Y-m-d',
        $foundDate
    );

    if (!$date || $date->format('Y-m-d') !== $foundDate) {
        $errors['found_date'] = 'Ngày nhặt không hợp lệ.';
    } elseif ($date > new DateTime('today')) {
        $errors['found_date'] =
            'Ngày nhặt không được ở tương lai.';
    }

    return [
        'errors' => $errors,
        'data' => [
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'location' => $location,
            'found_date' => $foundDate,
        ],
    ];
}

const CATEGORIES = [
    'electronics' => 'Đồ điện tử',
    'documents' => 'Giấy tờ / thẻ',
    'wallet' => 'Ví / tiền',
    'clothing' => 'Quần áo / balo',
    'other' => 'Khác',
];

const STATUSES = [
    'open' => 'Đang chờ chủ',
    'returned' => 'Đã trả lại',
];