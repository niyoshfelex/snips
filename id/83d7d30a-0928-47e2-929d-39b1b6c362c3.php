<?php

require_once('../_helpers/strip.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// this database contains a table with 2 rows
$db = new SQLite3('test.db');

$id = $_GET['id'];

if (strlen($id) > 0) {
  // view a particular secret
  //
  // As can be seen in the code, the overview page only selects rows
  // from the secrets table WHERE user_id = 1. However, the query
  // below does not have a similar clause OR any kind of authorization
  // check to make sure that the user is authorized to see secret.
  // This means any ID can be passed in the ?id= parameter and be
  // used to read any secret from the table.
  // Restrict retrieval to secrets owned by the authenticated user (CWE-639 IDOR).
  $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

  $stmt = $db->prepare('select * from secrets where id = :id and user_id = :user_id');
  $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
  $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
  $query = $stmt->execute();

  $found = false;
  while ($row = $query->fetchArray()) {
    $found = true;
    echo 'Secret: ' . $row['secret'];
  }

  if (!$found) {
    http_response_code(404);
    echo 'Secret not found';
  }

  echo '<br /><br /><a href="/">Go back</a>';
} else {
  // view all the user's secrets (WHERE user_id = 1)
  $query = $db->query('select * from secrets where user_id = 1');

  echo '<strong>Your secrets</strong><br /><br />';

  while ($row = $query->fetchArray()) {
    echo '<a href="/?id=' . $row['id'] . '">#' . $row['id'] . '</a><br />';
  }
