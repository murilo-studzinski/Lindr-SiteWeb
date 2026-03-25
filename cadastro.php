<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lindr – Cadastro</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Raleway", sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #481085, #8c2eca);
      padding: 15px;
      min-height: 600px;
    }

    .container {
      display: flex;
      width: 100%;
      max-width: 1230px;
      height: 700px;
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
    }

    /* Lado esquerdo - formulário */
    .left-side {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #f7f8fa;
      position: relative;
      padding: 10px;
    }

    /* Lado direito - gradiente */
    .right-side {
      flex: 1;
      background: linear-gradient(120deg,
        #3b0a91 12%,
        #3b0a91 20%,
        #ff00d4 33%,
        #ff00d4 45%,
        #ff66c4 60%,
        #ff66c4 90%,
        #ff95d6 100%
      );
      background-size: cover;
      background-blend-mode: soft-light;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      position: relative;
      text-align: center;
    }

    .right-side::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 40%, rgba(255,255,255,0.15), transparent 60%),
                  radial-gradient(circle at 100% 70%, rgba(255,255,255,0.1), transparent 60%);
      mix-blend-mode: soft-light;
      opacity: 0.9;
    }

    /* Logo */
    .logo h1 {
      font-size: 4rem;
      z-index: 1;
      margin-bottom: 5px;
    }

    .logo p {
      z-index: 1;
      opacity: 0.9;
      font-size: 0.85rem;
      padding: 0 20px;
    }

    /* Container do formulário */
    .cadastro-box {
      width: 100%;
      max-width: 400px;
      padding: 5px;
    }

    h2 {
      color: #481085;
      text-align: center;
      margin-bottom: 8px;
      font-size: 1.4rem;
    }

    label {
      font-weight: 600;
      color: #1b1b1b;
      display: block;
      margin-bottom: 2px;
      font-size: 11px;
    }

    input, select {
      width: 100%;
      padding: 7px 8px;
      border: 1.5px solid #ccc;
      border-radius: 5px;
      outline: none;
      transition: 0.2s;
      font-size: 12px;
      height: 36px;
    }

    .input-group {
      margin-bottom: 5px;
    }

    input:focus, select:focus {
      border-color: #6a11cb;
      box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.1);
    }

    /* FORMULÁRIO EM DUAS COLUNAS */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
    }

    .form-full {
      grid-column: 1 / -1;
    }

    /* BOTÕES EMBAIXO */
    .buttons-container {
      display: flex;
      gap: 7px;
      margin-top: 8px;
      margin-bottom: 6px;
    }

    .btn {
      flex: 1;
      padding: 8px;
      background: linear-gradient(135deg, #481085, #8c2eca);
      border: none;
      border-radius: 5px;
      color: white;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
      text-align: center;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      height: 36px;
    }

    .btn-secondary {
      background: #f8f9fa;
      color: #481085;
      border: 1.5px solid #e0e0e0;
    }

    .btn:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .btn-secondary:hover {
      background: #e9ecef;
    }

    .register-text {
      text-align: center;
      margin-top: 6px;
      color: #555;
      font-size: 11px;
    }

    .register-text a {
      color: #6a11cb;
      text-decoration: none;
      font-weight: 600;
    }

    .error-message {
      background: #fee;
      color: #c33;
      padding: 6px;
      border-radius: 4px;
      margin-bottom: 6px;
      text-align: center;
      border: 1px solid #fcc;
      font-size: 11px;
    }

    /* Estilo para o campo de upload de arquivo */
    input[type="file"] {
      width: 100%;
      padding: 5px;
      border: 1.5px solid #ccc;
      border-radius: 5px;
      background: #f9f9f9;
      cursor: pointer;
      font-size: 12px;
      height: auto;
    }
    
    input[type="file"]::file-selector-button {
      background: linear-gradient(135deg, #481085, #8c2eca);
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 4px;
      margin-right: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
      font-size: 11px;
    }
    
    input[type="file"]::file-selector-button:hover {
      opacity: 0.9;
    }
    
    .file-info {
      display: block;
      margin-top: 1px;
      color: #666;
      font-size: 10px;
    }
    
    /* Preview da imagem */
    .image-preview {
      margin-top: 4px;
      text-align: center;
      display: none;
    }
    
    .image-preview img {
      max-width: 80px;
      max-height: 80px;
      border-radius: 6px;
      object-fit: cover;
      border: 2px solid #e0e0e0;
      display: block;
      margin: 0 auto;
    }

    /* Responsividade */
    @media (max-width: 992px) {
      .container {
        height: 520px;
        max-width: 900px;
      }
      
      .logo h1 {
        font-size: 3.5rem;
      }
    }

    @media (max-width: 768px) {
      body {
        height: auto;
        min-height: 100vh;
        padding: 10px;
        align-items: flex-start;
      }
      
      .container {
        flex-direction: column;
        height: auto;
        max-width: 500px;
        margin: 5px auto;
      }
      
      .left-side {
        order: 2;
        padding: 15px 12px;
        min-height: 400px;
      }
      
      .right-side {
        order: 1;
        padding: 25px 15px;
        min-height: 150px;
      }
      
      .logo h1 {
        font-size: 3rem;
        margin-bottom: 3px;
      }
      
      .logo p {
        font-size: 0.8rem;
      }
      
      .form-grid {
        grid-template-columns: 1fr;
        gap: 5px;
      }
      
      .buttons-container {
        flex-direction: column;
      }
      
      .image-preview img {
        max-width: 70px;
        max-height: 70px;
      }
    }

    @media (max-height: 700px) {
      body {
        padding: 10px;
      }
      
      .container {
        height: 520px;
      }
      
      .input-group {
        margin-bottom: 4px;
      }
      
      .form-grid {
        gap: 5px;
      }
      
      h2 {
        margin-bottom: 6px;
        font-size: 1.3rem;
      }
      
      input, select {
        padding: 6px 7px;
        height: 34px;
      }
      
      .btn {
        padding: 7px;
        height: 34px;
      }
    }

    @media (max-height: 600px) {
      .container {
        height: 500px;
      }
      
      .logo h1 {
        font-size: 3rem;
      }
      
      .logo p {
        font-size: 0.75rem;
      }
    }

    /* Scroll personalizado para o formulário se necessário */
    .form-scroll {
      max-height: 380px;
      overflow-y: auto;
      padding-right: 5px;
    }
    
    .form-scroll::-webkit-scrollbar {
      width: 4px;
    }
    
    .form-scroll::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 2px;
    }
    
    .form-scroll::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 2px;
    }
    
    .form-scroll::-webkit-scrollbar-thumb:hover {
      background: #a1a1a1;
    }
  </style>
</head>
<body>
  <div class="container">

    <div class="left-side">
      <div class="cadastro-box">
        <h2>Crie sua conta 💜</h2>
        
        <?php  
        if (isset($_SESSION['cadastro_erro'])) {
            echo "<div class='error-message'>".$_SESSION['cadastro_erro']."</div>";
            unset($_SESSION['cadastro_erro']);
        }
        ?>
        
        <form action="cadastro_processo.php" method="POST" enctype="multipart/form-data">
          <div class="form-grid">
            <div class="input-group">
              <label for="nome">Nome Completo</label>
              <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
            </div>

            <div class="input-group">
              <label for="email">E-mail</label>
              <input type="email" id="email" name="email" placeholder="seu@email.com" required>
            </div>

            <div class="input-group">
              <label for="cpf">CPF</label>
              <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required>
            </div>

            <div class="input-group">
              <label for="data_nascimento">Data Nasc.</label>
              <input type="date" id="data_nascimento" name="data_nascimento" required>
            </div>

            <div class="input-group">
              <label for="cep">CEP</label>
              <input type="text" id="cep" name="cep" placeholder="00000-000" required>
            </div>

            <div class="input-group">
              <label for="cidade">Cidade</label>
              <input type="text" id="cidade" name="cidade" placeholder="Sua cidade" required>
            </div>

            <div class="input-group">
              <label for="estado">Estado</label>
              <select id="estado" name="estado" required>
                <option value="">Selecione</option>
                <option value="AC">AC</option>
                <option value="AL">AL</option>
                <option value="AP">AP</option>
                <option value="AM">AM</option>
                <option value="BA">BA</option>
                <option value="CE">CE</option>
                <option value="DF">DF</option>
                <option value="ES">ES</option>
                <option value="GO">GO</option>
                <option value="MA">MA</option>
                <option value="MT">MT</option>
                <option value="MS">MS</option>
                <option value="MG">MG</option>
                <option value="PA">PA</option>
                <option value="PB">PB</option>
                <option value="PR">PR</option>
                <option value="PE">PE</option>
                <option value="PI">PI</option>
                <option value="RJ">RJ</option>
                <option value="RN">RN</option>
                <option value="RS">RS</option>
                <option value="RO">RO</option>
                <option value="RR">RR</option>
                <option value="SC">SC</option>
                <option value="SP">SP</option>
                <option value="SE">SE</option>
                <option value="TO">TO</option>
              </select>
            </div>

            <div class="input-group form-full">
              <label for="foto_perfil">Foto de Perfil (Opcional)</label>
              <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*">
              <span class="file-info">JPG, PNG (Máx. 5MB)</span>
              <div class="image-preview" id="imagePreview">
                <img src="" alt="Pré-visualização" id="previewImage">
              </div>
            </div>

            <div class="input-group form-full">
              <label for="senha">Senha</label>
              <input type="password" id="senha" name="senha" placeholder="Mínimo 6 caracteres" required>
            </div>
          </div>

          <div class="buttons-container">
            <a href="login.php" class="btn btn-secondary">Voltar</a>
            <button type="submit" class="btn">Cadastrar</button>
          </div>

          <p class="register-text">
            Já tem conta?
            <a href="login.php">Entrar</a>
          </p>
        </form>
      </div>
    </div>

    <div class="right-side">
      <div class="logo">
        <h1>Lindr</h1>
        <p>Encontros autênticos para mulheres LGBTQIA+</p>
      </div>
    </div>
  </div>

  <script>
    // Máscara para CPF
    document.getElementById('cpf').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      }
      e.target.value = value;
    });

    // Máscara para CEP
    document.getElementById('cep').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      if (value.length <= 8) {
        value = value.replace(/(\d{5})(\d)/, '$1-$2');
      }
      e.target.value = value;
    });

    // Preview da imagem
    document.getElementById('foto_perfil').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const preview = document.getElementById('previewImage');
      const previewContainer = document.getElementById('imagePreview');
      
      if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
          preview.src = e.target.result;
          previewContainer.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
        
        // Validação do tamanho do arquivo (5MB)
        if (file.size > 5 * 1024 * 1024) {
          alert('A imagem é muito grande! O tamanho máximo é 5MB.');
          this.value = '';
          previewContainer.style.display = 'none';
          preview.src = '';
        }
        
        // Validação do tipo de arquivo
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
          alert('Formato de imagem inválido! Use apenas JPG ou PNG.');
          this.value = '';
          previewContainer.style.display = 'none';
          preview.src = '';
        }
      } else {
        previewContainer.style.display = 'none';
        preview.src = '';
      }
    });

    // Efeito de entrada suave
    document.addEventListener("DOMContentLoaded", () => {
      const container = document.querySelector(".container");
      
      container.style.opacity = "0";
      container.style.transform = "translateY(15px)";
      
      setTimeout(() => {
        container.style.transition = "all 0.6s ease";
        container.style.opacity = "1";
        container.style.transform = "translateY(0)";
      }, 100);

      // Efeito de saída ao clicar em "Voltar" ou "Entrar"
      const links = document.querySelectorAll('a[href="login.php"]');
      
      links.forEach(link => {
        link.addEventListener("click", (e) => {
          e.preventDefault();
          
          container.style.opacity = "0";
          container.style.transform = "translateY(30px)";
          
          setTimeout(() => {
            window.location.href = "login.php";
          }, 400);
        });
      });
    });

    // Validação de idade mínima
    document.getElementById('data_nascimento').addEventListener('change', function() {
      const dataNascimento = new Date(this.value);
      const hoje = new Date();
      const idade = hoje.getFullYear() - dataNascimento.getFullYear();
      const mes = hoje.getMonth() - dataNascimento.getMonth();
      
      if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
        idade--;
      }
      
      if (idade < 18) {
        alert('Você deve ter pelo menos 18 anos para se cadastrar no Lindr');
        this.value = '';
      }
    });

    // Auto-fechar alertas de erro após 5 segundos
    setTimeout(() => {
      const errorMessages = document.querySelectorAll('.error-message');
      errorMessages.forEach(error => {
        error.style.transition = 'opacity 0.5s';
        error.style.opacity = '0';
        setTimeout(() => error.remove(), 500);
      });
    }, 5000);
  </script>
</body>
</html>