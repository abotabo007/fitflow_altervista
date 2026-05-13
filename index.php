<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Home';
$active    = 'home';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>
<main>
  <!-- SLIDER BOOTSTRAP -->
  <div id="heroSlider" class="carousel slide ff-slider" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=1400&q=80" alt="Morning Yoga" class="d-block w-100">
        <div class="carousel-caption d-none d-md-block">
          <h2>Inizia la tua giornata con Yoga</h2>
          <p>Sessioni mattutine per corpo e mente.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1400&q=80" alt="Meditazione" class="d-block w-100">
        <div class="carousel-caption d-none d-md-block">
          <h2>Meditazione &amp; Relax</h2>
          <p>Riduci lo stress con la respirazione consapevole.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=1400&q=80" alt="Vinyasa Flow" class="d-block w-100">
        <div class="carousel-caption d-none d-md-block">
          <h2>Vinyasa Flow</h2>
          <p>Movimento fluido e consapevole.</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- HOME CONTENT -->
  <section id="home">
    <div class="container">
      <div class="text-center mb-4">
        <h1 class="section-title">Benvenuto in FitFlow</h1>
        <p style="font-size:1.1rem;">Il tuo rifugio quotidiano per corpo e mente.</p>
      </div>

      <article class="hero-article">
        <h2>I benefici della meditazione quotidiana</h2>
        <p><strong>Riduci lo stress scolastico e lavorativo con soli 15 minuti al giorno.</strong></p>
        <br>
        <p>Nel mondo frenetico di oggi, la nostra mente è costantemente sovraccarica. La meditazione è uno strumento scientificamente provato per abbassare lo stress.</p>
        <br>
        <p>Praticare la consapevolezza (mindfulness) aiuta a:</p>
        <ul style="padding-left:1.5rem;margin:1rem 0;">
          <li>Migliorare la concentrazione durante lo studio.</li>
          <li>Gestire l'ansia prima di esami importanti.</li>
          <li>Favorire un sonno più profondo.</li>
        </ul>
        <p>Inizia oggi il tuo percorso verso la serenità interiore con FitFlow.</p>
        <div class="mt-4">
          <a href="/fitflow_altervista/servizi.php" class="ff-btn">Scopri i nostri corsi</a>
        </div>
      </article>
    </div>
  </section>

  <!-- PREVIEW CORSI -->
  <section class="bg-alt">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-title">I Nostri Corsi</h2>
        <p>Scegli il percorso più adatto a te.</p>
      </div>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        $stmt = $conn->prepare("SELECT * FROM prodotti WHERE disponibile=1 LIMIT 3");
        $stmt->execute();
        $prodotti = $stmt->get_result();
        while ($p = $prodotti->fetch_assoc()):
        ?>
        <div class="col">
          <div class="ff-card card h-100">
            <img src="<?= htmlspecialchars($p['immagine_url']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($p['nome']) ?></h5>
              <p class="text-muted small"><?= htmlspecialchars($p['istruttore']) ?> &mdash; <?= htmlspecialchars($p['orari']) ?></p>
              <span class="intensity <?= $p['intensita'] ?>">Intensità: <?= ucfirst($p['intensita']) ?></span>
              <div class="mt-auto pt-3">
                <a href="/fitflow_altervista/servizi.php" class="ff-btn">Vedi tutti</a>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; $stmt->close(); ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
