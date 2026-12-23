<?php
/** Helper form dan validasi manajemen akun oleh admin. */

function taskflow_validate_admin_user_profile(PDO $pdo, int $excludeUserId = 0): array
{
    $values = [
        'name' => input('name'),
        'email' => input('email'),
    ];
    $errors = [];
    $name = validate_name($values['name']);
    $email = validate_email($values['email']);

    if (!$name['valid']) {
        $errors['name'] = $name['error'];
    }
    if (!$email['valid']) {
        $errors['email'] = $email['error'];
    } else {
        $duplicate = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email AND id <> :exclude_id LIMIT 1'
        );
        $duplicate->execute([
            'email' => $email['value'],
            'exclude_id' => $excludeUserId,
        ]);
        if ($duplicate->fetch()) {
            $errors['email'] = 'Email tersebut sudah digunakan oleh akun lain.';
        }
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'data' => [
            'name' => $name['value'],
            'email' => $email['value'],
        ],
    ];
}

/** @return array<string, string> */
function taskflow_validate_temporary_password(string $password, string $confirmation): array
{
    $errors = [];
    $validation = validate_password($password);

    if (!$validation['valid']) {
        $errors['password'] = $validation['error'];
    }
    if ($confirmation === '') {
        $errors['password_confirmation'] = 'Konfirmasi password wajib diisi.';
    } elseif ($password !== $confirmation) {
        $errors['password_confirmation'] = 'Konfirmasi password tidak sama.';
    }

    return $errors;
}

function taskflow_is_duplicate_email_error(PDOException $exception): bool
{
    return ($exception->errorInfo[0] ?? null) === '23000'
        && (int) ($exception->errorInfo[1] ?? 0) === 1062;
}

function taskflow_admin_users_list_url(string $search = '', string $status = '', int $page = 1): string
{
    $params = array_filter([
        'q' => $search,
        'status' => $status,
        'page' => $page > 1 ? $page : null,
    ], static fn($value): bool => $value !== null && $value !== '');

    $url = base_url('admin/users/index.php');
    return $params === [] ? $url : $url . '?' . http_build_query($params);
}

function taskflow_render_admin_user_profile_fields(array $values, array $errors): void
{
    ?>
    <div class="form-group">
        <label for="managed-user-name">Nama</label>
        <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
               id="managed-user-name" name="name" type="text" maxlength="100"
               value="<?= e($values['name']) ?>" autocomplete="name" required
               <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="managed-user-name-error"' : '' ?>>
        <?php if (isset($errors['name'])): ?><p class="form-error" id="managed-user-name-error"><?= e($errors['name']) ?></p><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="managed-user-email">Email</label>
        <input class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>"
               id="managed-user-email" name="email" type="email" maxlength="190"
               value="<?= e($values['email']) ?>" autocomplete="email" required
               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="managed-user-email-error"' : '' ?>>
        <?php if (isset($errors['email'])): ?><p class="form-error" id="managed-user-email-error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>
    <?php
}

function taskflow_render_temporary_password_fields(array $errors): void
{
    ?>
    <div class="form-group">
        <label for="temporary-password">Password sementara</label>
        <input class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>"
               id="temporary-password" name="password" type="password" minlength="10"
               autocomplete="new-password" required
               <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="temporary-password-hint temporary-password-error"' : 'aria-describedby="temporary-password-hint"' ?>>
        <p class="form-hint" id="temporary-password-hint">Minimal 10 karakter. Pengguna wajib menggantinya setelah login.</p>
        <?php if (isset($errors['password'])): ?><p class="form-error" id="temporary-password-error"><?= e($errors['password']) ?></p><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="temporary-password-confirmation">Konfirmasi password sementara</label>
        <input class="form-control<?= isset($errors['password_confirmation']) ? ' is-invalid' : '' ?>"
               id="temporary-password-confirmation" name="password_confirmation" type="password"
               autocomplete="new-password" required
               <?= isset($errors['password_confirmation']) ? 'aria-invalid="true" aria-describedby="temporary-password-confirmation-error"' : '' ?>>
        <?php if (isset($errors['password_confirmation'])): ?><p class="form-error" id="temporary-password-confirmation-error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>
    </div>
    <?php
}

