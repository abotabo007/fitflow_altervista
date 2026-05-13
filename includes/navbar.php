<?php
// includes/navbar.php
// Requires: $conn, session started, auth.php included
$active = $active ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-light ff-navbar fixed-top">
  <div class="container">
    <a class="navbar-brand ff-logo" href="/fitflow_altervista/index.php">🌿 FitFlow</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarMain" aria-controls="navbarMain"
            aria-expanded="false" aria-label="Apri menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= $active==='home'?'active':'' ?>" href="/fitflow_altervista/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='chi_siamo'?'active':'' ?>" href="/fitflow_altervista/chi_siamo.php">Chi Siamo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='servizi'?'active':'' ?>" href="/fitflow_altervista/servizi.php">Prodotti/Servizi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='contatti'?'active':'' ?>" href="/fitflow_altervista/contatti.php">Contatti</a>
        </li>
         

        <?php if (isLoggedIn()): ?>
          <!-- Carrello badge -->
          <?php $cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'qty')); ?>
          <li class="nav-item">
            <a class="nav-link position-relative <?= $active==='carrello'?'active':'' ?>" href="/fitflow_altervista/carrello.php">
              🛒 Carrello
              <?php if ($cartCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill ff-badge">
                  <?= $cartCount ?>
                </span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $active==='area_riservata'?'active':'' ?>" href="/fitflow_altervista/area_riservata.php">
               👤 <?= htmlspecialchars($_SESSION['nome'] ?? 'Profilo') ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="btn ff-btn-outline ms-lg-2" href="/fitflow_altervista/logout.php">Esci</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="btn ff-btn ms-lg-2" href="/fitflow_altervista/login.php">Accedi</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
