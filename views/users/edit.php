<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1>Edit User</h1>
  <form action="/admin/users/edit?id=<?= e($user->id) ?>" method="POST">
    <?php $creating = false; include __DIR__ . '/_form.php'; ?>
  </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
