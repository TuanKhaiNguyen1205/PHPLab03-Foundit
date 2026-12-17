<?php
require __DIR__ . '/lib/bootstrap.php';

$me = require_login($pdo);

$errors = [];

$data = [
    'title' => '',
    'description' => '',
    'category' => '',
    'location' => '',
    'found_date' => date('Y-m-d'),
];

if (is_post()) {
    verify_csrf();

    $result = validate_item($_POST);

    $errors = $result['errors'];
    $data = $result['data'];

    $photo = null;

    if (!$errors) {
        $up = save_uploaded_image(
            $_FILES['photo'] ?? null,
            'items',
            $config['upload_max_bytes']
        );

        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] === null) {
            $errors['photo'] = 'Vui lòng chọn ảnh.';
        } else {
            $photo = $up['name'];
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO items
                (user_id, title, description, category,
                 location, found_date, photo, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'open')"
            );

            $stmt->execute([
                $me['id'],
                $data['title'],
                $data['description'],
                $data['category'],
                $data['location'],
                $data['found_date'],
                $photo,
            ]);

            $newId = (int)$pdo->lastInsertId();

            flash('success', 'Đăng tin thành công.');

            redirect_to('item.php?id=' . $newId);

        } catch (PDOException $ex) {
            error_log($ex->getMessage());

            delete_upload('items', $photo);

            $errors['form'] =
                'Không thể lưu tin đăng.';
        }
    }
}

$pageTitle = 'Đăng tin mới';
$submitLabel = 'Đăng tin';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/item_form.php';
require __DIR__ . '/partials/footer.php';
