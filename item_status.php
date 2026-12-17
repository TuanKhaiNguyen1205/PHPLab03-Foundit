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

$newStatus = $item['status'] === 'open'
    ? 'returned'
    : 'open';

$stmt = $pdo->prepare(
    'UPDATE items SET status = ? WHERE id = ?'
);

$stmt->execute([
    $newStatus,
    $item['id'],
]);

flash('success', 'Đã cập nhật trạng thái.');

redirect_to('item.php?id=' . $item['id']);
