<?php
require __DIR__ . '/lib/bootstrap.php';

$me = current_user($pdo);

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false) {
    http_response_code(404);
    exit('404 — Không tìm thấy tin đăng.');
}

$stmt = $pdo->prepare(
    'SELECT i.*, u.username, u.full_name, u.email
     FROM items i
     JOIN users u ON u.id = i.user_id
     WHERE i.id = ?'
);

$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    exit('404 — Không tìm thấy tin đăng.');
}

$pageTitle = $item['title'];

require __DIR__ . '/partials/header.php';
?>

<section class="panel">

    <h1><?= e($item['title']) ?></h1>

    <img
        src="<?= e(upload_url('items', $item['photo'])) ?>"
        alt="<?= e($item['title']) ?>"
        style="max-width:100%;max-height:400px;">

    <p>
        Danh mục:
        <?= e(CATEGORIES[$item['category']]) ?>
    </p>

    <p>Nơi nhặt: <?= e($item['location']) ?></p>

    <p>Ngày nhặt: <?= e($item['found_date']) ?></p>

    <p>
        Trạng thái:
        <span class="status-<?= e($item['status']) ?>">
            <?= e(STATUSES[$item['status']]) ?>
        </span>
    </p>

    <h3>Mô tả</h3>

    <p class="item-description">
        <?= e($item['description']) ?>
    </p>

    <h3>Thông tin người đăng</h3>

    <p><?= e($item['full_name']) ?></p>

    <?php if ($me): ?>
        <p>Email: <?= e($item['email']) ?></p>
    <?php else: ?>
        <p>Đăng nhập để xem email liên hệ.</p>
    <?php endif; ?>

    <?php if (can_manage_item($me, $item)): ?>

        <a class="btn"
           href="item_edit.php?id=<?= (int)$item['id'] ?>">
            Sửa tin
        </a>

        <form method="post"
              action="item_status.php"
              class="inline">

            <?= csrf_field() ?>

            <input type="hidden" name="id"
                   value="<?= (int)$item['id'] ?>">

            <button class="btn">
                <?= $item['status'] === 'open'
                    ? 'Đánh dấu đã trả'
                    : 'Mở lại tin' ?>
            </button>

        </form>

        <form method="post"
              action="item_delete.php"
              class="inline"
              onsubmit="return confirm('Bạn chắc chắn muốn xoá?')">

            <?= csrf_field() ?>

            <input type="hidden" name="id"
                   value="<?= (int)$item['id'] ?>">

            <button class="btn danger">Xoá</button>

        </form>

    <?php endif; ?>

    <p>
        <a href="index.php">← Về danh sách</a>
    </p>

</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
