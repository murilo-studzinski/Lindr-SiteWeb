document.addEventListener("DOMContentLoaded", () => {
    const linkVoltar = document.querySelector(".register-text a");
    const container = document.querySelector(".container");
  
    // Efeito de entrada ao carregar
    container.style.opacity = "0";
    container.style.transform = "translateY(20px)";
    setTimeout(() => {
      container.style.transition = "all 0.8s ease";
      container.style.opacity = "1";
      container.style.transform = "translateY(0)";
    }, 150);
  
    // Efeito de saída ao clicar em "Entrar"
    linkVoltar.addEventListener("click", (e) => {
      e.preventDefault(); // Evita trocar a página imediatamente
  
      container.style.opacity = "0";
      container.style.transform = "translateY(40px)";
  
      setTimeout(() => {
        window.location.href = "index.php"; // Agora sim troca de página bucetaa
      }, 500);
    });
  });