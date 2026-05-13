<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireAdmin();

$pageTitle = 'Dashboard';
$active    = 'dashboard';

// Statistiche
$numProdotti = $conn->query("SELECT COUNT(*) FROM prodotti")->fetch_row()[0];
$numUtenti   = $conn->query("SELECT COUNT(*) FROM utenti WHERE ruolo='utente'")->fetch_row()[0];
$numAcquisti = $conn->query("SELECT COUNT(*) FROM acquisti")->fetch_row()[0];
$incasso     = $conn->query(
    "SELECT COALESCE(SUM(p.prezzo * a.quantita),0) FROM acquisti a JOIN prodotti p ON a.prodotto_id=p.id"
)->fetch_row()[0];

// Ultimi acquisti
$ultimi = $conn->query(
    "SELECT a.acquistato_il, u.nome AS utente, p.nome AS prodotto, p.prezzo, a.quantita
     FROM acquisti a JOIN utenti u ON a.utente_id=u.id JOIN prodotti p ON a.prodotto_id=p.id
     ORDER BY a.acquistato_il DESC LIMIT 10"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/admin_header.php';
?>

<!-- Stat cards -->
<div class="row g-4 mb-5">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-num"><?= $numProdotti ?></div>
      <div class="stat-label">Prodotti / Corsi</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-num"><?= $numUtenti ?></div>
      <div class="stat-label">Utenti Registrati</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-num"><?= $numAcquisti ?></div>
      <div class="stat-label">Acquisti Totali</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-num">€ <?= number_format($incasso, 2, ',', '.') ?></div>
      <div class="stat-label">Incasso Totale</div>
    </div>
  </div>
</div>

<!-- Ultimi acquisti -->
<div class="bg-white rounded-3 shadow-sm p-4">
  <h5 class="mb-3" style="color:var(--primary);">Ultimi Acquisti</h5>
  <div class="table-responsive">
    <table class="table table-fitflow table-hover align-middle">
      <thead>
        <tr>
          <th>Data</th><th>Utente</th><th>Prodotto</th><th>Qty</th><th>Importo</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ultimi as $r): ?>
        <tr>
          <td><?= date('d/m/Y H:i', strtotime($r['acquistato_il'])) ?></td>
          <td><?= htmlspecialchars($r['utente']) ?></td>
          <td><?= htmlspecialchars($r['prodotto']) ?></td>
          <td><?= $r['quantita'] ?></td>
          <td>€ <?= number_format($r['prezzo'] * $r['quantita'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($ultimi)): ?>
          <tr><td colspan="5" class="text-center text-muted">Nessun acquisto ancora.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
