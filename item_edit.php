<?php
require __DIR__ . '/lib/bootstrap.php';

$item = require_item_owner(
    $pdo,
    $_GET['id'] ?? null
);

$data = [
    'title' => $item['title'],
    'description' => $item['description'],
    'category' => $item['category'],
    'location' => $item['location'],
    'found_date' => $item['found_date'],
];

$errors = [];

if (is_post()) {
    verify_csrf();

    $result = validate_item($_POST);

    $errors = $result['errors'];
    $data = $result['data'];

    $photo = $item['photo'];
    $newPhoto = null;

    if (!$errors) {
        $up = save_uploaded_image(
            $_FILES['photo'] ?? null,
            'items',
            $config['upload_max_bytes']
        );

        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] !== null) {
            $newPhoto = $up['name'];
            $photo = $newPhoto;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE items
                 SET title = ?, description = ?,
                     category = ?, location = ?,
                     found_date = ?, photo = ?
                 WHERE id = ?'
            );

            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category'],
                $data['location'],
                $data['found_date'],
                $photo,
                $item['id'],
            ]);

        } catch (PDOException $ex) {
            error_log($ex->getMessage());

            delete_upload('items', $newPhoto);

            $errors['form'] =
                'Không cập nhật được tin.';
        }

        if (!$errors) {
            if ($newPhoto !== null) {
                delete_upload('items', $item['photo']);
            }

            flash('success', 'Đã cập nhật tin.');

            redirect_to('item.php?id=' . $item['id']);
        }
    }
}

$pageTitle = 'Sửa tin đăng';
$submitLabel = 'Lưu thay đổi';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/item_form.php';
require __DIR__ . '/partials/footer.php';
