document.querySelectorAll('.clients.splide').forEach(function(carousel) {
    const slider = new Splide(carousel, {
        type: 'loop',
        autoplay: true,
        drag: false,
        interval: 5000,
        autoWidth: true,
        perMove: 1,
        gap: '6em',
        arrows: false,
        pagination: false
    });

    slider.mount();
});

const clientCarousel = document.querySelector('#client-carousel');
const smallScreen = window.matchMedia('(max-width: 1377px)');

clientCarousel.addEventListener('click', function(event) {
    const card = event.target.closest('.client');

    if (!card) {
        return;
    }

    event.preventDefault();
    event.stopPropagation();

    if (smallScreen.matches) {
        const shouldOpen = !card.classList.contains('is-open');
        clientCarousel.querySelectorAll('.client.is-open').forEach(function(openCard) {
            openCard.classList.remove('is-open');
        });
        card.classList.toggle('is-open', shouldOpen);
    }
});

document.addEventListener('click', function(event) {
    if (smallScreen.matches && !event.target.closest('.client-info')) {
        clientCarousel.querySelectorAll('.client.is-open').forEach(function(openCard) {
            openCard.classList.remove('is-open');
        });
    }
});
