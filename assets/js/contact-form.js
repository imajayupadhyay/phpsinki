// Contact Form Validation and Enhancement
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.contact-form');
    const submitBtn = document.querySelector('.submit-btn');

    if (!contactForm || !submitBtn) return;

    // Form field elements
    const nameField = document.getElementById('name');
    const emailField = document.getElementById('email');
    const phoneField = document.getElementById('phone');
    const companyField = document.getElementById('company');
    const servicesField = document.getElementById('services');
    const messageField = document.getElementById('message');

    // Validation patterns
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const namePattern = /^[a-zA-Z\s]{2,50}$/;
    const phonePattern = /^[\+]?[1-9][\d]{0,15}$/;

    // Real-time validation
    function validateField(field, validator) {
        const isValid = validator(field.value.trim());

        field.classList.remove('valid', 'invalid');

        if (field.value.trim() !== '') {
            if (isValid) {
                field.classList.add('valid');
            } else {
                field.classList.add('invalid');
            }
        }

        return isValid;
    }

    // Validation functions
    const validators = {
        name: (value) => namePattern.test(value) && value.length >= 2,
        email: (value) => emailPattern.test(value),
        phone: (value) => phonePattern.test(value) && value.length >= 10,
        company: (value) => value.length >= 2,
        services: (value) => value !== '',
        message: (value) => value.length >= 10
    };

    // Add event listeners for real-time validation
    nameField.addEventListener('blur', () => validateField(nameField, validators.name));
    emailField.addEventListener('blur', () => validateField(emailField, validators.email));
    phoneField.addEventListener('blur', () => validateField(phoneField, validators.phone));
    companyField.addEventListener('blur', () => validateField(companyField, validators.company));
    servicesField.addEventListener('change', () => validateField(servicesField, validators.services));
    messageField.addEventListener('blur', () => validateField(messageField, validators.message));

    // Enhanced input animations
    const formInputs = contactForm.querySelectorAll('input, select, textarea');

    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });

    // Form submission
    contactForm.addEventListener('submit', function(e) {
        // Validate all fields
        const isNameValid = validateField(nameField, validators.name);
        const isEmailValid = validateField(emailField, validators.email);
        const isPhoneValid = validateField(phoneField, validators.phone);
        const isCompanyValid = validateField(companyField, validators.company);
        const isServicesValid = validateField(servicesField, validators.services);
        const isMessageValid = validateField(messageField, validators.message);

        const isFormValid = isNameValid && isEmailValid && isPhoneValid && isCompanyValid && isServicesValid && isMessageValid;

        if (!isFormValid) {
            e.preventDefault();

            // Shake animation for invalid form
            contactForm.style.animation = 'shake 0.5s ease-in-out';
            setTimeout(() => {
                contactForm.style.animation = '';
            }, 500);

            // Focus on first invalid field
            const firstInvalidField = contactForm.querySelector('.invalid');
            if (firstInvalidField) {
                firstInvalidField.focus();
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            return;
        }

        // Show loading state
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;

        // Form is valid, let it submit naturally to process_contact.php
    });

    // Add ripple effect to buttons
    function addRippleEffect(button) {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple-effect');

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    }

    // Add ripple effect to all buttons
    const buttons = document.querySelectorAll('.btn-hover-effect, .ripple');
    buttons.forEach(addRippleEffect);

    // Smooth scroll for CTA buttons
    const ctaButtons = document.querySelectorAll('.cta-btn');
    ctaButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // Enhanced form animations on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    // Observe form sections
    const formSections = document.querySelectorAll('.contact-form-wrapper, .contact-info-wrapper, .cta-section-contact');
    formSections.forEach(section => {
        observer.observe(section);
    });
});

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .ripple-effect {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        pointer-events: none;
        animation: ripple-animation 0.6s ease-out;
    }

    @keyframes ripple-animation {
        0% {
            transform: scale(0);
            opacity: 1;
        }
        100% {
            transform: scale(1);
            opacity: 0;
        }
    }

    .form-group.focused label {
        color: #FF3621;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .animate-in {
        animation: slideInUp 0.8s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;

document.head.appendChild(style);