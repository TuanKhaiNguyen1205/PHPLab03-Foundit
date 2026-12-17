<?php
declare(strict_types=1);
// Authentication (bạn là ai?) và Authorization (bạn được làm gì?).
 
/** Ghi người dùng vào session sau khi password_verify thành công. */
function login_user(array $user): void
{
    session_regenerate_id(true);              // mã session mới: chống session fixation
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}
 
/** Xoá ở cả hai đầu: dữ liệu server và cookie ở trình duyệt. */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
 
/**
 * Người dùng đang đăng nhập (đọc lại từ DB mỗi request).
 * Đọc lại để role/avatar luôn mới nhất, và tài khoản đã bị xoá thì coi như đăng xuất.
 */
function current_user(PDO $pdo): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    if (empty($_SESSION['user_id'])) {
        return $cache = null;
    }
    $stmt = $pdo->prepare('SELECT id, username, email, full_name, role, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        logout_user();
        return $cache = null;
    }
    $_SESSION['role'] = $user['role'];        // đồng bộ khi admin vừa đổi quyền
    return $cache = $user;
}
 
/** Canh cửa 1: chưa đăng nhập -> về login.php (302/303). */
function require_login(PDO $pdo): array
{
    $user = current_user($pdo);
    if ($user === null) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect_to('login.php');
    }
    return $user;
}
 
/** Canh cửa 2: đã đăng nhập nhưng sai vai trò -> 403 Forbidden. */
function require_role(PDO $pdo, string $role): array
{
    $user = require_login($pdo);
    if ($user['role'] !== $role) {
        http_response_code(403);
        $pageTitle = '403 Forbidden';
        require __DIR__ . '/../partials/header.php';
        echo '<section class="panel center"><h1>403 — Forbidden</h1>'
           . '<p>Bạn đã đăng nhập nhưng không có quyền truy cập trang này.</p>'
           . '<p><a class="btn" href="index.php">Về trang sản phẩm</a></p></section>';
        require __DIR__ . '/../partials/footer.php';
        exit;
    }
    return $user;
}
 
function is_admin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin';
}

function can_manage_item(?array $user, array $item): bool
{
    return $user !== null
        && (
            $user['role'] === 'admin'
            || (int)$user['id'] === (int)$item['user_id']
        );
}

function find_item_or_404(PDO $pdo, mixed $rawId): array
{
    $id = filter_var(
        $rawId,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        http_response_code(404);
        exit('404 — Không tìm thấy tin đăng.');
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM items WHERE id = ?'
    );

    $stmt->execute([$id]);
    $item = $stmt->fetch();

    if (!$item) {
        http_response_code(404);
        exit('404 — Không tìm thấy tin đăng.');
    }

    return $item;
}

function require_item_owner(
    PDO $pdo,
    mixed $id
): array {
    $me = require_login($pdo);
    $item = find_item_or_404($pdo, $id);

    if (!can_manage_item($me, $item)) {
        http_response_code(403);
        exit('403 — Bạn không có quyền quản lý tin này.');
    }

    return $item;
}