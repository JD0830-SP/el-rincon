function responsiveMenu() {
    const nav = document.getElementById("nav");
    nav.classList.toggle("responsive");
}

function seleccionar(link) {
    const links = document.querySelectorAll('#links a');
    links.forEach(a => a.classList.remove('seleccionado'));
    link.classList.add('seleccionado');

    document.getElementById("nav").classList.remove("responsive");
}
