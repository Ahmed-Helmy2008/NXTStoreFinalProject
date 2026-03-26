document.addEventListener('DOMContentLoaded', () => {
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navbarNav = document.querySelector('.navbar-nav');

    if (mobileBtn && navbarNav) {
        mobileBtn.addEventListener('click', () => {
            navbarNav.classList.toggle('active');
        });
    }

    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            let isValid = true;

            const name = document.getElementById('name');
            if (name.value.trim() === '') {
                showError(name, 'Name is required');
                isValid = false;
            } else {
                removeError(name);
            }

            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value.trim())) {
                showError(email, 'Valid email is required');
                isValid = false;
            } else {
                removeError(email);
            }

            const address = document.getElementById('address');
            if (address.value.trim() === '') {
                showError(address, 'Address is required');
                isValid = false;
            } else {
                removeError(address);
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    function showError(input, message) {
        const formGroup = input.parentElement;
        let errorElem = formGroup.querySelector('.error-message');
        if (!errorElem) {
            errorElem = document.createElement('div');
            errorElem.className = 'error-message';
            formGroup.appendChild(errorElem);
        }
        errorElem.textContent = message;
        errorElem.style.display = 'block';
        input.style.borderColor = 'var(--error)';
        input.classList.add('error-pulse');
        setTimeout(() => input.classList.remove('error-pulse'), 500);
    }

    function removeError(input) {
        const formGroup = input.parentElement;
        const errorElem = formGroup.querySelector('.error-message');
        if (errorElem) {
            errorElem.style.display = 'none';
        }
        input.style.borderColor = 'var(--border)';
    }

    const quantityInputs = document.querySelectorAll('.cart-qty-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', (e) => {
            if (e.target.value < 1) e.target.value = 1;
            e.target.form.submit();
        });
    });

    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        const themeIcon = themeToggleBtn.querySelector('i');
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
            if (themeIcon) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        }

        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            }
        });
    }

    const voiceSearchBtn = document.getElementById('voice-search-btn');
    const searchInput = document.getElementById('search-input');
    const searchForm = document.getElementById('search-form');

    if (voiceSearchBtn && searchInput) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (SpeechRecognition) {
            const recognition = new SpeechRecognition();
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'en-US';

            voiceSearchBtn.addEventListener('click', () => {
                recognition.start();
                voiceSearchBtn.style.color = 'var(--error)';
                voiceSearchBtn.classList.add('pulse-anim');
            });

            recognition.onresult = (e) => {
                const transcript = e.results[0][0].transcript;
                searchInput.value = transcript;
                if (searchForm) {
                    searchForm.submit();
                }
            };

            recognition.onerror = (e) => {
                console.error('Speech recognition error', e);
                voiceSearchBtn.style.color = 'var(--text-muted)';
                voiceSearchBtn.classList.remove('pulse-anim');
            };

            recognition.onend = () => {
                voiceSearchBtn.style.color = 'var(--text-muted)';
                voiceSearchBtn.classList.remove('pulse-anim');
            };
        } else {
            voiceSearchBtn.style.display = 'none';
        }
    }
});
