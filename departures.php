<?php
// Use a fixed UTC launch and a two-week interval so refreshing the page
// never resets the countdown. No trip records need to be saved.
$first = strtotime('2026-01-02 18:00:00 UTC');
$interval = 14 * 86400;
$now = time();
$trips = max(0, floor(($now - $first) / $interval) + 1);
$next = (int) ($first + $trips * $interval);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Departures | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
  <script src="countdown.js" defer></script>
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php">Home</a>
      <a href="departures.php" aria-current="page">Departures</a>
      <a href="apply.php">Pilot application</a>
      <a href="login.php">Employee login</a></nav>
  </header>
  <main class="launch">
    <div class="planet" aria-hidden="true"></div>
    <small>Earth orbit &nbsp; → &nbsp; Mars</small>
    <h1>Next departure</h1>
    <!-- PHP supplies an absolute time, readable even without JavaScript. -->
    <time id="departure" datetime="<?= gmdate('c', $next) ?>"
          data-interval="<?= $interval ?>"><?= gmdate('D, M j, Y · H:i', $next) ?> UTC</time>
    <p id="local"></p>
    <div id="clock" role="timer" aria-label="Time until departure" hidden>
      <div><strong id="days"></strong>Days</div>
      <div><strong id="hours"></strong>Hours</div>
      <div><strong id="minutes"></strong>Minutes</div>
    </div>
    <!-- Only announce changes to travel advice, avoiding minute-by-minute interruptions. -->
    <p id="advice" role="status"></p>
    <noscript>Enable JavaScript for the live countdown.</noscript>
    <p>Flights depart every other Friday at 18:00 UTC.</p>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
