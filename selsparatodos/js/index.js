const card = document.getElementById('meu-card');
const textoCard = document.getElementById('texto-card');
const cardSalmao = document.getElementById('meu-card-salmao');
const textoCardSalmao = document.getElementById('texto-card-salmao');
const cardVerde = document.getElementById('meu-card-verde');
const textoCardVerde = document.getElementById('texto-card-verde');


card.addEventListener('mouseenter', function() {
  textoCard.textContent = 'Auxiliar de Veteinária \nAgente de portaria \nAuxiliar de Saúde Bucal \nAuxiliar de Veterinária';
  textoCard.classList.add('estilo-mouse-hover');
  textoCard.classList.remove('image-text');
});

card.addEventListener('mouseleave', function() {
  textoCard.textContent = 'CURSOS PROFISSIONALIZANTES DE EDUCAÇÃO A DISTÂNCIA.';
  textoCard.classList.remove('estilo-mouse-hover');
  textoCard.classList.add('image-text');
});

/* ------------------- CARD SALMÃO ---------------------- */

cardSalmao.addEventListener('mouseenter', function() {
    textoCardSalmao.textContent = 'Auxiliar de bucal \nAgente de portaria \nAuxiliar de Saúde Bucal \nAuxiliar de Veterinária';
    textoCardSalmao.classList.add('estilo-mouse-hover');
    textoCardSalmao.classList.remove('image-text');
});
  
cardSalmao.addEventListener('mouseleave', function() {
    textoCardSalmao.textContent = 'CURSO DE PRIMEIROS SOCORROS - SERVIDORES MUNICIPAIS.';
    textoCardSalmao.classList.remove('estilo-mouse-hover');
    textoCardSalmao.classList.add('image-text');
});

/* ------------------- CARD VERDE ---------------------- */


cardVerde.addEventListener('mouseenter', function() {
    textoCardVerde.textContent = 'Auxiliar de Veteinária \nAgente de portaria \nAuxiliar de Saúde Bucal \nAuxiliar de Veterinária';
    textoCardVerde.classList.add('estilo-mouse-hover');
    textoCardVerde.classList.remove('image-text');
});
  
cardVerde.addEventListener('mouseleave', function() {
    textoCardVerde.textContent = 'OFICINAS PRÁTICAS NA ÁREA DE ESTÉTICA E SAÚDE.';
    textoCardVerde.classList.remove('estilo-mouse-hover');
    textoCardVerde.classList.add('image-text');
});