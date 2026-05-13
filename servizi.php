<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Prodotti/Servizi';
$active    = 'servizi';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section id="services">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">I Nostri Corsi</h2>
        <p>Scegli il percorso più adatto alle tue esigenze.</p>
      </div>

      <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($_GET['msg']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($_GET['err']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php
        $stmt = $conn->prepare("SELECT * FROM prodotti WHERE disponibile=1 ORDER BY id");
        $stmt->execute();
        $prodotti = $stmt->get_result();
        while ($p = $prodotti->fetch_assoc()):
        ?>
        <div class="col">
          <div class="ff-card card h-100">
            <img src="<?= htmlspecialchars($p['immagine_url']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($p['nome']) ?></h5>
              <p class="text-muted small mb-1">👤 <?= htmlspecialchars($p['istruttore']) ?></p>
              <p class="text-muted small mb-2">🕐 <?= htmlspecialchars($p['orari']) ?></p>
              <p class="flex-grow-1"><?= htmlspecialchars($p['descrizione']) ?></p>
              <span class="intensity <?= $p['intensita'] ?>">Intensità: <?= ucfirst($p['intensita']) ?></span>
              <div class="ff-price mt-2">€ <?= number_format($p['prezzo'], 2, ',', '.') ?></div>
              <div class="mt-3 d-flex gap-2">
                <!-- Aggiungi al carrello -->
                <form method="POST" action="/fitflow_altervista/carrello.php">
                  <input type="hidden" name="action"     value="add">
                  <input type="hidden" name="prodotto_id" value="<?= $p['id'] ?>">
                  <button type="submit" class="ff-btn">🛒 Carrello</button>
                </form>
                <!-- Acquisto diretto -->
                <form method="POST" action="/fitflow_altervista/acquisto.php">
                  <input type="hidden" name="prodotto_id" value="<?= $p['id'] ?>">
                  <button type="submit" class="ff-btn-accent ff-btn">Acquista</button>
                </form>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
