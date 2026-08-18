<?php
// Simple state for showing a success/error message after form submit
// (process.php redirects back here with ?sent=1 or ?sent=0)
$sent = isset($_GET['sent']) ? $_GET['sent'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quire — Letterpress Stationery, Set by Hand</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Spectral:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="grain"></div>

<header class="site-header">
  <div class="wrap header-row">
    <a href="#top" class="brand">Quire</a>
    <nav class="nav">
      <a href="#process">Process</a>
      <a href="#work">Work</a>
      <a href="#order">Order</a>
    </nav>
  </div>
</header>

<main id="top">

  <!-- HERO -->
  <section class="hero">
    <div class="wrap hero-grid">
      <div class="hero-copy">
        <p class="eyebrow">Est. by hand, one plate at a time</p>
        <h1 class="deboss">Words worth<br>pressing into<br>paper.</h1>
        <p class="lede">Quire is a two-person letterpress studio. We set every line of type by hand and run it through a century-old iron press — for wedding suites, business cards, and the odd love letter that deserves more than a laser printer.</p>
        <div class="hero-actions">
          <a href="#order" class="btn btn-primary">Start an order</a>
          <a href="#work" class="btn btn-ghost">See the work</a>
        </div>
      </div>

      <div class="seal" aria-hidden="true">
        <svg viewBox="0 0 200 200" class="seal-svg">
          <circle cx="100" cy="100" r="96" class="seal-ring"></circle>
          <circle cx="100" cy="100" r="80" class="seal-ring seal-ring--inner"></circle>
          <path id="sealCirclePath" d="M 100,100 m -62,0 a 62,62 0 1,1 124,0 a 62,62 0 1,1 -124,0" fill="none"></path>
          <text class="seal-text">
            <textPath href="#sealCirclePath" startOffset="0%">SET BY HAND · PRINTED SLOW · PAPER OVER PIXELS ·</textPath>
          </text>
          <text x="100" y="107" text-anchor="middle" class="seal-center">No. 04</text>
        </svg>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section id="process" class="process">
    <div class="wrap">
      <p class="eyebrow eyebrow--dark">How a plate gets made</p>
      <div class="process-grid">
        <div class="step">
          <span class="step-mark">I</span>
          <h3>You send the words</h3>
          <p>A rough draft, a date, a name — whatever you've got. No need for finished artwork; that's our job.</p>
        </div>
        <div class="step">
          <span class="step-mark">II</span>
          <h3>We set the type</h3>
          <p>We proof a layout in metal or polymer type, sized to the press bed, and send you a scan to approve.</p>
        </div>
        <div class="step">
          <span class="step-mark">III</span>
          <h3>The press runs</h3>
          <p>Each sheet is fed and pulled by hand, one color at a time, until the ink sits right in the paper.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- WORK -->
  <section id="work" class="work">
    <div class="wrap">
      <p class="eyebrow">A few plates from the drawer</p>
      <div class="work-grid">
        <article class="card">
          <div class="card-swatch card-swatch--a">
            <span class="card-sample">Eleanor &amp; Jai</span>
          </div>
          <h3>Wedding Suite</h3>
          <p>Two-color invitation on cotton stock, foil-stamped envelope liner.</p>
        </article>
        <article class="card">
          <div class="card-swatch card-swatch--b">
            <span class="card-sample">M. Okafor</span>
          </div>
          <h3>Business Cards</h3>
          <p>Single-hit deboss on 220lb cotton, edge-painted in walnut ink.</p>
        </article>
        <article class="card">
          <div class="card-swatch card-swatch--c">
            <span class="card-sample">Thank You</span>
          </div>
          <h3>Correspondence Cards</h3>
          <p>A set of ten, one plate, run in an afternoon on the Vandercook.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ORDER / CONTACT FORM (PHP) -->
  <section id="order" class="order">
    <div class="wrap order-grid">
      <div class="order-copy">
        <p class="eyebrow eyebrow--dark">Start an order</p>
        <h2 class="deboss deboss--sm">Tell us what<br>you're printing.</h2>
        <p class="lede lede--dark">Studio hours run Tuesday–Friday. Most jobs take two to three weeks from proof approval to your mailbox.</p>
      </div>

      <div class="order-form-wrap">
        <?php if ($sent === '1'): ?>
          <div class="notice notice--success">
            Got it — thank you. We read every note by hand, so give us a couple of days to write back.
          </div>
        <?php elseif ($sent === '0'): ?>
          <div class="notice notice--error">
            Something didn't send. Mind trying again, or emailing us directly at <strong>hello@quirepress.example</strong>?
          </div>
        <?php endif; ?>

        <form action="process.php" method="POST" class="order-form" novalidate>
          <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required autocomplete="name">
          </div>
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autocomplete="email">
          </div>
          <div class="field">
            <label for="project">What are you printing?</label>
            <select id="project" name="project" required>
              <option value="" disabled selected>Choose one</option>
              <option value="wedding">Wedding suite</option>
              <option value="business">Business cards</option>
              <option value="correspondence">Correspondence cards</option>
              <option value="other">Something else</option>
            </select>
          </div>
          <div class="field">
            <label for="message">Details</label>
            <textarea id="message" name="message" rows="4" required></textarea>
          </div>
          <!-- honeypot field to deter simple bots -->
          <input type="text" name="company" class="hp" tabindex="-1" autocomplete="off">
          <button type="submit" class="btn btn-primary btn-block">Send to the studio</button>
        </form>
      </div>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="wrap footer-row">
    <span>Quire Press · Est. 2016</span>
    <span>hello@quirepress.example</span>
  </div>
</footer>

</body>
</html>