<?php
// userView.php — presentation layer
include_once __DIR__ . '/userModel.php';

$pageTitle = "User Directory";
include __DIR__ . '/header.php';

$rows = getAllUsers($pdo);
?>

<section aria-labelledby="table-heading">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 id="table-heading" class="h4 mb-0">Users</h2>
    <span class="text-muted small">Showing data from MySQL (PDO)</span>
  </div>

  <?php if ($rows): ?>
    <div class="table-responsive shadow-sm">
      <table class="table table-striped table-hover align-middle mb-0">
        <caption class="text-muted">User directory pulled from the database.</caption>
        <thead class="table-light">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row):
          $id = htmlspecialchars($row['id']);
          $name = htmlspecialchars($row['name']);
          $email = htmlspecialchars($row['email']);
        ?>
          <tr>
            <td><?= $id ?></td>
            <td><?= $name ?></td>
            <td><a href="mailto:<?= $email ?>"><?= $email ?></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info" role="alert">
      No users found. Add records in phpMyAdmin and refresh this page.
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/footer.php'; ?>

