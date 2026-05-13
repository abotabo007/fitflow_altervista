<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Chi Siamo';
$active    = 'chi_siamo';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section id="about">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Chi Siamo</h2>
        <p>Il team di professionisti che rende FitFlow speciale.</p>
      </div>

      <div class="row align-items-center g-5 mb-5">
        <div class="col-md-6">
          <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=700&q=80"
               alt="Studio FitFlow" style="border-radius:var(--radius); box-shadow:var(--shadow);">
        </div>
        <div class="col-md-6">
          <h3 style="color:var(--primary-color);">La Nostra Missione</h3>
          <p>FitFlow nasce dalla passione per il benessere olistico. Crediamo che yoga e meditazione siano strumenti
             potenti per trasformare la vita quotidiana, riducendo lo stress e migliorando la qualità del sonno,
             della concentrazione e delle relazioni interpersonali.</p>
          <p>Il nostro studio offre un ambiente accogliente e professionale, adatto a tutti i livelli di esperienza,
             dai principianti assoluti ai praticanti avanzati.</p>
          <a href="/fitflow_altervista/servizi.php" class="ff-btn mt-2">Esplora i Corsi</a>
        </div>
      </div>

      <!-- Istruttori -->
      <div class="text-center mb-4">
        <h3 style="color:var(--primary-color);">I Nostri Istruttori</h3>
      </div>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <div class="ff-card card text-center p-4">
            <img src="https://drive.google.com/thumbnail?id=1JexpE7nPb0aKv5dfExI1eSMaTJGqF7GV"
               alt="Spinella Cristian"
               class="rounded-circle mx-auto mb-3">
            <h5>Spinella Cristian</h5>
            <p class="text-muted small">Morning Yoga &amp; Hatha Yoga</p>
            <p class="small">10 anni di esperienza, certificato RYT-500. e tecniche di respirazione</p>
          </div>
        </div>
        <div class="col">
          <div class="ff-card card text-center p-4">
            <img src="https://drive.google.com/thumbnail?id=1LezT-3thHmllslDGMT3rj4_jLHaa2_mX"
                 alt="Matteo Versuraro" class="rounded-circle mx-auto mb-3">
            <h5>Matteo Versuraro</h5>
            <p class="text-muted small">Meditation &amp; Vinyasa Flow</p>
            <p class="small">Meditazione mindfulness e tecniche di respirazione pranayama.</p>
          </div>
        </div>
        <div class="col">
          <div class="ff-card card text-center p-4">
            <img src="https://drive.google.com/thumbnail?id=1BZc6SusOY6EcoxA9VVIC749aa557ZC6E"
                 alt="Dlia Abdessamad" class="rounded-circle mx-auto mb-3"  alt="Studio FitFlow" class="about-img">
            <h5>Dlia Abdessamad</h5>
            <p class="text-muted small">Power Yoga &amp; Yin Yoga</p>
            <p class="small">Specializzata in yoga ad alta intensità e recupero muscolare.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
