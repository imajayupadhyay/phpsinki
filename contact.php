<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Databricks Consulting Services</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="./assets/images/favicon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./assets/images/favicon.png">
    <link rel="shortcut icon" href="./assets/images/favicon.png">
    <link rel="apple-touch-icon" href="./assets/images/favicon.png">

    <!-- Tailwind CSS Local -->
    <link rel="stylesheet" href="./assets/css/styles.css">

    <!-- Google Fonts - Instrument Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="./assets/css/main.css">
    <link rel="stylesheet" href="./assets/css/sections/contact-section.css">

</head>
<body class="bg-white text-brand-dark antialiased">

    <!-- Header Component -->
    <?php include "components/header.php"; ?>

    <!-- Contact Section -->
    <section class="contact-section mt-15">
        <div class="contact-background">
            <div class="absolute inset-0 bg-gradient-to-br from-beige/20 to-cream/30"></div>
            <div class="absolute top-20 left-20 w-96 h-96 bg-gradient-to-br from-brand-red/10 to-transparent rounded-full animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-20 w-80 h-80 bg-gradient-to-br from-brand-red/5 to-transparent rounded-full animate-pulse-slow-delayed"></div>
        </div>

        <div class="container-custom relative z-10 ">
            <!-- Header Section -->
            <div class="text-center mb-16 animate-fade-in">
                <h3 class="text-xl lg:text-2xl text-brand-red font-semibold mb-6">Get in Touch With Us</h3>
                <h1 class="contact-hero-title text-4xl sm:text-5xl md:text-6xl font-bold text-brand-dark leading-tight mb-8">
                    Let's Simplify Your Databricks Journey
                </h1>
                <p class="text-lg lg:text-xl xl:text-2xl text-gray-600 leading-relaxed max-w-4xl mx-auto">
                    Whether you're exploring Databricks for the first time, scaling AI, or fixing data challenges, you don't have to do it alone. Our experts are here to listen, guide, and get you results faster.
                </p>
            </div>

            <!-- Main Content Container -->
            <div class="w-full px-4 sm:px-8 lg:px-20 xl:px-32">
                <div class="overflow-hidden rounded-3xl shadow-2xl w-full">

                    <!-- Form Container - Full Width -->
                    <div class="bg-gray-50 p-6 sm:p-8 lg:p-12">
                        <form class="contact-form space-y-6" action="process_contact.php" method="POST">
                            <!-- Row 1: Name, Email, Phone -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 lg:gap-8">
                                <!-- Name Field -->
                                <div class="form-group relative">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        placeholder="Your First Name"
                                        class="w-full px-0 py-3 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900 placeholder-gray-500"
                                        required
                                    >
                                </div>

                                <!-- Email Field -->
                                <div class="form-group relative">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        placeholder="Your Business Email"
                                        class="w-full px-0 py-3 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900 placeholder-gray-500"
                                        required
                                    >
                                </div>

                                <!-- Phone Field -->
                                <div class="form-group relative">
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        placeholder="Your Phone number"
                                        class="w-full px-0 py-3 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900 placeholder-gray-500"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Row 2: Company and Services -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                                <!-- Company Field -->
                                <div class="form-group relative">
                                    <label for="company" class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                                    <input
                                        type="text"
                                        id="company"
                                        name="company"
                                        placeholder="Your Company Name"
                                        class="w-full px-0 py-3 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900 placeholder-gray-500"
                                        required
                                    >
                                </div>

                                <!-- Services Dropdown -->
                                <div class="form-group relative">
                                    <label for="services" class="block text-sm font-medium text-gray-700 mb-2">Services</label>
                                    <select
                                        id="services"
                                        name="services"
                                        class="w-full px-0 py-3 pr-8 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900"
                                        style="appearance: none; -webkit-appearance: none; -moz-appearance: none;"
                                        required
                                    >
                                        <option value="" disabled selected>Select your service</option>
                                        <option value="databricks-implementation">Databricks Implementation</option>
                                        <option value="data-engineering">Data Engineering</option>
                                        <option value="ai-ml-consulting">AI/ML Consulting</option>
                                        <option value="ai-ml-consulting">Business Intelligence/Analytics</option>
                                        <option value="data-migration">Data Migration</option>
                                        <option value="training-support">Training & Support</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                        <!-- <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg> -->
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Message Field -->
                            <div class="form-group relative">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    placeholder="Tell us how we can help you with Databricks..."
                                    class="w-full px-0 py-3 bg-transparent border-0 border-b-2 border-gray-300 focus:outline-none focus:border-brand-red transition-all duration-300 text-gray-900 placeholder-gray-500 resize-none"
                                    required
                                ></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="submit-button-container">
                                <button
                                    type="submit"
                                    class="bg-brand-red text-white font-bold py-3 sm:py-4 px-8 sm:px-10 rounded-full hover:bg-transparent hover:text-brand-red border-2 border-brand-red transition-all duration-300 text-sm sm:text-base"
                                >
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA Section Component -->
    <?php include "components/cta-section.php"; ?>

    <!-- Footer Component -->
    <?php include "components/footer.php"; ?>

    <!-- Enhanced Form Validation & Animations -->
    <script src="./assets/js/contact-form.js"></script>
    <script src="./assets/js/scroll-effects.js"></script>

</body>
</html>