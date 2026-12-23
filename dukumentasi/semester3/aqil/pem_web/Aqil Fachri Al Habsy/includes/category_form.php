<?php
/** Form kategori bersama untuk pembuatan dan pengubahan. */

function taskflow_render_category_form(
    string $action,
    string $name,
    string $color,
    string $submitLabel,
    array $errors = []
): void {
    ?>
    <?php if (isset($errors['general'])): ?>
        <p class="form-error" role="alert"><?= e($errors['general']) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="category-name">Nama kategori</label>
            <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
                   id="category-name" name="name" type="text" maxlength="80"
                   value="<?= e($name) ?>"<?= isset($errors['name']) ? ' aria-invalid="true" aria-describedby="category-name-error"' : '' ?> required>
            <?php if (isset($errors['name'])): ?>
                <p class="form-error" id="category-name-error"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="category-color">Warna kategori</label>
            <input class="form-control category-color-control<?= isset($errors['color']) ? ' is-invalid' : '' ?>"
                   id="category-color" name="color" type="color" value="<?= e($color) ?>"
                   aria-describedby="category-color-hint<?= isset($errors['color']) ? ' category-color-error' : '' ?>"<?= isset($errors['color']) ? ' aria-invalid="true"' : '' ?> required>
            <p class="form-hint" id="category-color-hint">Pilih warna penanda kategori.</p>
            <?php if (isset($errors['color'])): ?>
                <p class="form-error" id="category-color-error"><?= e($errors['color']) ?></p>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(base_url('categories/index.php')) ?>">Batal</a>
            <button class="btn btn-primary" type="submit"><?= e($submitLabel) ?></button>
        </div>
    </form>
    <?php
}

function taskflow_is_duplicate_category_error(PDOException $e): bool
{
    return $e->getCode() === '23000' || (int) ($e->errorInfo[1] ?? 0) === 1062;
}
