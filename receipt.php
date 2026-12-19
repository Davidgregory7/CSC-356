<?php
// Direct visits have no answers to display. Avoid caching submitted details.
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: apply.php');
    exit;
}
$labels = ['pilot'=>'Full name', 'email'=>'Email address', 'hours'=>'Flight hours',
           'missions'=>'Space missions', 'phase'=>'Flight phase', 'message'=>'Passenger announcement'];
// Accept only expected text fields. Reject arrays and trim surrounding spaces.
$answers = [];
foreach ($labels as $key => $label) {
    $raw = $_POST[$key] ?? '';
    $answers[$key] = is_string($raw) ? trim($raw) : '';
}
// Check the ranges again because requests can bypass the browser.
function wholeNumber($value, $maximum) {
    return preg_match('/^[0-9]+$/D', $value) && (float)$value <= $maximum;
}
// Count Unicode characters and normalize browser line endings.
$answers['message'] = str_replace("\r\n", "\n", $answers['message']);
$valid = preg_match('/^.{1,80}$/uD', $answers['pilot'])
    && filter_var($answers['email'], FILTER_VALIDATE_EMAIL)
    && wholeNumber($answers['hours'], 200000)
    && wholeNumber($answers['missions'], 10000)
    && in_array($answers['phase'], ['Earth departure','Mars flyover','Earth reentry'], true)
    && preg_match('/^.{20,500}$/usD', $answers['message']);
if (!$valid) {
    http_response_code(422);
}
// Render submitted markup as text, even in the greeting.
function escape($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Application summary | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php">Home</a>
      <a href="departures.php">Departures</a>
      <a href="apply.php">Pilot application</a>
      <a href="login.php">Employee login</a></nav>
  </header>
  <main>
    <section class="panel">
      <small>Flight crew / Summary</small>
      <?php if ($valid): ?>
        <h1>Application received</h1>
        <p>Thanks, <?= escape($answers['pilot']) ?>. This demo displays your answers once without saving them.</p>
        <dl>
          <?php foreach ($labels as $key => $label): ?>
            <dt><?= $label ?></dt>
            <dd><?= escape($answers[$key]) ?></dd>
          <?php endforeach ?>
        </dl>
        <a class="button" href="index.php">Back home</a>
      <?php else: ?>
        <h1>Check your answers</h1>
        <p>Use your browser’s Back button to review the form. Check the email, whole numbers, flight phase and message length.</p>
        <a href="apply.php">Start again</a>
      <?php endif ?>
    </section>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
