<?php
require __DIR__ . '/auth.php';
if (($_SESSION['authenticated'] ?? false) === true) redirectTo('intranet.php');
$error = '';
$id = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Repeat browser checks here since a client can send a POST directly.
    $id = is_string($_POST['userid'] ?? null) ? trim($_POST['userid']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($id === '' || trim($password) === '') {
        $error = 'Enter both your user ID and password.';
    } elseif (strlen($id) > 40 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Check your user ID and password and try again.';
    } else {
        try {
            // Bind the user ID as data. Compare the supplied password to the
            // saved hash in PHP, never pass a plaintext password into SQL.
            $query = database()->prepare('SELECT employee_id, password_hash FROM employee_accounts WHERE userid = ?');
            $query->execute([$id]);
            $account = $query->fetch();
            if ($account && password_verify($password, $account['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION = ['authenticated' => true, 'employee_id' => (int)$account['employee_id']];
                redirectTo('intranet.php');
            }
            $error = 'Check your user ID and password and try again.';
        } catch (PDOException $e) {
            http_response_code(503);
            $error = 'Sign-in is unavailable. Check the local database connection and try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee login | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
  <script src="login.js" defer></script>
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php">Home</a>
      <a href="departures.php">Departures</a>
      <a href="apply.php">Pilot application</a>
      <a href="login.php" aria-current="page">Employee login</a></nav>
  </header>
  <main>
    <section class="hero crew">
      <div class="planet" aria-hidden="true"></div>
      <div class="signin">
        <small>Ares Passage / Crew access</small>
        <h1>Employee login</h1>
        <p>Sign in to view your flight briefing.</p>
        <?php if ($error !== ''): ?>
          <p class="alert" role="alert"><?= safe($error) ?></p>
        <?php endif ?>
        <!-- Preserve only the user ID when an attempt fails. -->
        <form id="login" action="login.php" method="post">
          <input type="hidden" name="token" value="<?= safe($_SESSION['token']) ?>">
          <label>User ID<input name="userid" autocomplete="username" maxlength="40" required value="<?= safe($id) ?>"></label>
          <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
          <button class="button">Sign in &nbsp; →</button>
        </form>
      </div>
    </section>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
