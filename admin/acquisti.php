<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireAdmin();

$pageTitle = 'Gestione Acquisti';
$active    = 'acquisti';

$acquisti = $conn->query(
    "SELECT a.id, a.acquistato_il, a.quantita,
            u.nome AS utente, u.email,
            p.nome AS prodotto, p.prezzo
     FROM acquisti a
     JOIN utenti u   ON a.utente_id   = u.id
     JOIN prodotti p ON a.prodotto_id = p.id
     ORDER BY a.acquistato_il DESC"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/admin_header.php';
?>

<div class="bg-white rounded-3 shadow-sm p-4">
  <h5 class="mb-3" style="color:var(--primary);">Tutti gli Acquisti</h5>
  <div class="table-responsive">
    <table class="table table-fitflow table-hover align-middle">
      <thead>
        <tr><th>#</th><th>Data</th><th>Utente</th><th>Email</th><th>Prodotto</th><th>Qty</th><th>Importo</th></tr>
      </thead>
      <tbody>
        <?php foreach ($acquisti as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= date('d/m/Y H:i', strtotime($a['acquistato_il'])) ?></td>
          <td><?= htmlspecialchars($a['utente']) ?></td>
          <td class="small text-muted"><?= htmlspecialchars($a['email']) ?></td>
          <td><?= htmlspecialchars($a['prodotto']) ?></td>
          <td><?= $a['quantita'] ?></td>
          <td>€ <?= number_format($a['prezzo'] * $a['quantita'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($acquisti)): ?>
          <tr><td colspan="7" class="text-center text-muted">Nessun acquisto.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
