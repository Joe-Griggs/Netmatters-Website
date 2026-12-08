const smallScreen = window.matchMedia('(max-width: 991px)');

document.querySelectorAll('.client-carousel').forEach(function(carousel) {
    const track = carousel.querySelector('.client-carousel__track');
    const clients = track.querySelector('.clients');
    const clientItems = Array.from(clients.children);
    const clonedClients = clients.cloneNode(true);
    const clonedItems = Array.from(clonedClients.children);
    let activeIndex = 0;
    let resetAfterLoop = false;

    clonedClients.setAttribute('aria-hidden', 'true');
    clonedClients.querySelectorAll('a').forEach(function(card) {
        card.setAttribute('tabindex', '-1');
    });
    track.appendChild(clonedClients);

    track.addEventListener('transitionend', function(event) {
        if (event.target !== track || event.propertyName !== 'transform' || !resetAfterLoop) {
            return;
        }

        resetAfterLoop = false;
        track.classList.add('is-resetting');
        track.style.transform = 'translateX(0)';
        requestAnimationFrame(function() {
            track.classList.remove('is-resetting');
        });
    });

    function moveTo(item) {
        const offset = item.getBoundingClientRect().left - clientItems[0].getBoundingClientRect().left;
        track.style.transform = `translateX(-${offset}px)`;
    }

    function moveNext() {
        const nextIndex = (activeIndex + 1) % clientItems.length;

        if (nextIndex === 0) {
            resetAfterLoop = true;
            moveTo(clonedItems[0]);
        } else {
            moveTo(clientItems[nextIndex]);
        }

        activeIndex = nextIndex;
    }

    window.setInterval(moveNext, 5000);

    carousel.addEventListener('click', function(event) {
        const card = event.target.closest('.client');

        if (!card) {
            return;
        }

        event.preventDefault();

        if (smallScreen.matches) {
            const shouldOpen = !card.classList.contains('is-open');
            carousel.querySelectorAll('.client.is-open').forEach(function(openCard) {
                openCard.classList.remove('is-open');
            });
            card.classList.toggle('is-open', shouldOpen);
        }
    });
});
