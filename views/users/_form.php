<input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
<?php foreach (['name' => 'Name', 'email' => 'Email'] as $field => $label): ?>
  <div class="mb-3">
    <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
    <input class="form-control <?= isset($errors[$field]) ? 'is-invalid' : '' ?>" id="<?= $field ?>"
      name="<?= $field ?>" type="<?= $field === 'email' ? 'email' : 'text' ?>" required maxlength="255"
      value="<?= e($old[$field] ?? ($user->$field ?? '')) ?>" autocomplete="<?= $field ?>">
    <?php if (isset($errors[$field])): ?><div class="invalid-feedback"><?= e($errors[$field]) ?></div><?php endif ?>
  </div>
<?php endforeach ?>
<div class="mb-3">
  <label class="form-label" for="password">Password</label>
  <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password"
    type="password" minlength="8" autocomplete="new-password" <?= $creating ? 'required' : '' ?>>
  <?php if (!$creating): ?><div class="form-text">Leave blank to keep the current password.</div><?php endif ?>
  <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif ?>
</div>
<div class="mb-3">
  <label class="form-label" for="password_confirmation">Confirm Password</label>
  <input class="form-control" type="password" id="password_confirmation" name="password_confirmation"
    autocomplete="new-password" <?= $creating ? 'required' : '' ?>>
</div>
<button class="btn btn-primary" type="submit"><?= $creating ? 'Create User' : 'Save Changes' ?></button>
<a class="btn btn-secondary" href="/admin/users">Cancel</a>
