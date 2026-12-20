<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mars tours | Ares Passage</title>
  <link rel="stylesheet" href="main.css">
  <!-- Wait until the page is parsed before checking for a form. -->
  <script src="validation.js" defer></script>
</head>
<body>
  <!-- Keep navigation available throughout the application process. -->
  <header>
    <a class="brand" href="index.php"><i aria-hidden="true"></i>Ares Passage</a>
    <nav aria-label="Main"><a href="index.php" aria-current="page">Home</a>
      <a href="departures.php">Departures</a>
      <a href="apply.php">Pilot application</a>
      <a href="login.php">Employee login</a></nav>
  </header>
  <main>
    <!-- The decorative planet is drawn with CSS and a local texture. -->
    <section class="hero">
      <div class="planet" aria-hidden="true"></div>
      <div class="intro">
        <small>Earth orbit &nbsp; / &nbsp; Mars tours</small>
        <h1>Fly to<br><em>Mars.</em></h1>
        <p>Glide above Valles Marineris or take in the summit of Olympus Mons. Choose a launch site, compare cabin fares and take your itinerary with you.</p>
        <a class="button" href="departures.php#tours">Plan a trip &nbsp; →</a>
        <a class="secondary" href="apply.php">Apply to fly</a>
      </div>
    </section>
    <section class="route" aria-label="Tour itinerary">
      <div><small>01 / Departure</small>Earth orbit</div>
      <div><small>02 / Flyover</small>Valles Marineris</div>
      <div><small>03 / Return</small>Earth reentry</div>
    </section>
  </main>
  <footer>Ares Passage &nbsp; / &nbsp; Mars tours · Student project by David Gregory</footer>
</body>
</html>
