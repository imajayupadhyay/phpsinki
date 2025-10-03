<!-- CTA Section with Glass Effect -->
<div class="w-full bg-[#121212] relative">
    <div class="relative pt-16 sm:pt-24 lg:pt-32 pb-8 sm:pb-12 lg:pb-16">
        <div class="w-full max-w-[1920px] mx-auto px-4 sm:px-8 lg:px-12 xl:px-[50px]">
            <div class="relative overflow-hidden rounded-[20px] sm:rounded-[30px] min-h-[300px] sm:h-[350px] group bg-white/5 backdrop-blur-sm border border-white/10 hover:bg-white/10 transition-all duration-500 cursor-pointer">
                <!-- Glass container background -->
                <div class="absolute inset-0 bg-black group-hover:bg-black/90 transition-all duration-500"></div>

                <!-- Glass morphism border -->
                <div class="absolute inset-0 rounded-[30px] border border-white/15 group-hover:border-white/25 transition-all duration-500"></div>

                <!-- Content Container -->
                <div class="relative h-full flex flex-col lg:flex-row items-center p-6 sm:p-8 lg:px-16">
                    <!-- Left Container - 70% -->
                    <div class="w-full lg:w-[70%] flex flex-col justify-center text-center lg:text-left">
                        <!-- Row 1: Heading (full width) -->
                        <div class="mb-6 sm:mb-8">
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-[48px] font-semibold text-white leading-tight sm:leading-[40px] lg:leading-[55px] group-hover:text-brand-red transition-colors duration-300">
                                Ready to Get More from Databricks?
                            </h2>
                        </div>

                        <!-- Row 2: Split into two columns on desktop, stacked on mobile -->
                        <div class="flex flex-col lg:flex-row space-y-6 lg:space-y-0">
                            <!-- Left column: Paragraph -->
                            <div class="flex-1 lg:pr-8">
                                <p class="text-lg sm:text-xl lg:text-[22px] text-white leading-relaxed lg:leading-[32px]">
                                    Stop wrestling with data. Let's turn it into outcomes that matter.
                                </p>
                            </div>

                            <!-- Right column: Button -->
                            <div class="flex justify-center lg:justify-start lg:items-center">
                                <a href="/SInki/contact" class="bg-brand-red text-white font-bold py-3 sm:py-3.5 px-6 sm:px-8 lg:px-10 rounded-full hover:bg-red-600 transition-all duration-300 transform hover:scale-105 flex items-center gap-2 text-sm sm:text-[16px] uppercase tracking-[0.36px] border-2 border-brand-red">
                                    <span>TALK TO AN EXPERT</span>
                                    <div class="w-6 h-6 sm:w-8 sm:h-8 flex items-center justify-center">
                                        <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Container - 30% (Hidden on mobile and tablet) -->
                    <div class="hidden xl:flex w-[30%] justify-center items-center">
                        <!-- Circular Badge with Curved Text -->
                        <div class="relative group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <!-- Outer Circle -->
                            <div class="w-[180px] h-[180px] rounded-full border-2 border-white flex items-center justify-center group-hover:border-brand-red transition-all duration-500">
                                <!-- Inner Circle -->
                                <div class="w-[120px] h-[120px] rounded-full border-2 border-white flex items-center justify-center group-hover:border-brand-red transition-all duration-500">
                                    <!-- Center Icon/Logo -->
                                    <div class="w-[80px] h-[80px] bg-brand-red rounded-full flex items-center justify-center group-hover:bg-white transition-all duration-500 shadow-2xl">
                                        <svg class="w-8 h-8 text-white group-hover:text-brand-red transition-all duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Curved Text around the circle -->
                                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 180 180">
                                    <defs>
                                        <path id="circle-path" d="M 90,90 m -75,0 a 75,75 0 1,1 150,0 a 75,75 0 1,1 -150,0"/>
                                    </defs>
                                    <text class="fill-white group-hover:fill-brand-red text-[14px] font-bold uppercase tracking-wide transition-all duration-500" style="font-family: 'Instrument Sans', sans-serif;">
                                        <textPath href="#circle-path" startOffset="0%">
                                            START A CONVERSATION ~ START A CONVERSATION ~
                                        </textPath>
                                    </text>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>