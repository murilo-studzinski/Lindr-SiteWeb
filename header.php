<?php
// header.php - layout header/navigation
// Include this at the top of pages (inside <body>)
?>
<header class="site-header">
  <div class="container header-inner">
    <div class="brand">
      <a href="panel_usuario.php" class="brand-link">🏳️‍🌈 <span class="brand-name">Lindr</span></a>
    </div>

    <nav class="site-nav">
      <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
      <?php if (isset($_SESSION['usuario_id'])): ?>
        <a href="explorar.php" class="nav-link">Explorar</a>
        <a href="matches.php" class="nav-link">Matches</a>
        <a href="chat.php" class="nav-link">Conversas</a>
        <a href="perfil.php" class="nav-link">Meu Perfil</a>
        <a href="logout.php" class="nav-link btn-ghost">Sair</a>
      <?php else: ?>
        <a href="login.php" class="nav-link">Entrar</a>
        <a href="cadastro.php" class="nav-link btn-primary">Cadastre-se</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
