<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AFNA - Association of Former Nepali Ambassadors</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Merriweather:ital,wght@0,400;0,700;1,300&display=swap" rel="stylesheet">
        
    <script>
        tailwind.config = { theme: { extend: {
            colors: { afna: {
                primary: 'rgb(var(--c-primary) / <alpha-value>)', dark: 'rgb(var(--c-dark) / <alpha-value>)',
                light: 'rgb(var(--c-light) / <alpha-value>)', accent: 'rgb(var(--c-accent) / <alpha-value>)',
                crimson: 'rgb(var(--c-crimson) / <alpha-value>)' } },
            fontFamily: { sans: ['var(--font-body)', 'sans-serif'], serif: ['var(--font-serif)', 'serif'] }
        } } }
    </script>
    
    <style>
        html { scroll-behavior: smooth; }
        :root{--c-primary:11 59 140;--c-dark:6 30 74;--c-light:235 243 255;--c-accent:29 99 220;--c-crimson:220 20 60;
          --page-bg:#f8fafc;--sec-a:#ffffff;--sec-b:#f8fafc;--footer-bg:#020617;
          --font-head:"Plus Jakarta Sans",sans-serif;--font-body:"Plus Jakarta Sans",sans-serif;--font-serif:Merriweather,serif}
        body{background:var(--page-bg)} h1,h2,h3,h4{font-family:var(--font-head)}
        .sec-a{background:var(--sec-a)} .sec-b{background:var(--sec-b)} .footer-bg{background:var(--footer-bg)}
        .nav-link.active {
            color: rgb(var(--c-primary));
            border-bottom: 2px solid rgb(var(--c-primary));
            font-weight: 700;
        }
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow: hidden; }

        .hero-slide {
            transition: opacity 1s ease-in-out, transform 6s ease-out;
        }

        .profile-carousel {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .profile-carousel::-webkit-scrollbar { display: none; }
        .profile-track {
            display: flex;
            width: max-content;
            gap: 1.25rem;
            padding: 0.25rem 1rem 0.75rem;
        }
        .profile-track .ambassador-card {
            scroll-snap-align: start;
        }
    </style>
</head>
<body class="text-slate-800 font-sans antialiased selection:bg-afna-primary selection:text-white">

    @include('site-header', ['pageType' => $pageType, 'texts' => $texts, 'branding' => $branding])

    <!-- 1. HERO BANNER SECTION (WITH AUTO-ROTATING SLIDER) -->
    <section id="hero" class="relative w-full h-[65vh] sm:h-[78vh] min-h-[460px] bg-afna-dark overflow-hidden flex items-end group">
        <!-- Dynamic Slides Container -->
        <div id="heroSlidesContainer" class="absolute inset-0 w-full h-full">
            <img src="{{ App\Support\PublicImageUrl::fromStoredPath('/storage/images/20261130042053-b542e0.jpg') }}"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1920&q=80';" 
                 alt="AFNA Former Ambassadors Group Photo" 
                 class="hero-slide absolute inset-0 w-full h-full object-cover object-center opacity-100">
        </div>

        <!-- Gradient Overlay -->
        <div id="heroOverlay" class="absolute inset-0 bg-gradient-to-t from-afna-dark via-afna-dark/50 to-transparent pointer-events-none"></div>

        <!-- Slider Prev/Next Arrows (Visible when >1 photo uploaded) -->
        <button id="heroPrevBtn" onclick="changeHeroSlide(-1)" aria-label="Previous Hero Photo"
            class="hidden absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-afna-primary text-white backdrop-blur-sm border border-white/20 items-center justify-center opacity-0 group-hover:opacity-100 transition">
            <i class="fa-solid fa-chevron-left text-sm"></i>
        </button>
        <button id="heroNextBtn" onclick="changeHeroSlide(1)" aria-label="Next Hero Photo"
            class="hidden absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-afna-primary text-white backdrop-blur-sm border border-white/20 items-center justify-center opacity-0 group-hover:opacity-100 transition">
            <i class="fa-solid fa-chevron-right text-sm"></i>
        </button>

        <!-- Vision Overlay Text & Slide Dots -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 sm:pb-16 relative z-10 w-full">
            <div class="max-w-4xl">
                <span id="heroBadge" data-cms="heroBadge" data-label="Badge" data-group="2. Hero" class="inline-block bg-afna-accent/90 text-white text-[11px] sm:text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-md mb-3 shadow">
                    Our Vision
                </span>
                <h1 id="heroTagline" data-cms="heroTagline" data-label="Main hero text" data-group="2. Hero" class="text-xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-snug drop-shadow-md">
                    To be the premier consultative forum of diplomatic expertise, dedicated to elevating Nepal’s dignity and safeguarding national interests on the global stage.
                </h1>
            </div>
            <!-- Slide Indicator Dots -->
            <div id="heroDots" class="flex items-center space-x-2 mt-5"></div>
        </div>
    </section>

    <!-- 2. ABOUT US SECTION -->
    <section id="about" class="py-14 sm:py-20 sec-a border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-afna-primary bg-afna-light px-3 py-1 rounded-full" data-cms="aboutBadge" data-label="Section label" data-group="3. About & Committee">About The Forum (Charter Chapter 2, Sec. 4)</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-afna-dark mt-2" data-cms="aboutTitle" data-label="Section title" data-group="3. About & Committee">Vision, Mission & Objectives</h2>
                <div class="w-16 h-1 bg-afna-primary mt-3 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 sm:gap-8 mb-16">
                <div class="bg-afna-light/50 border border-blue-100 rounded-2xl p-6 sm:p-8 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-afna-primary text-white rounded-xl flex items-center justify-center text-xl mb-5 shadow-sm">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="text-xl font-bold text-afna-dark mb-3" data-cms="aboutVisionTitle" data-label="Vision card title" data-group="3. About & Committee">Our Vision</h3>
                    <p id="aboutVision" data-cms="aboutVision" data-label="Vision text" data-group="3. About & Committee" class="text-slate-700 text-sm leading-relaxed">To be the premier consultative forum of diplomatic expertise, dedicated to elevating Nepal’s dignity and safeguarding national interests on the global stage.</p>
                </div>

                <div class="bg-afna-light/50 border border-blue-100 rounded-2xl p-6 sm:p-8 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-afna-accent text-white rounded-xl flex items-center justify-center text-xl mb-5 shadow-sm">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <h3 class="text-xl font-bold text-afna-dark mb-3" data-cms="aboutMissionTitle" data-label="Mission card title" data-group="3. About & Committee">Our Mission</h3>
                    <p id="aboutMission" data-cms="aboutMission" data-label="Mission text" data-group="3. About & Committee" class="text-slate-700 text-sm leading-relaxed">To bring together former ambassadors to share their experience, advise on foreign policy and diplomacy, and support Nepal’s national interest.</p>
                </div>

                <div class="bg-afna-light/50 border border-blue-100 rounded-2xl p-6 sm:p-8 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-afna-dark text-white rounded-xl flex items-center justify-center text-xl mb-5 shadow-sm">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="text-xl font-bold text-afna-dark mb-3" data-cms="aboutObjTitle" data-label="Objectives card title (list is under "Objectives" tab)" data-group="3. About & Committee">Core Objectives</h3>
                    <ul id="aboutObjectives" class="text-slate-700 text-xs sm:text-sm space-y-2.5 list-disc list-inside leading-relaxed"></ul>
                </div>
            </div>

            <!-- EXECUTIVE COMMITTEE SUB-SECTION -->
            <div class="pt-12 border-t border-slate-200">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-bold uppercase tracking-widest text-afna-accent" data-cms="execKicker" data-label="Committee small label" data-group="3. About & Committee">Leadership & Governance</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-afna-dark mt-1" data-cms="execTitle" data-label="Committee title" data-group="3. About & Committee">Executive Committee</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2" data-cms="execSub" data-label="Committee description" data-group="3. About & Committee">Current office bearers leading the Association of Former Nepali Ambassadors</p>
                </div>
                <div id="execCommitteeGrid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
            </div>
        </div>
    </section>

    <!-- 3. PROFILE OF MEMBERS SECTION -->
    <section id="members" class="py-14 sm:py-20 sec-b border-b border-slate-200 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-afna-primary bg-afna-light px-3 py-1 rounded-full" data-cms="memBadge" data-label="Members label" data-group="4. Members / News / Gallery headings">Diplomatic Directory</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-afna-dark mt-2" data-cms="memTitle" data-label="Members title" data-group="4. Members / News / Gallery headings">Profile of Former Ambassadors</h2>
                    <p class="text-slate-500 text-xs mt-1"><i class="fa-solid fa-circle-info text-afna-primary me-1"></i> Use the arrows to browse profiles or click "Read Full Bio" for details</p>
                </div>

                <div class="w-full md:w-80">
                    <div class="relative">
                        <input type="text" id="searchInput" onkeyup="filterAmbassadors()" placeholder="Search by name or country..." 
                            class="w-full bg-white border border-slate-300 text-slate-800 text-sm rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-afna-primary focus:border-transparent shadow-sm">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative max-w-[100vw]">
            <button onclick="scrollCarousel('left')" aria-label="Scroll Left"
                class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 bg-white hover:bg-afna-primary hover:text-white text-slate-800 rounded-full shadow-lg border border-slate-200 flex items-center justify-center transition-all duration-300 focus:outline-none">
                <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
            </button>

            <button onclick="scrollCarousel('right')" aria-label="Scroll Right"
                class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 bg-white hover:bg-afna-primary hover:text-white text-slate-800 rounded-full shadow-lg border border-slate-200 flex items-center justify-center transition-all duration-300 focus:outline-none">
                <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
            </button>

            <div id="marqueeContainer" class="profile-carousel w-full">
                <div id="marqueeTrack" class="profile-track"></div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 text-center">
            <a href="{{ route('profiles.index') }}" class="inline-flex items-center gap-2 bg-afna-primary hover:bg-afna-dark text-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm transition">
                View More Profiles <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- 4. NEWS & EVENTS SECTION -->
    <section id="news-events" class="py-14 sm:py-20 sec-a border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-afna-primary bg-afna-light px-3 py-1 rounded-full" data-cms="newsBadge" data-label="News label" data-group="4. Members / News / Gallery headings">Diplomatic Updates</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-afna-dark mt-3" data-cms="newsTitle" data-label="News title" data-group="4. Members / News / Gallery headings">Official News & AFNA Events</h2>
                <div class="w-16 h-1 bg-afna-primary mx-auto mt-4 rounded-full"></div>
            </div>
            <div id="newsEventsGrid" class="grid md:grid-cols-3 gap-6 sm:gap-8"></div>
            <div class="mt-8 text-center">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 bg-afna-primary hover:bg-afna-dark text-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm transition">
                    View More News & Events <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 5. PHOTO GALLERY SECTION -->
    <section id="gallery" class="py-14 sm:py-20 sec-b border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-afna-primary bg-afna-light px-3 py-1 rounded-full" data-cms="galBadge" data-label="Gallery label" data-group="4. Members / News / Gallery headings">Visual Archives</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-afna-dark mt-3" data-cms="galTitle" data-label="Gallery title" data-group="4. Members / News / Gallery headings">AFNA Photo Gallery</h2>
                <div class="w-16 h-1 bg-afna-primary mx-auto mt-4 rounded-full"></div>
            </div>
            <div id="galleryGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
            <div class="mt-8 text-center">
                <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-2 bg-afna-primary hover:bg-afna-dark text-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm transition">
                    View More Photos <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. CONTACT US SECTION -->
    <section id="contact" class="py-14 sm:py-20 bg-afna-dark text-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                <div class="lg:col-span-5 space-y-5">
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-300 bg-white/10 px-3 py-1 rounded-full" data-cms="contactBadge" data-label="Contact label" data-group="5. Contact & Footer">Contact Secretariat</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-white" data-cms="contactTitle" data-label="Contact title" data-group="5. Contact & Footer">Get In Touch With AFNA</h2>
                    <p class="text-blue-100/80 text-sm leading-relaxed" data-cms="contactIntro" data-label="Contact intro" data-group="5. Contact & Footer">
                        For official correspondence, diplomatic consultations, event inquiries, or membership records, please contact the AFNA Secretariat in Kathmandu.
                    </p>

                    <div class="space-y-4 pt-3 text-sm text-blue-100">
                        <div class="flex items-start space-x-3.5">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-amber-400">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <strong class="block text-white text-xs uppercase tracking-wider" data-cms="contactAddrLabel" data-label="Address label" data-group="5. Contact & Footer">Secretariat Address</strong>
                                <span id="contactAddress" data-cms="contactAddress" data-label="Address" data-group="5. Contact & Footer">Gairidhara-2, Kathmandu, Nepal</span>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3.5">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-amber-400">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <strong class="block text-white text-xs uppercase tracking-wider" data-cms="contactEmailLabel" data-label="Email label" data-group="5. Contact & Footer">Official Email</strong>
                                <a id="contactEmail" data-cms="contactEmail" data-label="Email" data-group="5. Contact & Footer" href="mailto:afna.diplomats@gmail.com" class="hover:text-white underline">afna.diplomats@gmail.com</a>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3.5">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-amber-400">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <strong class="block text-white text-xs uppercase tracking-wider" data-cms="contactPhoneLabel" data-label="Phone label" data-group="5. Contact & Footer">Contact Phone (Secretary)</strong>
                                <a id="contactPhone" data-cms="contactPhone" data-label="Phone" data-group="5. Contact & Footer" href="tel:+9779851030558" class="hover:text-white">+977-9851030558 (Amb. Ramesh Koirala)</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white/5 border border-white/10 rounded-2xl p-6 sm:p-8 shadow-2xl backdrop-blur">
                    <h3 class="text-lg sm:text-xl font-bold text-white mb-5" data-cms="formTitle" data-label="Form title" data-group="5. Contact & Footer">Send a Message to the Secretariat</h3>
                    <form name="afna-contact" method="POST" onsubmit="handleFormSubmit(event)" class="space-y-4">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-blue-200 uppercase mb-1">Full Name *</label>
                                <input type="text" name="name" required class="w-full bg-afna-dark/80 border border-blue-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-400" placeholder="Enter your name">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-blue-200 uppercase mb-1">Email Address *</label>
                                <input type="email" name="email" required class="w-full bg-afna-dark/80 border border-blue-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-400" placeholder="name@domain.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-blue-200 uppercase mb-1">Subject</label>
                            <input type="text" name="subject" class="w-full bg-afna-dark/80 border border-blue-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-400" placeholder="Inquiry / Event / Consultation">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-blue-200 uppercase mb-1">Message *</label>
                            <textarea name="message" rows="4" required class="w-full bg-afna-dark/80 border border-blue-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-400" placeholder="Write your message here..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-afna-accent hover:bg-blue-600 text-white text-sm font-bold py-3 rounded-lg transition shadow-md">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-bg text-slate-400 text-xs py-6 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left">
            <div>
                <p data-cms="footerText" data-label="Footer copyright" data-group="5. Contact & Footer">&copy; 2026 Association of Former Nepali Ambassadors (AFNA). Est. 2078 B.S. All Rights Reserved.</p>
            </div>
            <div class="flex flex-wrap justify-center items-center space-x-5">
                <a href="#hero" class="hover:text-white" data-cms="footerHome" data-label="Footer: Home" data-group="5. Contact & Footer">Home</a>
                <a href="#about" class="hover:text-white" data-cms="footerAbout" data-label="Footer: About Us" data-group="5. Contact & Footer">About Us</a>
                <button onclick="openWelcomePopup(0)" class="hover:text-white cursor-pointer" data-cms="footerPresident" data-label="Footer: President’s Message" data-group="5. Contact & Footer">President’s Message</button>
                <a href="#members" class="hover:text-white" data-cms="footerMembers" data-label="Footer: Members" data-group="5. Contact & Footer">Members</a>
                <a href="#news-events" class="hover:text-white" data-cms="footerNews" data-label="Footer: News & Events" data-group="5. Contact & Footer">News & Events</a>
                <a href="#gallery" class="hover:text-white" data-cms="footerGallery" data-label="Footer: Gallery" data-group="5. Contact & Footer">Gallery</a>
                <a id="cmsAdminLink" href="/admin" class="text-blue-400 hover:text-blue-300 font-semibold"><i class="fa-solid fa-lock me-1"></i>CMS Admin</a>
            </div>
        </div>
    </footer>

    <!-- MODAL 1: WELCOME POPUP (SUPPORTS UP TO 2 POPUPS WITH TABS & SEQUENTIAL FLOW) -->
    <div id="presidentModal" onclick="handleBackdropClick(event, 'presidentModal')" class="modal opacity-0 pointer-events-none fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative border border-blue-100 max-h-[90vh] overflow-y-auto">
            <button onclick="closeAllPopups()" aria-label="Close Popup" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center text-xl font-bold transition">&times;</button>
            
            <!-- Switcher Tabs (Shown only when 2 popups exist in CMS) -->
            <div id="popupTabs" class="hidden flex items-center space-x-2 mb-4 pr-8"></div>

            <!-- Header (Portrait + Title) -->
            <div id="popupHeader" class="flex items-center space-x-4 border-b border-slate-100 pb-4 pr-8">
                <img id="presPhoto" src="https://via.placeholder.com/120x120/0B3B8C/FFFFFF?text=President" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x120/0B3B8C/FFFFFF?text=AFNA';" alt="Avatar" class="w-16 h-16 rounded-full object-cover border-2 border-afna-primary shrink-0">
                <div>
                    <span id="presBadge" class="text-[10px] font-bold uppercase tracking-wider bg-afna-light text-afna-primary px-2.5 py-0.5 rounded-full">Message from the President</span>
                    <h3 id="presName" class="text-xl font-bold text-afna-dark mt-1">Amb. [President Name]</h3>
                    <p id="presTitle" class="text-xs text-slate-500">President, Association of Former Nepali Ambassadors (AFNA)</p>
                </div>
            </div>

            <!-- Uploaded Popup Banner / Notice / Flyer Image -->
            <div id="presBannerWrapper" class="hidden mt-4 rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                <img id="presBannerImg" src="" alt="AFNA Notice" class="w-full max-h-[70vh] object-contain mx-auto">
            </div>

            <!-- Message Text -->
            <div id="presBody" class="mt-5 space-y-3 text-sm text-slate-600 leading-relaxed font-serif"></div>

            <!-- Footer Actions -->
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <span id="popupCounter" class="text-xs text-slate-400 font-medium"></span>
                <div class="flex items-center space-x-2 ml-auto">
                    <button id="nextPopupBtn" onclick="advancePopup()" class="hidden bg-afna-accent hover:bg-afna-primary text-white text-xs font-bold px-4 py-2.5 rounded-lg transition">
                        Next Notice &rarr;
                    </button>
                    <button onclick="closeAllPopups()" class="bg-afna-primary hover:bg-afna-dark text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: MEMBER PROFILE POPUP -->
    <div id="dossierModal" onclick="handleBackdropClick(event, 'dossierModal')" class="modal opacity-0 pointer-events-none fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative border border-blue-100">
            <button onclick="closeModal('dossierModal')" aria-label="Close Member Profile" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center text-xl font-bold transition">&times;</button>
            
            <span class="text-[10px] font-bold uppercase tracking-wider bg-afna-light text-afna-primary px-2.5 py-1 rounded-full">Member Profile</span>
            <h3 id="modalName" class="text-xl sm:text-2xl font-bold text-afna-dark mt-2 pr-8">Ambassador Name</h3>
            <p id="modalPost" class="text-xs font-semibold text-afna-accent mt-0.5">Host Country | Tenure</p>

            <div class="mt-5 space-y-4 text-sm text-slate-600 border-t border-slate-100 pt-4">
                <div>
                    <strong class="text-slate-900 text-xs uppercase block">Background / Designation:</strong>
                    <span id="modalBackground" class="text-slate-700 font-medium">Role</span>
                </div>
                <div>
                    <strong class="text-slate-900 text-xs uppercase block mb-1">Diplomatic Biography:</strong>
                    <p id="modalBio" class="text-slate-700 text-xs sm:text-sm leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200/70"></p>
                </div>
            </div>

            <div class="mt-6 pt-3 border-t border-slate-100 flex justify-end">
                <button onclick="closeModal('dossierModal')" class="bg-afna-dark hover:bg-afna-primary text-white text-xs font-bold px-4 py-2 rounded-lg transition">Close Profile</button>
            </div>
        </div>
    </div>

    <!-- MODAL 3: GALLERY LIGHTBOX POPUP -->
    <div id="lightboxModal" onclick="handleBackdropClick(event, 'lightboxModal')" class="modal opacity-0 pointer-events-none fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-sm">
        <div class="max-w-4xl w-full relative">
            <button onclick="closeModal('lightboxModal')" aria-label="Close Gallery Preview" class="absolute -top-10 right-0 text-white hover:text-amber-400 text-3xl font-bold">&times;</button>
            <img id="lightboxImg" src="" alt="Gallery Preview" class="w-full max-h-[80vh] object-contain rounded-xl shadow-2xl mx-auto">
            <p id="lightboxCaption" class="text-white text-center text-sm font-medium mt-3"></p>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC + CMS DATA LOADER -->
    <script>
        let loadedMembers = [];
        let loadedPopups = [];
        let currentPopupIdx = 0;

        let heroPhotos = [];
        let currentHeroIdx = 0;
        let heroInterval = null;
        let heroRotationMs = 5000;
        let popupAuto = true, popupDelay = 350, loadedGallery = [];
        const AVATAR = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#cbd5e1"/><circle cx="50" cy="38" r="18" fill="#94a3b8"/><path d="M14 100c4-26 24-36 36-36s32 10 36 36z" fill="#94a3b8"/></svg>');

        const loadedFonts = new Set();
        function loadFont(f) {
            if (!f || loadedFonts.has(f)) return; loadedFonts.add(f);
            const l = document.createElement('link'); l.rel = 'stylesheet';
            l.href = 'https://fonts.googleapis.com/css2?family=' + encodeURIComponent(f).replace(/%20/g, '+') + ':wght@300;400;500;600;700;800&display=swap';
            document.head.appendChild(l);
        }
        function hexToRgb(x) {
            x = (x || '').replace('#', ''); if (x.length === 3) x = x.split('').map(c => c + c).join('');
            if (!/^[0-9a-f]{6}$/i.test(x)) return null; const n = parseInt(x, 16); return `${n >> 16 & 255} ${n >> 8 & 255} ${n & 255}`;
        }
        function applyTheme(t) {
            const r = document.documentElement.style;
            [['primary', '--c-primary'], ['dark', '--c-dark'], ['light', '--c-light'], ['accent', '--c-accent'], ['crimson', '--c-crimson']]
                .forEach(([k, v]) => { const c = hexToRgb(t[k]); if (c) r.setProperty(v, c); });
            [['pageBg', '--page-bg'], ['secA', '--sec-a'], ['secB', '--sec-b'], ['footerBg', '--footer-bg']]
                .forEach(([k, v]) => { if (t[k]) r.setProperty(v, t[k]); });
            [['fontHead', '--font-head', 'sans-serif'], ['fontBody', '--font-body', 'sans-serif'], ['fontSerif', '--font-serif', 'serif']]
                .forEach(([k, v, fb]) => { if (t[k]) { loadFont(t[k]); r.setProperty(v, `"${t[k]}",${fb}`); } });
        }
        function applyTexts(d) {
            const T = d.texts || {}, S = d.styles || {};
            document.querySelectorAll('[data-cms]').forEach(el => {
                const k = el.dataset.cms;
                if (T[k] != null) el.textContent = T[k];
                const s = S[k] || {};
                el.style.removeProperty('color');
                el.style.removeProperty('font-size');
                el.style.removeProperty('font-weight');
                el.style.removeProperty('font-style');
                el.style.removeProperty('font-family');
                if (s.color) el.style.color = s.color;
                if (s.size) el.style.fontSize = s.size + 'px';
                if (s.weight) el.style.fontWeight = s.weight;
                if (s.italic) el.style.fontStyle = 'italic';
                if (s.font) { loadFont(s.font); el.style.fontFamily = `"${s.font}",sans-serif`; }
            });
            document.querySelectorAll('.mobile-nav-link').forEach((a, i) => { const n = document.querySelector(`[data-cms="nav${i}"]`); if (n) a.textContent = n.textContent; });
            const em = document.getElementById('contactEmail'); em.href = 'mailto:' + em.textContent.trim();
            const ph = document.getElementById('contactPhone'); ph.href = 'tel:' + ((ph.textContent.match(/\+?[\d-]{7,}/) || [''])[0].replace(/-/g, ''));
        }

        function normalizeAssetPath(path) {
            if (!path) return '';
            const value = String(path).replace(/^\/assets\//, 'assets/');
            if (value.startsWith('/storage/images/')) {
                return window.AFNA_IMAGE_BASE_URL + value.slice('/storage/images'.length);
            }
            return value;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[character]);
        }

        async function loadSiteContent() {
            if (window.AFNA_EXPORTED_CONTENT) {
                renderSite(window.AFNA_EXPORTED_CONTENT);
                return;
            }
            try {
                const res = await fetch('data/content.json?v=' + Date.now());
                if (!res.ok) throw new Error('Failed to load CMS JSON');
                const data = await res.json();
                renderSite(data);
            } catch (err) {
                console.info('Website content file is unavailable; using the default page content.', err);
            }
        }

        function renderSite(data) {
            applyTheme(data.theme || {});
            applyTexts(data);
            const br = data.branding || {};
            if (br.site_title) document.title = br.site_title;
            if (br.logo) document.getElementById('brandLogoContainer').innerHTML = `<img src="${escapeHtml(normalizeAssetPath(br.logo))}" alt="Logo" class="w-full h-full object-contain">`;

            if (data.hero) {
                heroRotationMs = (parseInt(data.hero.rotation_seconds, 10) || 5) * 1000;
                const ov = document.getElementById('heroOverlay');
                if (data.hero.overlay != null) ov.style.opacity = (data.hero.overlay / 100);
                heroPhotos = (data.hero.photos || []).filter(p => p.image).map(p => ({ image: normalizeAssetPath(p.image), caption: p.caption || '' }));
                if (heroPhotos.length) initHeroSlider();
            }

            loadedPopups = (data.popups || []).filter(p => p && p.enabled !== false &&
                (p.popup_image || p.name || p.badge || (p.paragraphs && p.paragraphs.length))).slice(0, 2);
            popupAuto = data.popup_auto !== false;
            const delaySeconds = parseFloat(data.popup_delay);
            popupDelay = (Number.isFinite(delaySeconds) ? Math.max(0, delaySeconds) : 0.35) * 1000;
            if (data.objectives) document.getElementById('aboutObjectives').innerHTML = data.objectives.map(o => `<li>${escapeHtml(o.text || o)}</li>`).join('');

            // Executive Committee
            if (data.executive_committee) {
                const badgeMap = {
                    primary: 'bg-afna-primary',
                    accent: 'bg-afna-accent',
                    dark: 'bg-afna-dark',
                    slate: 'bg-slate-700'
                };
                const grid = document.getElementById('execCommitteeGrid');
                grid.innerHTML = data.executive_committee.map(exec => {
                    const bgClass = badgeMap[exec.badge_color] || 'bg-afna-primary';
                    const clickAttr = exec.is_president ? `onclick="openWelcomePopup(0)"` : '';
                    const cursorClass = exec.is_president ? 'cursor-pointer group' : '';
                    const hintHtml = exec.is_president ? `<p class="text-[11px] text-afna-primary font-semibold mt-2 group-hover:underline">Read Message &rarr;</p>` : '';
                    return `
                        <div ${clickAttr} class="bg-white border border-slate-200 rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition ${cursorClass}">
                            <div class="w-24 h-24 rounded-full mx-auto bg-blue-100 border-4 border-afna-light overflow-hidden mb-4">
                                <img src="${escapeHtml(normalizeAssetPath(exec.photo))}" onerror="this.onerror=null;this.src=AVATAR" alt="${escapeHtml(exec.name)}" class="w-full h-full object-cover">
                            </div>
                            <span class="inline-block ${bgClass} text-white text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full mb-2">${escapeHtml(exec.role)}</span>
                            <h4 class="text-base font-bold text-slate-900">${escapeHtml(exec.name)}</h4>
                            <p class="text-xs text-slate-500 mt-1">${escapeHtml(exec.subtitle)}</p>
                            ${hintHtml}
                        </div>
                    `;
                }).join('');
            }

            // Members Directory
            if (data.members && data.members.length > 0) {
                loadedMembers = data.members;
                const track = document.getElementById('marqueeTrack');
                track.innerHTML = data.members.map((m, realIndex) => {
                    return `
                        <div class="ambassador-card w-[300px] sm:w-[340px] flex-shrink-0 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col justify-between"
                             data-name="${escapeHtml((m.name || '').toLowerCase())}" data-country="${escapeHtml((m.host_mission || '').toLowerCase())}">
                            <div>
                                <div class="h-32 bg-gradient-to-r ${escapeHtml(m.gradient || 'from-afna-primary to-afna-dark')} relative p-4 flex items-start justify-between">
                                    <div class="text-white z-10 pr-2">
                                        <span class="text-[10px] text-blue-200 font-medium block">${escapeHtml(m.host_label || 'Host Mission')}</span>
                                        <h4 class="text-sm font-bold leading-tight mt-0.5">${escapeHtml(m.host_mission)}</h4>
                                    </div>
                                    <span class="bg-white/20 backdrop-blur text-white text-[9px] font-bold uppercase px-2 py-0.5 rounded-full">
                                        ${escapeHtml(m.badge || 'Envoy')}
                                    </span>
                                </div>
                                <div class="p-5 relative pt-0">
                                    <div class="w-16 h-16 rounded-xl bg-slate-200 border-2 border-white shadow-md absolute -top-8 left-5 overflow-hidden">
                                        <img src="${escapeHtml(normalizeAssetPath(m.photo))}" onerror="this.onerror=null;this.src=AVATAR" alt="${escapeHtml(m.name)}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="pt-10">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900">${escapeHtml(m.short_name || m.name)}</h3>
                                        <p class="text-xs text-afna-primary font-bold uppercase tracking-wider mt-0.5">${escapeHtml(m.role_line)}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(m.sub_line)}</p>
                                        <p class="text-xs text-slate-600 mt-3 leading-relaxed line-clamp-3">${escapeHtml(m.summary)}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="px-5 pb-4 pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[11px] bg-afna-light text-afna-primary px-2 py-0.5 rounded font-semibold">${escapeHtml(m.tag)}</span>
                                <button onclick="openMemberByIndex(${realIndex})" class="text-xs text-afna-primary font-bold hover:underline flex items-center">
                                    Read Full Bio &rarr;
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // News & Events
            if (data.news_events) {
                const headerStyles = {
                    primary: 'bg-afna-primary text-white',
                    dark: 'bg-afna-dark text-white',
                    accent: 'bg-afna-accent text-white'
                };
                const newsGrid = document.getElementById('newsEventsGrid');
                newsGrid.innerHTML = data.news_events.map(item => {
                    const hClass = headerStyles[item.header_style] || 'bg-afna-primary text-white';
                    const badgeClass = item.header_style === 'dark' ? 'bg-amber-500 text-slate-900' : 'bg-white/20 text-white';
                    const targetAttr = item.external ? 'target="_blank" rel="noopener"' : '';
                    const extIcon = item.external ? '<i class="fa-solid fa-arrow-up-right-from-square ms-1.5"></i>' : '';
                    return `
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                            ${item.photo ? `<img src="${escapeHtml(normalizeAssetPath(item.photo))}" alt="${escapeHtml(item.title)}" class="w-full h-40 object-cover">` : ''}
                            <div>
                                <div class="p-6 ${hClass}">
                                    <span class="text-[10px] ${badgeClass} px-2.5 py-0.5 rounded font-bold uppercase tracking-wider">${escapeHtml(item.category)}</span>
                                    <h3 class="text-lg sm:text-xl font-bold mt-2">${escapeHtml(item.title)}</h3>
                                    <p class="text-xs text-blue-200 mt-2"><i class="fa-solid ${escapeHtml(item.icon || 'fa-newspaper')} me-1"></i> ${escapeHtml(item.meta)}</p>
                                </div>
                                <div class="p-6">
                                    <p class="text-sm text-slate-600 leading-relaxed">${escapeHtml(item.description)}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-6">
                                <a href="${escapeHtml(item.link_url)}" ${targetAttr} class="inline-flex items-center text-xs font-bold text-afna-primary hover:underline">
                                    ${escapeHtml(item.link_text)} ${extIcon}
                                </a>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // Gallery
            if (data.gallery) {
                const galGrid = document.getElementById('galleryGrid');
                loadedGallery = data.gallery;
                galGrid.innerHTML = data.gallery.map((g, gi) => {
                    const imgPath = escapeHtml(normalizeAssetPath(g.image));
                    return `
                        <div data-gallery-index="${gi}" class="group relative rounded-2xl overflow-hidden shadow-sm border border-slate-200 bg-white cursor-pointer h-64">
                            <img src="${imgPath}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80';" alt="${escapeHtml(g.title)}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-afna-dark/90 via-transparent to-transparent opacity-90 flex items-end p-5">
                                <div class="text-white">
                                    <span class="text-[10px] uppercase tracking-wider text-blue-300 font-bold">${escapeHtml(g.tag)}</span>
                                    <h4 class="text-sm font-bold mt-0.5">${escapeHtml(g.title)}</h4>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
                galGrid.querySelectorAll('[data-gallery-index]').forEach(card => {
                    card.addEventListener('click', () => {
                        const item = loadedGallery[Number(card.dataset.galleryIndex)];
                        if (item) openLightbox(normalizeAssetPath(item.image), item.title);
                    });
                });
            }

        }

        window.addEventListener('message', event => {
            if (event.source !== window.parent || event.origin !== window.location.origin ||
                !event.data || event.data.type !== 'afna-cms-preview') return;
            renderSite(event.data.content);
        });

        // HERO ROTATING SLIDER LOGIC
        function initHeroSlider() {
            const container = document.getElementById('heroSlidesContainer');
            const dotsContainer = document.getElementById('heroDots');
            const prevBtn = document.getElementById('heroPrevBtn');
            const nextBtn = document.getElementById('heroNextBtn');

            if (!heroPhotos.length) return;

            container.innerHTML = heroPhotos.map((item, idx) => `
                <img src="${escapeHtml(item.image)}"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1920&q=80';"
                     alt="${escapeHtml(item.caption || 'AFNA Group Photo ' + (idx + 1))}"
                     class="hero-slide absolute inset-0 w-full h-full object-cover object-center ${idx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-105'}">
            `).join('');

            if (heroPhotos.length > 1) {
                prevBtn.classList.remove('hidden');
                prevBtn.classList.add('flex');
                nextBtn.classList.remove('hidden');
                nextBtn.classList.add('flex');

                dotsContainer.innerHTML = heroPhotos.map((_, idx) => `
                    <button onclick="goToHeroSlide(${idx})" aria-label="Slide ${idx + 1}"
                        class="hero-dot h-2 rounded-full transition-all duration-300 ${idx === 0 ? 'w-7 bg-white' : 'w-2 bg-white/50 hover:bg-white/80'}"></button>
                `).join('');

                startHeroAutoRotation();
            } else {
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
                dotsContainer.innerHTML = '';
            }
        }

        function updateHeroSlideUI() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-dot');
            slides.forEach((slide, idx) => {
                if (idx === currentHeroIdx) {
                    slide.classList.remove('opacity-0', 'scale-105');
                    slide.classList.add('opacity-100', 'scale-100');
                } else {
                    slide.classList.remove('opacity-100', 'scale-100');
                    slide.classList.add('opacity-0', 'scale-105');
                }
            });
            dots.forEach((dot, idx) => {
                if (idx === currentHeroIdx) {
                    dot.classList.remove('w-2', 'bg-white/50');
                    dot.classList.add('w-7', 'bg-white');
                } else {
                    dot.classList.remove('w-7', 'bg-white');
                    dot.classList.add('w-2', 'bg-white/50');
                }
            });
        }

        function changeHeroSlide(step) {
            if (heroPhotos.length <= 1) return;
            currentHeroIdx = (currentHeroIdx + step + heroPhotos.length) % heroPhotos.length;
            updateHeroSlideUI();
            startHeroAutoRotation();
        }

        function goToHeroSlide(index) {
            currentHeroIdx = index;
            updateHeroSlideUI();
            startHeroAutoRotation();
        }

        function startHeroAutoRotation() {
            if (heroInterval) clearInterval(heroInterval);
            if (heroPhotos.length <= 1) return;
            heroInterval = setInterval(() => {
                currentHeroIdx = (currentHeroIdx + 1) % heroPhotos.length;
                updateHeroSlideUI();
            }, heroRotationMs);
        }

        // WELCOME POPUPS LOGIC (UP TO 2 POPUPS)
        function openWelcomePopup(index = 0) {
            if (!loadedPopups || loadedPopups.length === 0) return;
            currentPopupIdx = Math.max(0, Math.min(index, loadedPopups.length - 1));
            const p = loadedPopups[currentPopupIdx];

            // Tabs if 2 popups exist
            const tabsEl = document.getElementById('popupTabs');
            if (loadedPopups.length > 1) {
                tabsEl.classList.remove('hidden');
                tabsEl.innerHTML = loadedPopups.map((item, idx) => `
                    <button onclick="openWelcomePopup(${idx})"
                        class="text-xs font-bold px-3 py-1.5 rounded-lg transition ${idx === currentPopupIdx ? 'bg-afna-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                        ${idx + 1}. ${escapeHtml(item.badge || item.name || 'Notice ' + (idx + 1))}
                    </button>
                `).join('');
            } else {
                tabsEl.classList.add('hidden');
            }

            // Avatar / Photo
            const presPhotoEl = document.getElementById('presPhoto');
            if (p.photo && p.photo.trim() !== '') {
                presPhotoEl.src = normalizeAssetPath(p.photo);
                presPhotoEl.classList.remove('hidden');
            } else {
                presPhotoEl.classList.add('hidden');
            }

            document.getElementById('presBadge').innerText = p.badge || 'Official Notice';
            document.getElementById('presName').innerText = p.name || '';
            const titleEl = document.getElementById('presTitle');
            titleEl.innerText = p.title || '';
            titleEl.style.display = p.title ? 'block' : 'none';

            document.getElementById('popupHeader').style.display = (p.name || p.badge || p.photo || p.title) ? 'flex' : 'none';

            // Uploaded Banner / Flyer Image
            const bannerWrap = document.getElementById('presBannerWrapper');
            const bannerImg = document.getElementById('presBannerImg');
            if (p.popup_image && p.popup_image.trim() !== '') {
                bannerImg.src = normalizeAssetPath(p.popup_image);
                bannerWrap.classList.remove('hidden');
            } else {
                bannerWrap.classList.add('hidden');
            }

            // Message Body
            const bodyParts = [];
            if (p.greeting) bodyParts.push(`<p>${escapeHtml(p.greeting)}</p>`);
            if (Array.isArray(p.paragraphs)) {
                p.paragraphs.forEach(para => {
                    if (para && para.trim()) bodyParts.push(`<p>${escapeHtml(para)}</p>`);
                });
            }
            if (p.sign_off) {
                bodyParts.push(`<p class="font-sans font-bold text-afna-dark pt-2">Warm regards,<br>${escapeHtml(p.sign_off)}</p>`);
            }
            const bodyEl = document.getElementById('presBody');
            bodyEl.innerHTML = bodyParts.join('');
            bodyEl.style.display = bodyParts.length ? 'block' : 'none';

            // Counter & Next Button
            const counterEl = document.getElementById('popupCounter');
            const nextBtn = document.getElementById('nextPopupBtn');
            if (loadedPopups.length > 1) {
                counterEl.innerText = `Notice ${currentPopupIdx + 1} of ${loadedPopups.length}`;
                if (currentPopupIdx < loadedPopups.length - 1) {
                    nextBtn.classList.remove('hidden');
                } else {
                    nextBtn.classList.add('hidden');
                }
            } else {
                counterEl.innerText = '';
                nextBtn.classList.add('hidden');
            }

            openModal('presidentModal');
        }

        function advancePopup() {
            if (currentPopupIdx < loadedPopups.length - 1) {
                openWelcomePopup(currentPopupIdx + 1);
            } else {
                closeAllPopups();
            }
        }

        function closeAllPopups() {
            closeModal('presidentModal');
        }

        function openMemberByIndex(idx) {
            const m = loadedMembers[idx];
            if (!m) return;
            document.getElementById('modalName').innerText = m.name;
            document.getElementById('modalPost').innerText = m.full_post || m.host_mission;
            document.getElementById('modalBackground').innerText = m.role_line;
            document.getElementById('modalBio').innerText = m.bio;
            openModal('dossierModal');
        }

        // Modal Controls
        function openModal(modalID) {
            const modal = document.getElementById(modalID);
            if (!modal) return;
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('modal-active');
        }

        function closeModal(modalID) {
            const modal = document.getElementById(modalID);
            if (!modal) return;
            modal.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('modal-active');
        }

        function handleBackdropClick(event, modalID) {
            if (event.target.id === modalID) {
                if (modalID === 'presidentModal') closeAllPopups();
                else closeModal(modalID);
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['presidentModal', 'dossierModal', 'lightboxModal'].forEach(id => closeModal(id));
            }
        });

        window.addEventListener('DOMContentLoaded', async () => {
            await loadSiteContent();
            if (!new URLSearchParams(location.search).has('preview') && popupAuto) {
                setTimeout(() => openWelcomePopup(0), popupDelay);
            }
        });

        // Active Navigation Highlighting
        const sections = document.querySelectorAll("section");
        const navLinks = document.querySelectorAll(".nav-link");
        window.addEventListener("scroll", () => {
            let current = "";
            sections.forEach(section => {
                if (pageYOffset >= section.offsetTop - 120) {
                    current = section.getAttribute("id");
                }
            });
            navLinks.forEach(link => {
                link.classList.remove("active");
                if (link.getAttribute("href") === "#" + current) {
                    link.classList.add("active");
                }
            });
        });

        function openLightbox(imgSrc, caption) {
            document.getElementById('lightboxImg').src = imgSrc;
            document.getElementById('lightboxCaption').innerText = caption;
            openModal('lightboxModal');
        }

        function filterAmbassadors() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.ambassador-card').forEach(card => {
                const match = card.dataset.name.includes(query) || card.dataset.country.includes(query);
                card.style.display = match ? 'flex' : 'none';
            });
            document.getElementById('marqueeContainer').scrollTo({ left: 0, behavior: 'smooth' });
        }

        function scrollCarousel(direction) {
            const container = document.getElementById('marqueeContainer');
            const firstVisibleCard = [...container.querySelectorAll('.ambassador-card')]
                .find(card => card.style.display !== 'none');
            const cardWidth = firstVisibleCard
                ? firstVisibleCard.getBoundingClientRect().width + 20
                : 360;
            container.scrollBy({ left: direction === 'left' ? -cardWidth : cardWidth, behavior: 'smooth' });
        }

        async function handleFormSubmit(e) {
            e.preventDefault();
            const f = e.target, btn = f.querySelector('button[type=submit]'), old = btn.textContent;
            btn.disabled = true; btn.textContent = 'Sending…';
            try {
                const r = await fetch('{{ route('contact.store') }}', { method: 'POST', headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                    body: JSON.stringify(Object.fromEntries(new FormData(f))) });
                const j = await r.json();
                if (!r.ok) throw new Error(j.message || Object.values(j.errors || {}).flat()[0] || 'Please check the form and try again.');
                alert(j.notice || 'Thank you! Your message has been sent to the AFNA Secretariat.'); f.reset();
            } catch (err) { alert('Sorry, the message could not be sent. ' + (err.message || '')); }
            btn.disabled = false; btn.textContent = old;
        }

    </script>
    <script>
        window.AFNA_IMAGE_BASE_URL = {{ Illuminate\Support\Js::from(App\Support\PublicImageUrl::baseUrl()) }};
        window.AFNA_EXPORTED_CONTENT = {{ Illuminate\Support\Js::from($siteContent) }};
    </script>
</body>
</html>