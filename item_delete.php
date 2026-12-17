<?php
require __DIR__ . '/lib/bootstrap.php';

if (!is_post()) {
    http_response_code(405);
    header('Allow: POST');
    exit('405 — Method Not Allowed');
}

verify_csrf();

$item = require_item_owner(
    $pdo,
    $_POST['id'] ?? null
);

$stmt = $pdo->prepare(
    'DELETE FROM items WHERE id = ?'
);

$stmt->execute([$item['id']]);

if ($stmt->rowCount() === 1) {
    delete_upload('items', $item['photo']);

    flash('success', 'Đã xoá tin đăng.');
} else {
    flash('error', 'Không tìm thấy tin đăng.');
}

redirect_to('index.php');
