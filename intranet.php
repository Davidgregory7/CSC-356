<?php
require __DIR__ . '/auth.php';
// Check authorization before rendering anything, including direct URL visits.
if (($_SESSION['authenticated'] ?? false) !== true || empty($_SESSION['employee_id'])) {
    redirectTo('login.php');
}
try {
    $db = database();
    // Recheck that the employee still has a login on every page load.
    $profile = $db->prepare('SELECT first_name, last_name, job_title FROM Employees
                             JOIN employee_accounts USING (employee_id) WHERE employee_id = ?');
    $profile->execute([$_SESSION['employee_id']]);
    $employee = $profile->fetch();
    if (!$employee) {
        $_SESSION = [];
        redirectTo('login.php');
    }
    // UTC matches the original tour data. Never label an old flight as upcoming.
    $flights = $db->prepare('SELECT tour_name, departure_utc, craft_name, passenger_capacity, port_name
                             FROM Tours JOIN Spacecraft USING (spacecraft_id)
                             JOIN Spaceports USING (spaceport_id)
                             WHERE departure_utc > ? ORDER BY departure_utc LIMIT 1');
    $flights->execute([gmdate('Y-m-d H:i:s')]);
    $flight = $flights->fetch();
} catch (PDOException $e) {
    http_response_code(503);
    exit('Crew data unavailable. Please try again later.');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Crew briefing | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php">Home</a>
      <a href="departures.php">Departures</a>
      <a href="apply.php">Pilot application</a>
      <a href="intranet.php" aria-current="page">Crew briefing</a></nav>
  </header>
  <main>
    <section class="briefing">
      <div class="identity">
        <small><?= safe($employee['job_title']) ?> / <?= safe($employee['first_name'].' '.$employee['last_name']) ?></small>
        <form method="post" action="logout.php">
          <input type="hidden" name="token" value="<?= safe($_SESSION['token']) ?>">
          <button>Sign out</button>
        </form>
      </div>
      <h1>Crew briefing</h1>
      <div class="duty">
        <article>
          <small>Next scheduled tour</small>
          <?php if ($flight): ?>
            <h2><?= safe($flight['tour_name']) ?></h2>
            <dl>
              <dt>Departure</dt><dd><?= safe($flight['departure_utc']) ?> UTC</dd>
              <dt>Launch site</dt><dd><?= safe($flight['port_name']) ?></dd>
              <dt>Spacecraft</dt><dd><?= safe($flight['craft_name']) ?> · <?= (int)$flight['passenger_capacity'] ?> passenger seats</dd>
            </dl>
          <?php else: ?>
            <p>No upcoming tours in the flight schedule. Check with dispatch.</p>
          <?php endif ?>
        </article>
        <article>
          <small>Before boarding</small>
          <h2>Preflight checklist</h2>
          <!-- This personal checklist resets when the page reloads. -->
          <label><input type="checkbox">Confirm the crew roster with dispatch.</label>
          <label><input type="checkbox">Check cabin communications.</label>
          <label><input type="checkbox">Review the dust storm route with the pilot.</label>
          <p>Checks reset when you reload this page.</p>
        </article>
      </div>
    </section>
    <script>
      // Recheck the server session when returning through browser history.
      window.addEventListener('pageshow', event => {
          if (event.persisted) window.location.reload();
      });
    </script>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
