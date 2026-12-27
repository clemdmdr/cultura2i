

function scrollCarrousel(btn, direction){
    const liste = btn.parentElement.querySelector('.liste-cards');
    liste.scrollBy({ left: direction*600, behavior: 'smooth' });
}