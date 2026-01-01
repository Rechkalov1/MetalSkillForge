document.addEventListener('DOMContentLoaded', () => {
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"][data-scroll-to]');
    smoothScrollLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerOffset = document.querySelector('header').offsetHeight;
                const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });

                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            }
        });
    });

    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    const newsletterForm = document.getElementById('newsletter-form');
    const successMessage = document.getElementById('success-message');

    if (newsletterForm && successMessage) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            if (emailInput && !emailInput.checkValidity()) {
                alert('Please enter a valid email address.');
                return;
            }
            console.log('Newsletter form submitted');
            newsletterForm.reset();
            successMessage.classList.remove('hidden');
            setTimeout(() => {
                successMessage.classList.add('hidden');
            }, 5000);
        });
    }

    const feedbackForm = document.getElementById('feedback-form');
    const formSuccessMessage = document.getElementById('form-success-message');

    if (feedbackForm && formSuccessMessage) {
        feedbackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const nameInput = feedbackForm.querySelector('#name');
            const emailInput = feedbackForm.querySelector('#email');

            if (nameInput && !nameInput.checkValidity()) {
                alert(nameInput.title);
                return;
            }
            if (emailInput && !emailInput.checkValidity()) {
                alert(emailInput.title);
                return;
            }

            console.log('Feedback form submitted');
            feedbackForm.reset();
            formSuccessMessage.classList.remove('hidden');
            setTimeout(() => {
                formSuccessMessage.classList.add('hidden');
            }, 5000);
        });
    }

    const cookieBanner = document.getElementById('cookie-banner');
    const acceptAllCookiesButton = document.getElementById('accept-all-cookies');
    const configureCookiesButton = document.getElementById('configure-cookies');
    const cookieModal = document.getElementById('cookie-modal');
    const saveCookieSettingsButton = document.getElementById('save-cookie-settings');
    const cancelCookieSettingsButton = document.getElementById('cancel-cookie-settings');
    const analyticsCookiesCheckbox = document.getElementById('analytics-cookies');
    const marketingCookiesCheckbox = document.getElementById('marketing-cookies');

    function savePreferences() {
        const preferences = {
            essential: true,
            analytics: analyticsCookiesCheckbox ? analyticsCookiesCheckbox.checked : false,
            marketing: marketingCookiesCheckbox ? marketingCookiesCheckbox.checked : false
        };
        localStorage.setItem('cookieConsent', JSON.stringify(preferences));
        if (cookieBanner) {
            cookieBanner.classList.add('hidden');
        }
        if (cookieModal) {
            cookieModal.classList.add('hidden');
        }
    }

    const consent = localStorage.getItem('cookieConsent');
    if (cookieBanner) {
        if (consent) {
            cookieBanner.classList.add('hidden');
        } else {
            cookieBanner.classList.remove('hidden');
        }
    }

    if (acceptAllCookiesButton) {
        acceptAllCookiesButton.addEventListener('click', () => {
            if (analyticsCookiesCheckbox) analyticsCookiesCheckbox.checked = true;
            if (marketingCookiesCheckbox) marketingCookiesCheckbox.checked = true;
            savePreferences();
        });
    }

    if (configureCookiesButton) {
        configureCookiesButton.addEventListener('click', () => {
            const currentConsent = localStorage.getItem('cookieConsent');
            if (currentConsent) {
                const preferences = JSON.parse(currentConsent);
                if (analyticsCookiesCheckbox) analyticsCookiesCheckbox.checked = preferences.analytics;
                if (marketingCookiesCheckbox) marketingCookiesCheckbox.checked = preferences.marketing;
            } else {
                if (analyticsCookiesCheckbox) analyticsCookiesCheckbox.checked = false;
                if (marketingCookiesCheckbox) marketingCookiesCheckbox.checked = false;
            }
            if (cookieModal) {
                cookieModal.classList.remove('hidden');
            }
        });
    }

    if (saveCookieSettingsButton) {
        saveCookieSettingsButton.addEventListener('click', savePreferences);
    }

    if (cancelCookieSettingsButton) {
        cancelCookieSettingsButton.addEventListener('click', () => {
            if (cookieModal) {
                cookieModal.classList.add('hidden');
            }
        });
    }
});
