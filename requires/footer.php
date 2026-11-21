<footer class="bg-dark text-white mt-5">
  <div class="container p-4">
    <div class="row">
      <div class="col-md-4">
        <h5>Agência de Turismo</h5>
        <p>Realizando viagens incríveis pelo Brasil com conforto e segurança</p>
      </div>
      <div class="col-md-4">
        <h5>Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php?acao=inicio" class="text-white text-decoration-none">Início</a></li>
          <li><a href="index.php?acao=pacotes" class="text-white text-decoration-none">Pacotes</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h5>Contato</h5>
        <p>Email: cefetur@gmail.com</p>
        <p>Telefone: (31) 1234567898</p>
      </div>
    </div>
  </div>
  <div class="text-center p-3 bg-secondary">
    © 2026 Agência de Turismo CEFETUR
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let temaSalvo = localStorage.getItem('tema');

if (temaSalvo === 'escuro') {
    document.body.classList.add('tema-escuro');
}

function atualizarBotaoTema() {
    let botao = document.getElementById('botao-tema');
    if (botao) {
        let escuro = document.body.classList.contains('tema-escuro');

        if (escuro) {
            botao.innerHTML = `
                <svg class="icone-tema" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"
                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                </svg>
            `;
            botao.setAttribute('aria-label', 'Usar tema claro');
        } else {
            botao.innerHTML = `
                <svg class="icone-tema" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            `;
            botao.setAttribute('aria-label', 'Usar tema escuro');
        }
    }
}

atualizarBotaoTema();

let botaoTema = document.getElementById('botao-tema');
if (botaoTema) {
    botaoTema.onclick = function () {
        document.body.classList.toggle('tema-escuro');

        if (document.body.classList.contains('tema-escuro')) {
            localStorage.setItem('tema', 'escuro');
        } else {
            localStorage.setItem('tema', 'claro');
        }

        atualizarBotaoTema();
    };
}
</script>
</body>
</html>
