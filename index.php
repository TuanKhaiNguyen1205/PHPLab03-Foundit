<?php
require __DIR__ . '/lib/bootstrap.php';

$me = current_user($pdo);

$q = trim((string)($_GET['q'] ?? ''));
$category = (string)($_GET['category'] ?? '');
$status = (string)($_GET['status'] ?? 'open');
$page = max(1, (int)($_GET['page'] ?? 1));

// Whitelist
if (!isset(CATEGORIES[$category])) $category = '';
if (!in_array($status, ['open', 'returned', 'all'], true)) $status = 'open';

// Build search conditions
$conditions = [];
$params = [];

if ($q !== '') {
    $conditions[] = '(i.title LIKE :q1 OR i.location LIKE :q2)';
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
}

if ($category !== '') {
    $conditions[] = 'i.category = :category';
    $params[':category'] = $category;
}

if ($status !== 'all') {
    $conditions[] = 'i.status = :status';
    $params[':status'] = $status;
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

// Count items
$stmt = $pdo->prepare("SELECT COUNT(*) FROM items i $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

// Pagination
$perPage = (int)$config['per_page'];
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch items
$stmt = $pdo->prepare(
    "SELECT i.*, u.username FROM items i
     JOIN users u ON i.user_id = u.id
     $where
     ORDER BY i.found_date DESC, i.id DESC
     LIMIT :lim OFFSET :off"
);

foreach ($params as $key => $value) $stmt->bindValue($key, $value);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();

$items = $stmt->fetchAll();

$pageTitle = 'Danh sách đồ thất lạc';
require __DIR__ . '/partials/header.php';
?>

<section class="page-head">
    <div>
        <h1>Danh sách đồ thất lạc</h1>
        <p><?= $total ?> tin đăng</p>
    </div>
    <?php if ($me): ?>
        <a class="btn" href="item_create.php">+ Đăng tin mới</a>
    <?php endif; ?>
</section>

<form method="get" class="panel toolbar">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tiêu đề hoặc nơi nhặt...">

    <select name="category">
        <option value="">Tất cả danh mục</option>
        <?php foreach (CATEGORIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="status">
        <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Đang chờ chủ</option>
        <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Đã trả lại</option>
        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
    </select>

    <button class="btn" type="submit">Tìm</button>
    <?php if ($q !== '' || $category !== '' || $status !== 'open'): ?>
        <a class="btn ghost" href="index.php">Xoá lọc</a>
    <?php endif; ?>
</form>

<?php if (!$items): ?>
    <div class="panel empty">Không tìm thấy tin đăng nào.</div>
<?php else: ?>
    <section class="grid">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <div class="thumb">
                    <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>">
                </div>

                <div class="card-body">
                    <p class="item-category"><?= e(CATEGORIES[$item['category']] ?? 'Khác') ?></p>
                    <h3><?= e($item['title']) ?></h3>
                    <p class="item-meta">📍 <?= e($item['location']) ?></p>
                    <p class="item-meta">📅 <?= e($item['found_date']) ?></p>
                    <p class="item-meta">Người đăng: <?= e($item['username']) ?></p>

                    <p><span class="status-<?= e($item['status']) ?>"><?= e(STATUSES[$item['status']] ?? $item['status']) ?></span></p>

                    <a class="btn sm" href="item.php?id=<?= (int)$item['id'] ?>">Xem chi tiết</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
    <nav class="pager">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="btn <?= $i === $page ? '' : 'ghost' ?>" href="?<?= e(http_build_query(['q' => $q, 'category' => $category, 'status' => $status, 'page' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
