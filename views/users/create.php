<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
  <h1>New User</h1>
  <form action="/admin/users" method="POST">
    <?php $creating = true; include __DIR__ . '/_form.php'; ?>
  </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
