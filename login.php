<?php
session_start();
require 'includes/head.php';
$page_title = 'Lindr – Login';
?>
<?php include 'header.php'; ?>

<main class="container">
  <section class="auth-wrap">
    <div class="auth-left">
      <div class="panel">
        <h1 class="hero-title">Lindr</h1>
        <p class="hero-sub">Encontros autênticos para mulheres LGBTQIA+</p>
        <p class="mt-8">Conecte-se com segurança e respeito. Faça login para continuar.</p>
      </div>
    </div>

    <div class="auth-right">
      <div class="panel" style="width:100%;max-width:420px;">
        <h2 class="text-center">Entrar</h2>

        <?php if (isset($_GET['conta_excluida'])): ?>
          <div class="success text-center mt-8">Sua conta foi excluída com sucesso!</div>
        <?php endif; ?>

        <?php if (isset($erro)): ?>
          <div class="error text-center mt-8"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <form method="POST" class="form-grid mt-8">
          <div class="form-field">
            <label for="email">E-mail</label>
            <input id="email" class="input" type="email" name="email" required>
          </div>

          <div class="form-field">
            <label for="senha">Senha</label>
            <input id="senha" class="input" type="password" name="senha" required>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Entrar</button>
            <a href="cadastro.php" class="btn btn-ghost">Cadastre-se</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>
