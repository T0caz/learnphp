<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1>Users</h1>
  <?php if (isset($_SESSION['status'])): ?>
    <div class="alert alert-success" role="status"><?= e($_SESSION['status']) ?></div>
    <?php unset($_SESSION['status']); ?>
  <?php endif ?>
  <a href="/admin/users/create" class="btn btn-primary mb-3">New User</a>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?= e($user->id) ?></td><td><?= e($user->name) ?></td><td><?= e($user->email) ?></td>
            <td class="d-flex gap-2">
              <a href="/admin/users/view?id=<?= e($user->id) ?>" class="btn btn-info btn-sm">View</a>
              <a href="/admin/users/edit?id=<?= e($user->id) ?>" class="btn btn-warning btn-sm">Edit</a>
              <form action="/admin/users/delete?id=<?= e($user->id) ?>" method="POST">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (!$users): ?><tr><td colspan="4">No users found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
