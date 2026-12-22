const form = document.querySelector('.contact-form');
const requiredMessage = document.querySelector('.required-message');
const accordionButton = document.querySelector('.contact-hours-toggle');
const accordionPanel = document.querySelector('#contact-hours-content');

if (form && requiredMessage) {
    form.noValidate = true;

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            requiredMessage.hidden = false;
            form.reportValidity();
        }
    });
}

if (accordionButton && accordionPanel) {
    accordionButton.addEventListener('click', function() {
        const isExpanded = accordionButton.getAttribute('aria-expanded') === 'true';

        accordionButton.setAttribute('aria-expanded', String(!isExpanded));
        accordionPanel.hidden = isExpanded;
    });
}
