<div id="navigation">
    <nav class="navigation bg-white/75 backdrop-blur-sm shadow-custom fixed top-6 left-6 right-6 z-50 rounded-[20px] border border-brand-gray">
        <div class="container-custom">
            <div class="flex items-center justify-between h-[100px] px-7">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/SInki/" class="flex items-center space-x-2 logo-container">
                        <img class="sinkilogoclass" src="./assets/images/sinkilogo.png" alt="Sinki Logo">
                    </a>
                </div>

                <!-- Desktop Navigation - Centered -->
                <div class="hidden lg:flex items-center absolute left-1/2 transform -translate-x-1/2">
                    <div class="flex items-center space-x-12">
                        <div class="nav-item">
                            <a href="/SInki/#services" class="nav-link text-brand-dark text-lg font-bold uppercase tracking-wide hover:text-brand-red transition-colors duration-300">
                                Services
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="/SInki/#approach" class="nav-link text-brand-dark text-lg font-bold uppercase tracking-wide hover:text-brand-red transition-colors duration-300">
                                Our Approach
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="/SInki/#platforms" class="nav-link text-brand-dark text-lg font-bold uppercase tracking-wide hover:text-brand-red transition-colors duration-300">
                                Platforms
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="/SInki/#insights" class="nav-link text-brand-dark text-lg font-bold uppercase tracking-wide hover:text-brand-red transition-colors duration-300">
                                Insights
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Get Started Button -->
                <div class="hidden lg:block">
                    <a href="/SInki/contact" class="inline-flex items-center px-10 py-3.5 border-2 border-brand-dark rounded-full text-brand-dark text-lg font-bold uppercase tracking-wide hover:bg-brand-dark hover:text-white transition-all duration-300 btn-hover-effect">
                        Get Started
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="lg:hidden mobile-menu-btn p-2 z-50 relative">
                    <svg class="w-8 h-8 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay"></div>

    <!-- Mobile Menu -->
    <div class="mobile-menu lg:hidden fixed top-0 right-0 h-full w-full sm:w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50">
        <div class="p-6 h-full flex flex-col">
            <!-- Close Button -->
            <button class="mobile-menu-close mb-8 ml-auto block p-2 rounded-full hover:bg-gray-100 transition-colors duration-200">
                <svg class="w-8 h-8 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Menu Items -->
            <div class="flex flex-col space-y-4">
                <!-- Services -->
                <a href="/SInki/#services" class="mobile-menu-link group flex items-center px-4 py-4 border border-gray-200 rounded-xl hover:border-brand-red hover:bg-brand-red/5 transition-all duration-300">
                    <div class="w-10 h-10 bg-brand-red/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-brand-red group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-red group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-brand-dark text-lg font-bold uppercase group-hover:text-brand-red transition-colors duration-300">Services</span>
                        <p class="text-gray-500 text-sm font-normal">Our Solutions</p>
                    </div>
                </a>

                <!-- Our Approach -->
                <a href="/SInki/#approach" class="mobile-menu-link group flex items-center px-4 py-4 border border-gray-200 rounded-xl hover:border-brand-red hover:bg-brand-red/5 transition-all duration-300">
                    <div class="w-10 h-10 bg-brand-red/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-brand-red group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-red group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-brand-dark text-lg font-bold uppercase group-hover:text-brand-red transition-colors duration-300">Our Approach</span>
                        <p class="text-gray-500 text-sm font-normal">How We Work</p>
                    </div>
                </a>

                <!-- Platforms -->
                <a href="/SInki/#platforms" class="mobile-menu-link group flex items-center px-4 py-4 border border-gray-200 rounded-xl hover:border-brand-red hover:bg-brand-red/5 transition-all duration-300">
                    <div class="w-10 h-10 bg-brand-red/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-brand-red group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-red group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-brand-dark text-lg font-bold uppercase group-hover:text-brand-red transition-colors duration-300">Platforms</span>
                        <p class="text-gray-500 text-sm font-normal">Technology Stack</p>
                    </div>
                </a>

                <!-- Insights -->
                <a href="/SInki/#insights" class="mobile-menu-link group flex items-center px-4 py-4 border border-gray-200 rounded-xl hover:border-brand-red hover:bg-brand-red/5 transition-all duration-300">
                    <div class="w-10 h-10 bg-brand-red/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-brand-red group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-red group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-brand-dark text-lg font-bold uppercase group-hover:text-brand-red transition-colors duration-300">Insights</span>
                        <p class="text-gray-500 text-sm font-normal">Resources & Blog</p>
                    </div>
                </a>

                <!-- Contact Us -->
                <a href="/SInki/contact" class="mobile-menu-link group flex items-center px-4 py-4 border border-gray-200 rounded-xl hover:border-brand-red hover:bg-brand-red/5 transition-all duration-300">
                    <div class="w-10 h-10 bg-brand-red/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-brand-red group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 text-brand-red group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-brand-dark text-lg font-bold uppercase group-hover:text-brand-red transition-colors duration-300">Contact Us</span>
                        <p class="text-gray-500 text-sm font-normal">Get In Touch</p>
                    </div>
                </a>

                <!-- Get Started Button -->
                <div class="pt-6 mt-6 border-t border-gray-200">
                    <a href="/SInki/contact" class="group inline-flex items-center justify-center w-full px-6 py-4 bg-brand-red border-2 border-brand-red rounded-xl text-white text-lg font-bold uppercase hover:bg-transparent hover:text-brand-red transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-6 h-6 mr-3 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Get Started
                        <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>