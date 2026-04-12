<?php
include "db_conn.php";

/* =========================
   DELETE MESSAGE
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = mysqli_prepare($conn, "DELETE FROM contacters WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: admin.php");
    exit();
}

/* =========================
   FETCH MESSAGES
========================= */
$result = mysqli_query($conn, "SELECT * FROM contacters ORDER BY id DESC");
$messages = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $messages[] = $row;
    }
}

$mainTitle = "Admin Inbox";
$title = ["Inbox", "Manage your contact form submissions."];
$counter = "Total Messages";
$emptyState = ["No messages yet", "Messages will appear here when someone submits the contact form."];
$tableHeaders = ["ID", "Name", "Email", "Message", "Priority", "Delete"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($mainTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container fade-in-up">

  <!-- HEADER -->
  <div class="admin-header">
    <div>
      <h1 class="admin-title"><?= htmlspecialchars($title[0]) ?></h1>
      <p class="text-muted"><?= htmlspecialchars($title[1]) ?></p>
    </div>

    <div class="admin-count">
      📩 <?= count($messages) ?> <?= htmlspecialchars($counter) ?>
    </div>
  </div>

  <!-- TABLE -->
  <?php if (empty($messages)): ?>
    <div class="empty-state">
      <h2><?= htmlspecialchars($emptyState[0]) ?></h2>
      <p><?= htmlspecialchars($emptyState[1]) ?></p>
    </div>
  <?php else: ?>

    <div class="table-wrapper">
      <table class="admin-table">

        <thead>
          <tr>
            <th><?= htmlspecialchars($tableHeaders[0]) ?></th>
            <th><?= htmlspecialchars($tableHeaders[1]) ?></th>
            <th><?= htmlspecialchars($tableHeaders[2]) ?></th>
            <th><?= htmlspecialchars($tableHeaders[3]) ?></th>
            <th><?= htmlspecialchars($tableHeaders[4]) ?></th>
            <th><?= htmlspecialchars($tableHeaders[5]) ?></th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($messages as $row): ?>
            <tr>
              <td><?= $row['id'] ?></td>

              <td><?= htmlspecialchars($row['name']) ?></td>

              <td>
                <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="email-link">
                  <?= htmlspecialchars($row['email']) ?>
                </a>
              </td>

              <td class="message-cell">
                <?= htmlspecialchars($row['message']) ?>
              </td>

              <td>
                <input type="checkbox" name="priority[<?= $row['id'] ?>]">
              </td>

              <td>
                <a 
                  href="admin.php?delete=<?= $row['id'] ?>" 
                  class="delete-btn"
                  onclick="return confirm('Delete this message?')"
                >
                  🗑
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>

      </table>
    </div>

  <?php endif; ?>

</div>

</body>
</html>
