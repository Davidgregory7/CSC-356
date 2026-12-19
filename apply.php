<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pilot application | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php">Home</a>
      <a href="departures.php">Departures</a>
      <a href="apply.php" aria-current="page">Pilot application</a>
      <a href="login.php">Employee login</a></nav>
  </header>
  <main>
    <section class="panel">
      <small>Flight crew / Recruitment</small>
      <h1>Pilot application</h1>
      <p>All six answers are required. Use sample details for this demo. Your answers appear on the next page and are never stored by the application.</p>
      <!-- POST keeps personal answers out of the address bar. Native rules
           remain available when JavaScript is turned off. -->
      <form action="receipt.php" method="post">
        <label>Full name
          <input name="pilot" autocomplete="name" required maxlength="80">
        </label>
        <label>Email address
          <input name="email" type="email" autocomplete="email" required maxlength="254">
        </label>
        <label>Logged flight hours (whole hours)
          <input name="hours" type="number" min="0" max="200000" step="1" required>
        </label>
        <label>Completed space missions
          <input name="missions" type="number" min="0" max="10000" step="1" required>
        </label>
        <label class="wide">Which flight phase would you lead?
          <select name="phase" required>
            <option value="">Choose a phase</option>
            <option>Earth departure</option>
            <option>Mars flyover</option>
            <option>Earth reentry</option>
          </select>
        </label>
        <label class="wide">Dust obscures the canyon view. What would you tell your passengers? (20–500 characters)
          <textarea name="message" rows="4" minlength="20" maxlength="500" required></textarea>
        </label>
        <button class="button wide">Submit application &nbsp; →</button>
      </form>
    </section>
    <!-- The form exists before the script attaches its listeners. -->
    <script src="validation.js"></script>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
