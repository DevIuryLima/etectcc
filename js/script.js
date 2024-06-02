const painel = document.querySelector('.painel');
const linkInsc = document.querySelector('.linkInsc');
const linkLogin = document.querySelector('.linkLogin');
const btnPopup = document.querySelector('.btnLogin-popup');
const fechar = document.querySelector('.fechar');


linkInsc.onclick = () => { 
    painel.classList.add('active');
}

linkLogin.onclick = () => {
    painel.classList.remove('active');
}

btnPopup.onclick = () => {
    painel.classList.add('active-popup');
}

fechar.onclick = () => {
    painel.classList.remove('active-popup');
    painel.classList.remove('active');
}

