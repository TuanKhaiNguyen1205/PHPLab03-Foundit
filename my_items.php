<?php
require __DIR__ . '/lib/bootstrap.php';

$me = require_login($pdo);

$stmt = $pdo->prepare(
    'SELECT * FROM items
     WHERE user_id = ?
     ORDER BY found_date DESC, id DESC'
);

$stmt->execute([$me['id']]);
$items = $stmt->fetchAll();

$total = count($items);
$open = 0;
$returned = 0;

foreach ($items as $item) {
    if ($item['status'] === 'open') {
        $open++;
    } else {
        $returned++;
    }
}

$pageTitle = 'Tin của tôi';

require __DIR__ . '/partials/header.php';
?>

<h1>Tin của tôi</h1>

<section class="panel">
    <p>Tổng số tin: <?= $total ?></p>
    <p>Đang chờ chủ: <?= $open ?></p>
    <p>Đã trả lại: <?= $returned ?></p>
    <a class="btn" href="item_create.php">
        + Đăng tin mới
    </a>
</section>

<section class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Ảnh</th>
                <th>Tiêu đề</th>
                <th>Nơi nhặt</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <img width="80"
                             src="<?= e(upload_url(
                                 'items', $item['photo']
                             )) ?>"
                             alt="">
                    </td>
                    <td><?= e($item['title']) ?></td>
                    <td><?= e($item['location']) ?></td>
                    <td>
                        <span class="status-<?= e($item['status']) ?>">
                            <?= e(STATUSES[$item['status']]) ?>
                        </span>
                    </td>
                    <td>
                        <a class="btn sm"
                           href="item.php?id=<?= (int)$item['id'] ?>">
                            Chi tiết
                        </a>
                        <a class="btn ghost sm"
                           href="item_edit.php?id=<?= (int)$item['id'] ?>">
                            Sửa
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (!$items): ?>
        <p>Bạn chưa có tin đăng nào.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
