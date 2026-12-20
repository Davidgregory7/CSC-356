<?php
// Use a fixed UTC launch and a two-week interval so refreshing the page
// never resets the countdown. No trip records need to be saved.
$first = strtotime('2026-01-02 18:00:00 UTC');
$interval = 14 * 86400;
$now = time();
$trips = max(0, floor(($now - $first) / $interval) + 1);
$next = (int) ($first + $trips * $interval);

// Keep the catalog usable when running the public site without MySQL.
// Each row lists the tour, UTC departure, spacecraft and launch site.
$tours = [
    ['Valles Marineris Flyover', '2027-01-01 18:00:00', 'Stargazer', 'Pacific Gateway'],
    ['Olympus Mons Summit View', '2027-01-15 18:00:00', 'Red Falcon', 'Gulf Starport'],
    ['Gale Crater Expedition', '2027-01-29 18:00:00', 'Solstice', 'Atlantic Terminal'],
    ['Phobos Moon Pass', '2027-02-12 18:00:00', 'Horizon', 'Aurora Station'],
    ['Martian Polar Ice Tour', '2027-02-26 18:00:00', 'Odyssey', 'Desert Launch Center']
];
$sample = true;
if (getenv('ARES_DB_USER') && is_file(__DIR__ . '/database.php')) {
    require_once __DIR__ . '/database.php';
    try {
        // Use the existing read-only connection and match each tour to its ship and port.
        $tours = database()->query('SELECT tour_name, departure_utc, craft_name, port_name
            FROM Tours JOIN Spacecraft USING (spacecraft_id)
            JOIN Spaceports USING (spaceport_id) ORDER BY departure_utc')->fetchAll(PDO::FETCH_NUM);
        $sample = false;
    } catch (PDOException $error) {
        // Keep the labeled preview visible without exposing database details.
    }
}
// List each spaceport once, even when several flights depart from the same site.
$ports = array_unique(array_column($tours, 3));
sort($ports);
function displayText(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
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
  <main>
  <section class="launch">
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
  </section>
  <section id="tours" class="catalog" aria-labelledby="tour-title">
    <div class="catalog-bar">
      <div>
        <small><?= $sample ? 'Sample schedule' : 'MySQL schedule' ?> / UTC</small>
        <h2 id="tour-title">Mars tours</h2>
      </div>
      <!-- Keep the full schedule readable if JavaScript is disabled. -->
      <label id="port-picker" hidden>Launch site
        <select id="port" aria-controls="tour-list">
          <option value="">All spaceports</option>
          <?php foreach ($ports as $port): ?>
            <option value="<?= displayText($port) ?>"><?= displayText($port) ?></option>
          <?php endforeach ?>
        </select>
      </label>
    </div>
    <p>Filter by launch site and select a flight to estimate your group fare.</p>
    <p id="result-count" role="status"><?= count($tours) ?> tours</p>
    <div id="tour-list">
      <?php foreach ($tours as [$name, $date, $ship, $port]): ?>
        <article class="flight" data-port="<?= displayText($port) ?>">
          <h3><?= displayText($name) ?></h3>
          <div><small>Departure</small><?= gmdate('M j, Y · H:i', strtotime($date . ' UTC')) ?></div>
          <div><small>Spacecraft</small><?= displayText($ship) ?></div>
          <div><small>Launch site</small><?= displayText($port) ?></div>
          <!-- Keep the displayed date and the itinerary tied to this same row. -->
          <button class="plan" type="button" hidden data-utc="<?= gmdate('c', strtotime($date . ' UTC')) ?>"
                  data-ship="<?= displayText($ship) ?>" aria-label="Plan <?= displayText($name) ?>">Plan trip →</button>
        </article>
      <?php endforeach ?>
    </div>
  </section>
  <!-- Native dialog handles keyboard focus and the Escape key. -->
  <dialog id="planner" aria-labelledby="trip-title">
    <button type="button" id="close-trip" aria-label="Close planner">×</button>
    <small><?= $sample ? 'Sample itinerary' : 'Trip planner' ?> / USD</small>
    <h2 id="trip-title"></h2>
    <p id="journey"></p>
    <div class="choices">
      <label>Travelers<select id="people"></select></label>
      <label>Cabin<select id="cabin"></select></label>
    </div>
    <div class="quote" aria-live="polite">
      <span id="calculation"></span>
      <strong id="total"></strong>
    </div>
    <p id="notice"></p>
    <a class="button" id="save-trip" download="Ares-itinerary.txt">Download itinerary</a>
  </dialog>
  <!-- JSON keeps classroom prices separate from the flight schedule.
       Escape markup characters before embedding data in the HTML document. -->
  <script id="prices" type="application/json"><?= json_encode(
      json_decode(file_get_contents(__DIR__ . '/fares.json'), true, 512, JSON_THROW_ON_ERROR),
      JSON_HEX_TAG | JSON_THROW_ON_ERROR
  ) ?></script>
  <script src="planner.js" defer></script>
  </main>
  <!-- Load a local copy of jQuery so filtering also works offline. -->
  <script src="jquery-3.7.1.min.js"></script>
  <script>
    jQuery(function ($) { // Wait until the document is ready and use $ as the jQuery shortcut.
        const $port = $('#port'); // Find the launch site dropdown by its unique ID.
        const $flights = $('#tour-list .flight'); // Keep a reference to all tour rows, including hidden ones.
        $port.on('change', function () { // Run the filter each time the visitor chooses a spaceport.
            const selected = $(this).val(); // Read the chosen port, or an empty string for all ports.
            let count = 0; // Start a new count for this selection.
            $flights.each(function () { // Visit each tour independently, leaving the countdown alone.
                const $row = $(this); // Wrap the current article so we can use jQuery methods on it.
                const match = selected === '' || $row.attr('data-port') === selected; // Compare the exact port names.
                $row.toggle(match); // Show matching tours and hide all other rows.
                if (match) count++; // Count only the rows that passed the filter.
            }); // Finish checking every flight before updating the result summary.
            $('#result-count').text(count === 1 ? '1 tour' : count + ' tours'); // Announce the new total as plain text.
        }); // Finish registering the dropdown handler.
        $port.trigger('change'); // Apply any selection restored by the browser on page load.
        $('#port-picker').prop('hidden', $flights.length === 0); // Reveal the control only when tours exist.
    }); // End the document-ready callback.
  </script>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
