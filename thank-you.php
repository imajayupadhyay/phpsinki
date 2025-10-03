<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Databricks Consulting Services</title>

    <!-- Tailwind CSS Local -->
    <link rel="stylesheet" href="./assets/css/styles.css">

    <!-- Google Fonts - Instrument Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="./assets/css/main.css">
    <link rel="stylesheet" href="./assets/css/thank-you-calendly.css">
    <link rel="stylesheet" href="./assets/css/thank-you-success.css">
    <link rel="stylesheet" href="./assets/css/thank-you-clean.css">

</head>
<body class="bg-white text-brand-dark antialiased">

    <!-- Header Component -->
    <?php include "components/header.php"; ?>

    <!-- Thank You Section -->
    <section class="thank-you-section bg-white pt-32">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto">

                <!-- Success Content - Logo Left, Text Right Layout -->
                <div class="flex flex-col lg:flex-row items-center lg:items-center gap-8 lg:gap-16 mb-8">

                    <!-- Success Icon with Green Checkmark - Left Side -->
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 lg:w-32 lg:h-32 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                            <!-- Success Check SVG -->
                            <svg class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Thank You Message - Right Side -->
                    <div class="flex-1 text-center lg:text-left">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 mb-4 leading-tight">
                            Thank You For Your Enquiry.
                        </h1>

                        <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                            We've received your request. In the meantime, feel free to choose a time that works best for you to connect with our experts.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Full Width Calendly Section -->
    <section class="calendly-section bg-white pb-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto">

                <!-- Calendly Loading State -->
                <div id="thankyou-calendly-loading" class="calendly-thank-you-loading">
                    <div class="loading-content">
                        <div class="loading-spinner-calendly"></div>
                        <h3>Loading Calendar</h3>
                        <p>Preparing your booking experience...</p>
                    </div>
                </div>

                <!-- Calendly Embed -->
                <div id="thankyou-calendly-embed" style="opacity: 0; transition: opacity 0.5s ease;">
                    <!-- Calendly inline widget begin -->
                    <div class="calendly-inline-widget" data-url="https://calendly.com/d/ctcw-g33-d53/book-a-free-consultation-on-databricks-solutions" style="min-width:320px;height:700px;"></div>
                    <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
                    <!-- Calendly inline widget end -->
                </div>

            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <?php include "components/footer.php"; ?>

    <!-- Scripts -->
    <script src="./assets/js/main.js"></script>

    <script>
        // Thank You Page Calendly Loading Handler
        function hideCalendlyLoading() {
            const loadingElement = document.getElementById('thankyou-calendly-loading');
            const embedElement = document.getElementById('thankyou-calendly-embed');

            if (loadingElement) {
                loadingElement.classList.add('hidden');
            }

            if (embedElement) {
                embedElement.style.opacity = '1';
            }

            console.log('Calendly widget loaded and visible');
        }

        // Listen for Calendly events
        window.addEventListener('message', function(e) {
            if (e.origin === 'https://calendly.com') {
                if (e.data.event === 'calendly.profile_page_viewed' ||
                    e.data.event === 'calendly.event_type_viewed') {
                    // Calendly widget has loaded and is displaying content
                    hideCalendlyLoading();
                }
            }
        });

        // Check for Calendly widget initialization
        document.addEventListener('DOMContentLoaded', function() {
            // Check if Calendly widget exists and is loaded
            const checkCalendlyWidget = setInterval(() => {
                const calendlyWidget = document.querySelector('.calendly-inline-widget');
                const calendlyFrame = document.querySelector('.calendly-inline-widget iframe');

                if (calendlyFrame) {
                    console.log('Calendly widget iframe found');
                    clearInterval(checkCalendlyWidget);

                    // Add a small delay to ensure content is loaded
                    setTimeout(() => {
                        hideCalendlyLoading();
                    }, 2000);
                }
            }, 500);

            // Auto-hide loading after 8 seconds as final fallback
            setTimeout(() => {
                const loadingElement = document.getElementById('thankyou-calendly-loading');

                if (loadingElement && !loadingElement.classList.contains('hidden')) {
                    console.log('Auto-hiding loading after timeout');
                    hideCalendlyLoading();
                }

                clearInterval(checkCalendlyWidget);
            }, 8000);
        });

        // Smooth scroll to Calendly section if user comes from form submission
        document.addEventListener('DOMContentLoaded', function() {
            // Check if there's a hash or query parameter indicating form submission
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('scroll') === 'calendar' || window.location.hash === '#calendar') {
                setTimeout(() => {
                    const calendlySection = document.querySelector('.calendly-section');
                    if (calendlySection) {
                        calendlySection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 1000);
            }
        });
    </script>

</body>
</html>