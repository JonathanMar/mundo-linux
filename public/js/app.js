const botao = document.querySelector('.menu-botao');
const menu = document.querySelector('#menu');

botao.addEventListener('click', () => {
  const aberto = menu.classList.toggle('aberto');
  botao.setAttribute('aria-expanded', String(aberto));
});

document.addEventListener('submit', (evento) => {
  const pergunta = evento.target.dataset.confirmar;
  if (pergunta && !window.confirm(pergunta)) {
    evento.preventDefault();
  }
});
