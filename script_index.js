document.addEventListener("DOMContentLoaded", () => {
    const container = document.querySelector(".container");
    const linkCadastro = document.querySelector(".register-text a");
  
    // Efeito de entrada ao abrir a tela de login
    container.style.opacity = "0";
    container.style.transform = "translateY(20px)";
    setTimeout(() => {
      container.style.transition = "all 0.8s ease";
      container.style.opacity = "1";
      container.style.transform = "translateY(0)";
    }, 150);
  
    // efeito de saida clicar em cadastar"
    linkCadastro.addEventListener("click", (e) => {
      e.preventDefault(); // Evita trocar a página imediatamente
  
      container.style.opacity = "0";
      container.style.transform = "translateY(-40px)";
  
      setTimeout(() => {
        window.location.href = "cadastro.php"; // Agora muda de página
      }, 500);
    });
  });
  