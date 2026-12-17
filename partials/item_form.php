<?php

$currentPhoto = $item['photo'] ?? null;
?>

<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <?php if (isset($errors['form'])): ?>
        <p class="err"><?= e($errors['form']) ?></p>
    <?php endif; ?>

    <label>Tiêu đề đồ thất lạc
        <input name="title" value="<?= e($data['title']) ?>" required maxlength="120">
    </label>
    <?php if (isset($errors['title'])): ?><p class="err"><?= e($errors['title']) ?></p><?php endif; ?>

    <label>Danh mục
        <select name="category" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach (CATEGORIES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $data['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php if (isset($errors['category'])): ?><p class="err"><?= e($errors['category']) ?></p><?php endif; ?>

    <div class="row2">
        <div>
            <label>Nơi nhặt
                <input name="location" value="<?= e($data['location']) ?>" required maxlength="100">
            </label>
            <?php if (isset($errors['location'])): ?><p class="err"><?= e($errors['location']) ?></p><?php endif; ?>
        </div>

        <div>
            <label>Ngày nhặt
                <input name="found_date" type="date" value="<?= e($data['found_date']) ?>" max="<?= date('Y-m-d') ?>" required>
            </label>
            <?php if (isset($errors['found_date'])): ?><p class="err"><?= e($errors['found_date']) ?></p><?php endif; ?>
        </div>
    </div>

    <label>Mô tả chi tiết
        <textarea name="description" rows="5" required maxlength="1000"><?= e($data['description']) ?></textarea>
    </label>
    <?php if (isset($errors['description'])): ?><p class="err"><?= e($errors['description']) ?></p><?php endif; ?>

    <label>Ảnh đồ thất lạc (JPG/PNG/WEBP, tối đa 2 MB)
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?= empty($currentPhoto) ? 'required' : '' ?>>
    </label>
    <?php if (isset($errors['photo'])): ?><p class="err"><?= e($errors['photo']) ?></p><?php endif; ?>

    <?php if (!empty($currentPhoto)): ?>
        <div class="current-image">
            <p>Ảnh hiện tại:</p>
            <img src="<?= e(upload_url('items', $currentPhoto)) ?>" alt="Ảnh đồ thất lạc hiện tại">
            <small>Không chọn ảnh mới nếu muốn giữ ảnh hiện tại.</small>
        </div>
    <?php endif; ?>

    <div class="actions">
        <button class="btn" type="submit"><?= e($submitLabel) ?></button>
        <a class="btn ghost" href="index.php">Huỷ</a>
    </div>
</form>
