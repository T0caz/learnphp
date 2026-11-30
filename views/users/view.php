<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1>View User</h1>
  <dl class="row">
    <dt class="col-sm-3">ID</dt><dd class="col-sm-9"><?= e($user->id) ?></dd>
    <dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?= e($user->name) ?></dd>
    <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= e($user->email) ?></dd>
  </dl>
  <a class="btn btn-secondary" href="/admin/users">Back to Users</a>
  <a class="btn btn-warning" href="/admin/users/edit?id=<?= e($user->id) ?>">Edit</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
