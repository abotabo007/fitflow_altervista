<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();

// Struttura sessione carrello: $_SESSION['cart'] = [ prodotto_id => ['qty'=>N] ]
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action     = $_POST['action']      ?? $_GET['action']      ?? '';
$prodottoId = (int)($_POST['prodotto_id'] ?? $_GET['id'] ?? 0);

if ($action === 'add' && $prodottoId > 0) {
    // Verifica esistenza prodotto
    $stmt = $conn->prepare("SELECT id FROM prodotti WHERE id=? AND disponibile=1");
    $stmt->bind_param('i', $prodottoId);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        if (isset($_SESSION['cart'][$prodottoId])) {
            $_SESSION['cart'][$prodottoId]['qty']++;
        } else {
            $_SESSION['cart'][$prodottoId] = ['qty' => 1];
        }
        header('Location: ' . BASE_URL . '/fitflow_altervista/carrello.php?msg=Prodotto+aggiunto+al+carrello');
        exit;
    }
    $stmt->close();
    header('Location: ' . BASE_URL . '/fitflow_altervista/servizi.php?err=Prodotto+non+disponibile');
    exit;
}

if ($action === 'remove' && $prodottoId > 0) {
    unset($_SESSION['cart'][$prodottoId]);
    header('Location: ' . BASE_URL . '/fitflow_altervista/carrello.php');
    exit;
}

if ($action === 'update' && $prodottoId > 0) {
    $qty = (int)($_POST['qty'] ?? 1);
    if ($qty <= 0) {
        unset($_SESSION['cart'][$prodottoId]);
    } else {
        $_SESSION['cart'][$prodottoId]['qty'] = $qty;
    }
    header('Location: ' . BASE_URL . '/fitflow_altervista/carrello.php');
    exit;
}

if ($action === 'checkout' && !empty($_SESSION['cart'])) {
    $conn->begin_transaction();
    try {
        $userId    = $_SESSION['utente_id'];
        $rimossi   = [];
        $acquistati = [];

        foreach ($_SESSION['cart'] as $pid => $item) {
            // Verifica disponibilità
            $stmt = $conn->prepare("SELECT id, nome FROM prodotti WHERE id=? AND disponibile=1");
            $stmt->bind_param('i', $pid);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                // Inserisci acquisto
                $stmt2 = $conn->prepare("INSERT INTO acquisti (utente_id, prodotto_id, quantita) VALUES (?,?,?)");
                $stmt2->bind_param('iii', $userId, $pid, $item['qty']);
                $stmt2->execute();
                $acquistati[] = $row['nome'];
                $stmt2->close();
            } else {
                $rimossi[] = $pid;
            }
            $stmt->close();
        }

        if (!empty($rimossi)) {
            foreach ($rimossi as $pid) unset($_SESSION['cart'][$pid]);
            $conn->rollback();
            $msg = urlencode('Alcuni prodotti non erano più disponibili e sono stati rimossi dal carrello. Riprova l\'acquisto.');
            header('Location: ' . BASE_URL . "/fitflow_altervista/carrello.php?err=$msg");
            exit;
        }

        $conn->commit();
        $_SESSION['cart'] = [];
        header('Location: ' . BASE_URL . '/fitflow_altervista/area_riservata.php?msg=Acquisto+completato');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        header('Location: ' . BASE_URL . '/fitflow_altervista/carrello.php?err=Errore+durante+il+checkout');
        exit;
    }
}

// Carica prodotti dal carrello
$cartItems = [];
$totale    = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $res = $conn->query("SELECT * FROM prodotti WHERE id IN ($ids)");
    while ($p = $res->fetch_assoc()) {
        $qty = $_SESSION['cart'][$p['id']]['qty'];
        $cartItems[] = array_merge($p, ['qty' => $qty]);
        $totale += $p['prezzo'] * $qty;
    }
}

$pageTitle = 'Carrello';
$active    = 'carrello';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section>
    <div class="container">
      <h2 class="section-title mb-4">🛒 Il Mio Carrello</h2>

      <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err']) ?></div>
      <?php endif; ?>

      <?php if (empty($cartItems)): ?>
        <div class="alert alert-fitflow">
          Il carrello è vuoto. <a href="/fitflow_altervista/servizi.php">Sfoglia i corsi →</a>
        </div>
      <?php else: ?>
        <div class="row">
          <div class="col-lg-8">
            <?php foreach ($cartItems as $item): ?>
            <div class="ff-card card mb-3">
              <div class="card-body d-flex align-items-center gap-3">
                <img src="<?= htmlspecialchars($item['immagine_url']) ?>"
                     class="cart-item-img" alt="<?= htmlspecialchars($item['nome']) ?>">
                <div class="flex-grow-1">
                  <h6 class="mb-0"><?= htmlspecialchars($item['nome']) ?></h6>
                  <span class="small text-muted"><?= htmlspecialchars($item['istruttore']) ?></span>
                  <div class="ff-price">€ <?= number_format($item['prezzo'], 2, ',', '.') ?></div>
                </div>
                <!-- Quantità -->
                <form method="POST" class="d-flex align-items-center gap-2">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="prodotto_id" value="<?= $item['id'] ?>">
                  <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1"
                         class="form-control" style="width:70px;" onchange="this.form.submit()">
                </form>
                <!-- Rimuovi -->
                <a href="/fitflow_altervista/carrello.php?action=remove&id=<?= $item['id'] ?>"
                   class="btn btn-sm btn-outline-danger">✕</a>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <!-- Riepilogo -->
          <div class="col-lg-4">
            <div class="form-box" style="border-top:5px solid var(--primary-color);max-width:100%;">
              <h5 class="mb-3" style="color:var(--primary-color);">Riepilogo</h5>
              <table class="table table-borderless">
                <?php foreach ($cartItems as $item): ?>
                <tr>
                  <td><?= htmlspecialchars($item['nome']) ?> x<?= $item['qty'] ?></td>
                  <td class="text-end">€ <?= number_format($item['prezzo'] * $item['qty'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="fw-bold border-top">
                  <td>Totale</td>
                  <td class="text-end ff-price">€ <?= number_format($totale, 2, ',', '.') ?></td>
                </tr>
              </table>
              <form method="POST">
                <input type="hidden" name="action" value="checkout">
                <button type="submit" class="ff-btn ff-btn-accent w-100">Acquista Ora</button>
              </form>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
