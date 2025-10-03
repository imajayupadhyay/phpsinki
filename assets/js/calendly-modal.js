// Simple Calendly Modal Functionality
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('calendlyModal');
    const openBtn = document.getElementById('openCalendlyModal');
    const closeBtn = document.getElementById('closeCalendlyModal');

    // Debug logging
    console.log('Calendly Modal - DOM loaded');
    console.log('Modal elements found:', {
        modal: !!modal,
        openBtn: !!openBtn,
        closeBtn: !!closeBtn
    });

    if (!modal || !openBtn || !closeBtn) {
        console.error('Calendly modal elements not found');
        return;
    }

    // Load Calendly script if not already loaded
    function loadCalendlyScript() {
        return new Promise((resolve, reject) => {
            // Check if Calendly is already loaded
            if (window.Calendly) {
                resolve();
                return;
            }

            // Check if script is already in DOM
            if (document.querySelector('script[src*="calendly.com"]')) {
                // Wait for it to load
                const checkCalendly = setInterval(() => {
                    if (window.Calendly) {
                        clearInterval(checkCalendly);
                        resolve();
                    }
                }, 100);

                setTimeout(() => {
                    clearInterval(checkCalendly);
                    reject(new Error('Calendly script timeout'));
                }, 10000);
                return;
            }

            // Load Calendly script
            const script = document.createElement('script');
            script.src = 'https://assets.calendly.com/assets/external/widget.js';
            script.async = true;
            script.onload = () => resolve();
            script.onerror = () => reject(new Error('Failed to load Calendly script'));
            document.head.appendChild(script);
        });
    }

    // Initialize Calendly widget
    function initializeCalendly() {
        const container = document.getElementById('calendly-embed-container');
        const loadingElement = document.getElementById('calendly-loading');

        if (!container) {
            console.error('Calendly container not found');
            return;
        }

        console.log('Initializing Calendly widget...');

        // Check if the native widget is already present
        const existingWidget = container.querySelector('.calendly-inline-widget');
        if (existingWidget) {
            console.log('Native Calendly widget found, ensuring script is loaded...');

            // Ensure Calendly script is loaded for native widget
            loadCalendlyScript()
                .then(() => {
                    console.log('Calendly script loaded for native widget');
                    // Hide loading and show container after a short delay
                    setTimeout(() => {
                        hideLoadingAndShowCalendly();
                    }, 2000);
                })
                .catch((error) => {
                    console.error('Calendly script loading failed:', error);
                    // Still try to show the widget as it might work
                    setTimeout(() => {
                        hideLoadingAndShowCalendly();
                    }, 2000);
                });
        } else {
            // No native widget found, create one dynamically
            console.log('No native widget found, creating dynamically...');

            loadCalendlyScript()
                .then(() => {
                    console.log('Calendly script loaded successfully');

                    // Hide loading spinner
                    if (loadingElement) {
                        loadingElement.classList.add('hidden');
                    }

                    // Initialize Calendly widget dynamically
                    if (window.Calendly && window.Calendly.initInlineWidget) {
                        window.Calendly.initInlineWidget({
                            url: 'https://calendly.com/d/ctcw-g33-d53/book-a-free-consultation-on-databricks-solutions',
                            parentElement: container,
                            prefill: {},
                            utm: {}
                        });
                        console.log('Calendly widget initialized dynamically');
                        setTimeout(() => {
                            hideLoadingAndShowCalendly();
                        }, 1000);
                    } else {
                        // Fallback: Create native widget structure
                        console.log('Creating native widget structure as fallback');
                        container.innerHTML = `
                            <div class="calendly-inline-widget"
                                 data-url="https://calendly.com/d/ctcw-g33-d53/book-a-free-consultation-on-databricks-solutions"
                                 style="min-width:320px;height:700px;">
                            </div>
                        `;
                        setTimeout(() => {
                            hideLoadingAndShowCalendly();
                        }, 2000);
                    }
                })
                .catch((error) => {
                    console.error('Calendly loading error:', error);

                    // Final fallback: Use simple iframe
                    console.log('Using final fallback - direct iframe');
                    if (loadingElement) {
                        loadingElement.classList.add('hidden');
                    }

                    container.innerHTML = `
                        <iframe
                            src="https://calendly.com/d/ctcw-g33-d53/book-a-free-consultation-on-databricks-solutions?embed_domain=${window.location.hostname}&embed_type=Inline"
                            width="100%"
                            height="700"
                            frameborder="0"
                            style="border-radius: 12px; background: white;"
                            onload="window.handleCalendlyLoad && window.handleCalendlyLoad()">
                        </iframe>
                    `;

                    setTimeout(() => {
                        hideLoadingAndShowCalendly();
                    }, 3000);
                });
        }
    }

    // Progress bar animation
    function animateProgressBar() {
        const progressFill = document.getElementById('progress-fill');
        const progressPercentage = document.getElementById('progress-percentage');
        const progressText = document.querySelector('.progress-text');

        if (!progressFill || !progressPercentage) return;

        let progress = 0;
        const messages = [
            'Connecting to Calendly...',
            'Loading your booking options...',
            'Preparing calendar interface...',
            'Almost ready...',
            'Finalizing your experience...'
        ];

        const progressInterval = setInterval(() => {
            progress += Math.random() * 15 + 5; // Random increment between 5-20%

            if (progress >= 100) {
                progress = 100;
                clearInterval(progressInterval);
            }

            progressFill.style.width = progress + '%';
            progressPercentage.textContent = Math.round(progress) + '%';

            // Update message based on progress
            const messageIndex = Math.min(Math.floor(progress / 20), messages.length - 1);
            if (progressText) {
                progressText.textContent = messages[messageIndex];
            }

            // If we reach 100% and iframe hasn't loaded, keep checking
            if (progress >= 100) {
                setTimeout(() => {
                    checkCalendlyLoaded();
                }, 500);
            }
        }, 200);

        // Also check for iframe load event
        const iframe = document.getElementById('calendly-iframe');
        if (iframe) {
            iframe.addEventListener('load', () => {
                setTimeout(() => {
                    hideLoadingAndShowCalendly();
                }, 1000); // Small delay to show 100% completion
            });
        }

        return progressInterval;
    }

    // Check if Calendly is loaded
    function checkCalendlyLoaded() {
        const iframe = document.getElementById('calendly-iframe');
        const container = document.getElementById('calendly-embed-container');

        if (iframe && container) {
            try {
                // Try to access iframe content (will fail if not loaded due to CORS)
                const iframeSrc = iframe.src;
                if (iframeSrc && iframeSrc.includes('calendly.com')) {
                    hideLoadingAndShowCalendly();
                }
            } catch (e) {
                // CORS error means iframe is loaded from external domain (expected)
                hideLoadingAndShowCalendly();
            }
        }
    }

    // Hide loading and show Calendly
    function hideLoadingAndShowCalendly() {
        const loadingElement = document.getElementById('calendly-loading');
        const container = document.getElementById('calendly-embed-container');

        if (loadingElement) {
            loadingElement.classList.add('hidden');
        }

        if (container) {
            container.style.opacity = '1';
        }

        console.log('Calendly loaded successfully');
    }

    // Global function for iframe onload
    window.handleCalendlyLoad = function() {
        console.log('Calendly iframe onload event fired');
        setTimeout(() => {
            hideLoadingAndShowCalendly();
        }, 500);
    };

    // Open modal function
    function openModal() {
        console.log('Opening Calendly modal...');
        document.body.classList.add('modal-open');
        modal.style.display = 'flex';

        // Small delay to ensure display is set before animation
        setTimeout(() => {
            modal.classList.add('active');
        }, 10);

        // Start progress bar animation when modal opens
        setTimeout(() => {
            animateProgressBar();
        }, 300);

        // Initialize Calendly widget when modal opens
        setTimeout(() => {
            initializeCalendly();
        }, 500);
    }

    // Reset progress bar
    function resetProgressBar() {
        const progressFill = document.getElementById('progress-fill');
        const progressPercentage = document.getElementById('progress-percentage');
        const progressText = document.querySelector('.progress-text');
        const loadingElement = document.getElementById('calendly-loading');
        const container = document.getElementById('calendly-embed-container');

        if (progressFill) progressFill.style.width = '0%';
        if (progressPercentage) progressPercentage.textContent = '0%';
        if (progressText) progressText.textContent = 'Preparing your booking experience...';
        if (loadingElement) loadingElement.classList.remove('hidden');
        if (container) container.style.opacity = '0';
    }

    // Close modal function
    function closeModal() {
        console.log('Closing Calendly modal...');
        modal.classList.remove('active');

        // Wait for animation to complete
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');

            // Reset progress bar for next time
            resetProgressBar();
        }, 400);
    }

    // Open button event listener
    openBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Open button clicked');
        openModal();
    });

    // Close button event listener
    closeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Close button clicked');
        closeModal();
    });

    // Close on overlay click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            console.log('Overlay clicked');
            closeModal();
        }
    });

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            console.log('Escape key pressed');
            closeModal();
        }
    });

    // Listen for Calendly events
    window.addEventListener('message', function(e) {
        if (e.origin !== 'https://calendly.com') return;

        console.log('Calendly event received:', e.data);

        if (e.data.event === 'calendly.profile_page_viewed' ||
            e.data.event === 'calendly.event_type_viewed') {
            // Calendly widget has loaded
            setTimeout(() => {
                hideLoadingAndShowCalendly();
            }, 500);
        }
    });

    // Global function for testing
    window.testModal = function() {
        console.log('Testing modal...');
        openModal();
    };

    console.log('Calendly Modal - Initialization complete');
});