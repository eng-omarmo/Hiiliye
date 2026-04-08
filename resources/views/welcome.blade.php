<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiiliye | The Premium Super App Ecosystem — Somalia's Trusted Marketplace</title>
    <meta name="description" content="Hiiliye: Shop, eat, pay & grow. Somalia's first all-in-one super app with escrow protection, verified vendors, and instant delivery.">
    <!-- Tailwind + Fonts + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background: #fafcff;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
        }

        .hero-bg {
            background: radial-gradient(ellipse 80% 50% at 20% 40%, rgba(99, 102, 241, 0.08), transparent),
                radial-gradient(ellipse 60% 50% at 90% 60%, rgba(16, 185, 129, 0.05), transparent);
        }

        .glass-card-premium {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.05);
        }

        .hover-lift {
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .hover-lift:hover {
            transform: translateY(-6px);
        }

        .stat-number {
            font-feature-settings: "tnum";
            font-variant-numeric: tabular-nums;
        }

        @keyframes soft-float {
            0% {
                transform: translateY(0px);
            }

            100% {
                transform: translateY(-6px);
            }
        }

        .animate-float {
            animation: soft-float 4s infinite alternate ease-in-out;
        }

        .scroll-to-top {
            transition: all 0.2s ease;
        }

        .step-card {
            transition: all 0.25s;
        }

        .step-card:hover .step-icon {
            transform: scale(1.05);
            background: #4f46e5;
            color: white;
        }
    </style>
</head>

<body class="text-slate-800 antialiased">

    <!-- Mobile menu overlay + Navigation -->
    <nav class="fixed w-full z-50 glass-nav shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-gradient-to-br from-indigo-600 to-indigo-500 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-indigo-200">H</div>
                    <span class="text-2xl font-black tracking-tight text-slate-800">Hiiliye</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8 font-semibold text-slate-600">
                    <a href="#features" class="hover:text-indigo-600 transition-colors text-sm">Features</a>
                    <a href="#how-it-works" class="hover:text-indigo-600 transition-colors text-sm">How it works</a>
                    <a href="#vendors" class="hover:text-indigo-600 transition-colors text-sm">For Vendors</a>
                    <a href="#security-trust" class="hover:text-indigo-600 transition-colors text-sm">Trust</a>
                    <a href="#mission-values" class="hover:text-indigo-600 transition-colors text-sm">Mission</a>
                    <a href="#faq" class="hover:text-indigo-600 transition-colors text-sm">FAQ</a>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    <a href="#download-app" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-bold text-sm hover:bg-indigo-700 transition-all shadow-md shadow-indigo-200 hover:shadow-lg hover:scale-[1.02]">Download App</a>
                </div>

                <!-- Hamburger (Mobile) -->
                <button id="menuBtn" class="block md:hidden text-slate-700 focus:outline-none text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileMenu" class="fixed inset-0 bg-white/95 backdrop-blur-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out md:hidden">
            <div class="flex justify-end p-6">
                <button id="closeMenuBtn" class="text-2xl text-slate-700"><i class="fas fa-times"></i></button>
            </div>
            <div class="flex flex-col items-center gap-8 mt-10 text-xl font-semibold text-slate-700">
                <a href="#features" class="hover:text-indigo-600">Features</a>
                <a href="#how-it-works" class="hover:text-indigo-600">How it works</a>
                <a href="#vendors" class="hover:text-indigo-600">For Vendors</a>
                <a href="#security-trust" class="hover:text-indigo-600">Trust</a>
                <a href="#mission-values" class="hover:text-indigo-600">Mission</a>
                <a href="#faq" class="hover:text-indigo-600">FAQ</a>
                <a href="#download-app" class="mt-4 bg-indigo-600 text-white px-8 py-3 rounded-full font-bold text-lg w-48 text-center">Download App</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-20 pb-32 overflow-hidden hero-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-indigo-600 uppercase bg-indigo-50 rounded-full">Somalia's First Super App</span>
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 mb-8 leading-[1.1] tracking-tight">
                Hiiliye: Shop, Eat, Pay & Grow, <span class="text-indigo-600">All in One Place.</span>
            </h1>
            <p class="text-xl text-slate-600 mb-10 leading-relaxed max-w-3xl mx-auto">
                Experience secure shopping with verified vendors, instant delivery, and seamless payments. Hiiliye is building a trusted digital economy for everyone.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#download" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 text-lg">Download the Hiiliye App</a>
                <a href="mailto:contact@hiiliye.com" class="px-8 py-4 bg-white text-slate-900 font-bold rounded-2xl border border-slate-200 hover:border-indigo-600 hover:text-indigo-600 transition-all text-lg">Become a Verified Vendor</a>
            </div>
        </div>

        <!-- Background Decoration -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-0 pointer-events-none opacity-40">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-200 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-violet-200 rounded-full blur-[120px]"></div>
        </div>
    </section>

    <!-- Partner Logos / Social Proof -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h3 class="text-xl font-semibold text-slate-500 mb-10">Trusted by leading businesses and organizations in Somalia</h3>
            <div class="flex flex-wrap justify-center items-center gap-x-16 gap-y-8 opacity-70">
                <!-- Placeholder for Partner Logos -->
                <img src="https://via.placeholder.com/120x40?text=Partner+Logo+1" alt="Partner Logo 1" class="h-10">
                <img src="https://via.placeholder.com/120x40?text=Partner+Logo+2" alt="Partner Logo 2" class="h-10">
                <img src="https://via.placeholder.com/120x40?text=Partner+Logo+3" alt="Partner Logo 3" class="h-10">
                <img src="https://via.placeholder.com/120x40?text=Partner+Logo+4" alt="Partner Logo 4" class="h-10">
                <img src="https://via.placeholder.com/120x40?text=Partner+Logo+5" alt="Partner Logo 5" class="h-10">
            </div>
        </div>
    </section>

    <!-- Features Section: Safer Way to Transact (Enhanced) -->
    <section id="features" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div>
                    <span class="text-indigo-600 font-bold text-sm uppercase tracking-wider">🔒 Trust layer</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight mt-3">A safer way to <span class="text-indigo-600">transact</span></h2>
                    <p class="text-lg text-slate-600 max-w-2xl mt-4">No scams, no hidden fees. Escrow protects buyers & sellers — only release payment when you're satisfied.</p>
                </div>
                <div class="flex gap-5">
                    <div class="text-center px-7 py-4 rounded-2xl bg-white shadow-sm border border-slate-100">
                        <div class="text-3xl font-black text-slate-800">0.1%</div>
                        <div class="text-xs font-bold text-slate-400">Platform Fee</div>
                    </div>
                    <div class="text-center px-7 py-4 rounded-2xl bg-white shadow-sm border border-slate-100">
                        <div class="text-3xl font-black text-slate-800">✓ Escrow</div>
                        <div class="text-xs font-bold text-slate-400">Every Order</div>
                    </div>
                </div>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-slate-100">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-2xl mb-6 group-hover:bg-indigo-600 transition-all">✅</div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-indigo-600">Verified Only</h4>
                    <p class="text-slate-500 leading-relaxed">Strict KYC & document verification — every vendor is legit, background-checked.</p>
                </div>
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-slate-100">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-2xl mb-6 group-hover:bg-indigo-600 transition-all">⚖️</div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-indigo-600">Escrow Protection</h4>
                    <p class="text-slate-500 leading-relaxed">Funds held securely. Release only after you confirm receipt — chargeback fraud eliminated.</p>
                </div>
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-slate-100">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-2xl mb-6 group-hover:bg-indigo-600 transition-all">🚚</div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-indigo-600">Smart Logistics</h4>
                    <p class="text-slate-500 leading-relaxed">Real-time tracking, delivery insurance, and route optimization across Somalia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Hiiliye Ecosystem Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight mb-12">The Hiiliye <span class="text-indigo-600">Ecosystem</span></h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Customer App -->
                <div class="group p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-indigo-100 transition-all">
                    <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform"><i class="fas fa-mobile-alt text-white"></i></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Customer App</h3>
                    <p class="text-slate-600 mb-8 leading-relaxed">
                        A beautiful interface for customers to discover, browse, and buy products from verified vendors with ease and security.
                    </p>
                    <ul class="space-y-4 text-slate-500 font-medium">
                        <li class="flex items-center gap-3"><span class="text-indigo-600">✓</span> Smart Search & Filters</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-600">✓</span> Secure Checkout</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-600">✓</span> Order Tracking</li>
                    </ul>
                </div>

                <!-- Vendor Portal -->
                <div class="group p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-indigo-100 transition-all">
                    <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform"><i class="fas fa-store text-white"></i></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Vendor Portal</h3>
                    <p class="text-slate-600 mb-8 leading-relaxed">
                        The command center for vendors to manage their listings, track orders, and scale their business with advanced tools.
                    </p>
                    <ul class="space-y-4 text-slate-500 font-medium">
                        <li class="flex items-center gap-3"><span class="text-emerald-600">✓</span> Product Management</li>
                        <li class="flex items-center gap-3"><span class="text-emerald-600">✓</span> Order Fulfillment</li>
                        <li class="flex items-center gap-3"><span class="text-emerald-600">✓</span> Sales Analytics</li>
                    </ul>
                </div>

                <!-- Admin Portal -->
                <div class="group p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-indigo-100 transition-all">
                    <div class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform"><i class="fas fa-shield-alt text-white"></i></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Admin Portal</h3>
                    <p class="text-slate-600 mb-8 leading-relaxed">
                        A centralized hub for platform governance, ensuring trust, resolving conflicts, and maintaining the marketplace's integrity.
                    </p>
                    <ul class="space-y-4 text-slate-500 font-medium">
                        <li class="flex items-center gap-3"><span class="text-slate-900">✓</span> User Verification</li>
                        <li class="flex items-center gap-3"><span class="text-slate-900">✓</span> Conflict Resolution</li>
                        <li class="flex items-center gap-3"><span class="text-slate-900">✓</span> System Monitoring</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- App Mockups/Screenshots Section -->
    <section id="app-showcase" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight mb-12">See Hiiliye in Action</h2>
            <p class="text-lg text-slate-600 mb-16 max-w-3xl mx-auto">
                A glimpse into the intuitive design and powerful features across our customer and vendor applications.
            </p>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-slate-100 rounded-3xl p-8 flex items-center justify-center h-96">
                    <p class="text-slate-500 text-xl">Customer App Screenshot Placeholder</p>
                </div>
                <div class="bg-slate-100 rounded-3xl p-8 flex items-center justify-center h-96">
                    <p class="text-slate-500 text-xl">Vendor Portal Screenshot Placeholder</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works (step-by-step) -->
    <section id="how-it-works" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight mb-12">How Hiiliye Works</h2>
            <p class="text-lg text-slate-600 mb-16 max-w-3xl mx-auto">
                Getting started with Hiiliye is simple, whether you're looking to shop or sell.
            </p>

            <div class="grid md:grid-cols-2 gap-12 text-left">
                <!-- For Customers -->
                <div>
                    <h3 class="text-3xl font-bold text-slate-900 mb-8">For Customers</h3>
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg">1</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">Discover & Browse</h4>
                                <p class="text-slate-600">Explore a wide range of products and services from verified local vendors.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg">2</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">Secure Purchase</h4>
                                <p class="text-slate-600">Make payments confidently with our built-in escrow protection system.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg">3</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">Receive & Review</h4>
                                <p class="text-slate-600">Get instant delivery and rate your experience to help others.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- For Vendors -->
                <div>
                    <h3 class="text-3xl font-bold text-slate-900 mb-8">For Vendors</h3>
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-emerald-600 text-white rounded-full flex items-center justify-center font-bold text-lg">1</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">Register & Verify</h4>
                                <p class="text-slate-600">Join our platform and get verified to build trust with your customers.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-emerald-600 text-white rounded-full flex items-center justify-center font-bold text-lg">2</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">List Products/Services</h4>
                                <p class="text-slate-600">Easily create and manage your listings through the Vendor Portal.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 flex-shrink-0 bg-emerald-600 text-white rounded-full flex items-center justify-center font-bold text-lg">3</div>
                            <div>
                                <h4 class="text-xl font-semibold text-slate-900 mb-2">Sell & Grow</h4>
                                <p class="text-slate-600">Reach a wider audience, fulfill orders, and track your business growth.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Become a Vendor Section (dedicated CTA) -->
    <section id="vendors" class="py-20 bg-gradient-to-r from-indigo-50 to-emerald-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <div class="max-w-3xl mx-auto">
                <i class="fas fa-store text-5xl text-indigo-600 mb-4"></i>
                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight">Grow your business with Hiiliye</h2>
                <p class="text-lg text-slate-600 mt-4 mb-8">Join Somalia's fastest-growing super app. Zero upfront cost, low commission, and millions of potential customers.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <button class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg flex items-center gap-2"><i class="fas fa-chart-line"></i> Become a Vendor</button>
                    <button class="bg-white text-slate-800 px-8 py-4 rounded-2xl font-bold border border-slate-200 hover:shadow-md transition-all flex items-center gap-2"><i class="fas fa-headset"></i> Contact Sales</button>
                </div>
                <p class="text-sm text-slate-500 mt-6">✓ Free onboarding ✓ Dashboard analytics ✓ Marketing tools</p>
            </div>
        </div>
    </section>

    <!-- Our Mission & Values Section -->
    <section id="mission-values" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight mb-12">Our Mission & Values</h2>
            <p class="text-lg text-slate-600 mb-16 max-w-3xl mx-auto">
                At Hiiliye, we are driven by a commitment to empower communities and foster a thriving digital economy in Somalia.
            </p>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-white border border-slate-100 shadow-sm">
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-hand-holding-heart text-indigo-600"></i></div>
                    <h3 class="text-xl font-bold mb-3">Empowerment</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Providing tools and opportunities for individuals and businesses to grow and succeed.
                    </p>
                </div>
                <div class="p-8 rounded-3xl bg-white border border-slate-100 shadow-sm">
                    <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-shield-alt text-emerald-600"></i></div>
                    <h3 class="text-xl font-bold mb-3">Trust & Integrity</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Building a secure and transparent platform where users can transact with confidence.
                    </p>
                </div>
                <div class="p-8 rounded-3xl bg-white border border-slate-100 shadow-sm">
                    <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-users text-rose-600"></i></div>
                    <h3 class="text-xl font-bold mb-3">Community Focus</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Fostering connections and supporting the local economy through innovation.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Security & Trust Section -->
    <section id="security-trust" class="py-24 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight mb-12">Your Trust, Our Priority.</h2>
            <p class="text-lg text-slate-400 mb-16 max-w-3xl mx-auto">
                Hiiliye is built on a foundation of security and transparency, ensuring every transaction is safe and every user is protected.
            </p>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-white/5 border border-white/10">
                    <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-handshake text-white"></i></div>
                    <h3 class="text-xl font-bold mb-3">Escrow Protection</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Funds are held securely until you confirm satisfaction, protecting both buyers and sellers.
                    </p>
                </div>
                <div class="p-8 rounded-3xl bg-white/5 border border-white/10">
                    <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-user-check text-white"></i></div>
                    <h3 class="text-xl font-bold mb-3">Verified Vendors</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Every vendor undergoes a rigorous verification process to ensure quality and reliability.
                    </p>
                </div>
                <div class="p-8 rounded-3xl bg-white/5 border border-white/10">
                    <div class="w-16 h-16 bg-rose-600 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto"><i class="fas fa-lock text-white"></i></div>
                    <h3 class="text-xl font-bold mb-3">Secure Transactions</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Advanced encryption and fraud detection protect your personal and financial information.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Download App Section -->
    <section id="download-app" class="py-24 bg-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-8">Get the Hiiliye App Today!</h2>
            <p class="text-xl text-indigo-100 mb-12 max-w-3xl mx-auto">
                Join thousands of users experiencing the future of commerce in Somalia. Available on your favorite app stores.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="#" class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold text-lg flex items-center gap-3 hover:bg-slate-100 transition-all shadow-lg">
                    <i class="fab fa-apple text-2xl"></i> App Store
                </a>
                <a href="#" class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold text-lg flex items-center gap-3 hover:bg-slate-100 transition-all shadow-lg">
                    <i class="fab fa-google-play text-2xl"></i> Google Play
                </a>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer class="bg-slate-900 pb-12 pt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 text-white/70">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold">H</div><span class="text-white text-xl font-black">Hiiliye</span>
                    </div>
                    <p class="text-sm leading-relaxed">Building the future of commerce in Somalia. Verified, secure, fast.</p>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-4">Company</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-indigo-400">About Us</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Careers</a></li>
                        <li><a href="mailto:contact@hiiliye.com" class="hover:text-indigo-400">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-4">Platform</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-indigo-400">Features</a></li>
                        <li><a href="#how-it-works" class="hover:text-indigo-400">How it Works</a></li>
                        <li><a href="#vendors" class="hover:text-indigo-400">For Vendors</a></li>
                        <li><a href="#security-trust" class="hover:text-indigo-400">Security & Trust</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-4">Legal</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-indigo-400">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>© 2026 Hiiliye Inc. All rights reserved. Built for Somalia's digital economy.</p>
                <div class="flex gap-5 mt-4 md:mt-0"><a href="#" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a><a href="#" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a><a href="#" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-linkedin-in"></i></a><a href="#" class="text-slate-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a></div>
            </div>
        </div>
    </footer>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold tracking-tight text-center mb-16">Frequently Asked Questions</h2>

            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 text-lg font-semibold text-left text-slate-900 bg-slate-50 hover:bg-slate-100 transition-colors duration-200" onclick="toggleFAQ(this)">
                        What is Hiiliye?
                        <span class="text-slate-500 text-xl transform transition-transform duration-200"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="p-6 pt-0 text-slate-600 leading-relaxed hidden">
                        Hiiliye is Somalia's first super app, combining a marketplace for products and services, food delivery, and secure payment solutions all in one platform.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 text-lg font-semibold text-left text-slate-900 bg-slate-50 hover:bg-slate-100 transition-colors duration-200" onclick="toggleFAQ(this)">
                        How does escrow protection work?
                        <span class="text-slate-500 text-xl transform transition-transform duration-200"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="p-6 pt-0 text-slate-600 leading-relaxed hidden">
                        With escrow protection, your payment is held securely by Hiiliye and is only released to the vendor once you confirm that you have received your order and are satisfied. This protects both buyers and sellers.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 text-lg font-semibold text-left text-slate-900 bg-slate-50 hover:bg-slate-100 transition-colors duration-200" onclick="toggleFAQ(this)">
                        How can I become a verified vendor?
                        <span class="text-slate-500 text-xl transform transition-transform duration-200"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="p-6 pt-0 text-slate-600 leading-relaxed hidden">
                        To become a verified vendor, you need to register on our platform and complete our KYC (Know Your Customer) and document verification process. This ensures trust and reliability within our marketplace.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button class="w-full flex justify-between items-center p-6 text-lg font-semibold text-left text-slate-900 bg-slate-50 hover:bg-slate-100 transition-colors duration-200" onclick="toggleFAQ(this)">
                        What payment methods are supported?
                        <span class="text-slate-500 text-xl transform transition-transform duration-200"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="p-6 pt-0 text-slate-600 leading-relaxed hidden">
                        Hiiliye supports various local payment methods, including popular mobile money services like EVC Plus and Sahal, as well as major credit/debit cards.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function toggleFAQ(button) {
            const answer = button.nextElementSibling;
            const icon = button.querySelector('span i');

            answer.classList.toggle('hidden');
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-up');
        }
    </script>
</body>

</html>
