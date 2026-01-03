<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trusted Notary Services</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3F3D96', // Deep purple/blue from image
                        secondary: '#F5F5FA', // Light background
                        accent: '#EBEBF5',
                        dark: '#1A1A1A'
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .curved-bottom {
            border-bottom-left-radius: 2rem;
            border-bottom-right-radius: 2rem;
        }

        .curved-box {
            border-radius: 2rem;
        }

        .text-outline {
            -webkit-text-stroke: 1px #3F3D96;
            color: transparent;
        }

        /* Custom scrollbar for testimonials if needed */
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }

        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .service-card:hover .read-more-btn {
            background-color: #3F3D96;
            color: white;
        }
    </style>
</head>

<body class="bg-white text-gray-800 antialiased font-sans">

    <!-- Header / Navbar Section -->
    <div class="px-4 py-4 md:px-8">
        <header
            class="bg-primary text-white rounded-[2rem] px-6 py-4 flex items-center justify-between mx-auto max-w-7xl shadow-lg relative z-50">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <div
                    class="bg-white text-primary p-2 rounded-full w-10 h-10 flex items-center justify-center font-bold text-xl">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <!-- <span class="font-bold text-xl tracking-wide">Notario</span> -->
            </div>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#" class="hover:text-gray-300 transition">Home</a>
                <a href="{{ route('about') }}" class="hover:text-gray-300 transition">About Us</a>
                <a href="#services" class="hover:text-gray-300 transition">Services</a>
                <a href="#testimonials" class="hover:text-gray-300 transition">Testimonials</a>
                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-gray-300 transition">
                        Pages <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <!-- Dropdown could go here -->
                </div>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <button class="hidden md:block hover:text-gray-300"><i
                        class="fa-solid fa-magnifying-glass"></i></button>
                <button class="hidden md:block hover:text-gray-300"><i class="fa-solid fa-globe"></i></button>
                <a href="{{ route('contact') }}"
                    class="bg-white text-primary px-6 py-2.5 rounded-full font-bold text-sm hover:bg-gray-100 transition shadow-md">
                    Contact Us
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white text-xl">
                <i class="fa-solid fa-bars"></i>
            </button>
        </header>
    </div>

    <!-- Hero Section -->
    <section class="px-4 pb-12 md:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Left Content -->
            <div class="bg-secondary rounded-[2.5rem] p-8 md:p-16 flex flex-col justify-center items-start">
                <div class="inline-block border border-primary/30 rounded-full px-4 py-1.5 mb-6">
                    <span class="text-primary text-xs md:text-sm font-medium">Unified solutions for enterprise control,
                        clarity, and scalability.</span>
                </div>

                <h1 class="text-5xl md:text-7xl font-semibold leading-tight mb-8 text-dark">
                    Trusted Notary <br>
                    Services — <br>
                    Anytime, <br>
                    Anywhere
                </h1>

                <p class="text-gray-600 mb-8 max-w-md text-lg">
                    Fast, reliable, and professional document notarization for individuals and businesses. Serving you
                    in-office or at your location.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 mb-10 w-full sm:w-auto">
                    <a href="{{ route('contact') }}"
                        class="bg-primary text-white px-8 py-4 rounded-full font-semibold text-center hover:bg-opacity-90 transition shadow-lg">
                        Book an Appointment
                    </a>
                    <a href="#"
                        class="bg-white text-primary border border-gray-200 px-8 py-4 rounded-full font-semibold text-center hover:bg-gray-50 transition shadow-sm">
                        Call Now
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex -space-x-4">
                        <img src="https://i.pravatar.cc/100?img=1" class="w-12 h-12 rounded-full border-4 border-white"
                            alt="User">
                        <img src="https://i.pravatar.cc/100?img=2" class="w-12 h-12 rounded-full border-4 border-white"
                            alt="User">
                        <img src="https://i.pravatar.cc/100?img=3" class="w-12 h-12 rounded-full border-4 border-white"
                            alt="User">
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Trusted by 5,000+ companies</p>
                    </div>
                </div>
            </div>

            <!-- Right Image Content -->
            <div
                class="bg-primary rounded-[2.5rem] p-4 md:p-8 relative overflow-hidden flex flex-col justify-between min-h-[600px]">

                <!-- Main Image Composition -->
                <div class="relative h-full w-full rounded-[2rem] overflow-hidden grid grid-cols-2 gap-4">
                    <div class="h-full bg-cover bg-center rounded-2xl"
                        style="background-image: url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'); height: 320px;">
                    </div>
                    <div class="h-full bg-cover bg-center rounded-2xl mt-12"
                        style="background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'); height: 320px;">
                    </div>

                    <!-- Floating Badge: Professional -->
                    <div
                        class="absolute top-4 right-4 bg-white px-4 py-1.5 rounded-full transform rotate-[15deg] shadow-lg">
                        <span class="text-xs font-bold text-gray-800">Professional</span>
                    </div>

                    <!-- Floating Badge: Same-Day -->
                    <div
                        class="absolute bottom-1/2 left-4 bg-white px-4 py-1.5 rounded-full transform -rotate-[10deg] shadow-lg z-10">
                        <span class="text-xs font-bold text-gray-800">Same-Day Appointments</span>
                    </div>

                    <!-- Floating Badge: Serving -->
                    <div
                        class="absolute bottom-[45%] left-10 bg-white px-3 py-1 rounded-full transform rotate-[5deg] shadow-lg z-10">
                        <span class="text-[10px] font-bold text-gray-800">Serving</span>
                    </div>

                    <!-- Center Circle Badge -->
                    <div
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center border-4 border-primary z-20">
                        <div
                            class="bg-primary w-20 h-20 rounded-full flex items-center justify-center text-white text-center text-[10px] p-2 leading-tight">
                            Book an <br> Appointment <br> <i class="fa-solid fa-arrow-up-right ml-1"></i>
                        </div>
                    </div>
                </div>

                <!-- Testimonial Overlay in Hero -->
                <div class="bg-white rounded-3xl p-6 mt-6 shadow-xl relative w-full md:w-4/5 mx-auto">
                    <i class="fa-solid fa-quote-left text-primary text-3xl mb-2 block"></i>
                    <p class="text-gray-600 text-sm mb-4 font-medium">"We've reduced production delays by 40% since
                        adopting the platform."</p>
                    <div class="flex items-center gap-3">
                        <img src="https://i.pravatar.cc/100?img=12" class="w-10 h-10 rounded-full object-cover"
                            alt="Michael R">
                        <div>
                            <h5 class="text-sm font-bold text-gray-900">Michael R</h5>
                            <p class="text-xs text-gray-500">Lead, PT. TechParts</p>
                        </div>
                        <div class="ml-auto flex text-yellow-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <!-- Floating Badge: Flexible Hours -->
                    <div
                        class="absolute -right-4 bottom-4 bg-white px-4 py-1.5 rounded-full transform rotate-[5deg] shadow-lg border border-gray-100">
                        <span class="text-xs font-bold text-gray-800">Flexible Hours</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 px-4 md:px-8 bg-white" x-data="{}">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 relative">
                <!-- Floating Badge Top Left -->
                <div class="absolute left-0 top-0 hidden md:block opacity-50">
                    <span
                        class="inline-block border border-primary/40 text-primary px-3 py-1 rounded-full text-xs rotate-[-15deg]">Our
                        Services</span>
                </div>

                <h2 class="text-4xl md:text-5xl font-semibold mb-4 text-dark">Our Notary Services</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">We provide fast, accurate, and professional notarization for
                    a wide range of personal and business documents.</p>

                <!-- Floating Badge Top Right -->
                <div class="absolute right-0 top-0 hidden md:block opacity-50">
                    <span
                        class="inline-block border border-primary/40 text-primary px-3 py-1 rounded-full text-xs rotate-[15deg]">Our
                        Services</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Service 1 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Real Estate Notarization</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Power of Attorney</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Affidavits & Statutory Declarations</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 4 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Wills & Estate Documents</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 5 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Business Contracts & Agreements</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 6 -->
                <div
                    class="group service-card bg-white border border-gray-100 p-8 rounded-[2rem] hover:shadow-xl transition duration-300">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Certified Copies</h3>
                    <p class="text-gray-500 text-sm mb-8 leading-relaxed">Authorizing legal and financial
                        decision-making Formalizing partnerships, vendor contracts, and more</p>
                    <div class="flex justify-end">
                        <a href="#"
                            class="read-more-btn bg-gray-100 text-gray-700 px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition duration-300">
                            Read More <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 px-4 md:px-8 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-12">

            <!-- Left Header Content -->
            <div class="lg:w-1/3 relative">
                <h2 class="text-5xl font-semibold mb-6 text-dark leading-tight">Why Choose Us</h2>
                <p class="text-gray-500 mb-8 leading-relaxed">
                    We provide fast, accurate, and professional notarization for a wide range of personal and business
                    documents.
                </p>

                <!-- Decorative Tags -->
                <div
                    class="flex flex-wrap gap-2 absolute top-0 -right-20 lg:-right-0 lg:top-20 opacity-80 pointer-events-none">
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs transform rotate-[-10deg]">"Professional"</span>
                </div>
                <div class="flex flex-wrap gap-2 absolute top-20 right-0 lg:top-40 opacity-80 pointer-events-none">
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs transform rotate-[10deg]">"Trustworthy"</span>
                </div>
            </div>

            <!-- Right Slider Content -->
            <div class="lg:w-2/3">
                <div class="flex gap-6 overflow-x-auto hide-scroll pb-10">
                    <!-- Card 1 -->
                    <div
                        class="min-w-[300px] md:min-w-[350px] bg-white border border-gray-100 p-8 rounded-[2rem] shadow-sm flex flex-col justify-between h-auto">
                        <div>
                            <i class="fa-solid fa-quote-left text-primary/30 text-4xl mb-6 block"></i>
                            <p class="text-gray-600 mb-8 leading-relaxed text-sm">"Sarah made the entire notarization
                                process quick and stress-free. She even came to my office after hours — truly above and
                                beyond!" "We've reduced production delays by 40% since adopting the platform."</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=5" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">Michael R</h5>
                                <p class="text-xs text-gray-500">Lead, PT. TechParts</p>
                            </div>
                            <div class="ml-auto flex text-yellow-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 (Active/Highlighted) -->
                    <div
                        class="min-w-[300px] md:min-w-[350px] bg-primary text-white p-8 rounded-[2rem] shadow-xl flex flex-col justify-between transform scale-105">
                        <div>
                            <i class="fa-solid fa-quote-left text-white/30 text-4xl mb-6 block"></i>
                            <p class="text-gray-200 mb-8 leading-relaxed text-sm">"Sarah made the entire notarization
                                process quick and stress-free. She even came to my office after hours — truly above and
                                beyond!" "We've reduced production delays by 40% since adopting the platform."</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=8"
                                class="w-10 h-10 rounded-full object-cover border-2 border-white">
                            <div>
                                <h5 class="text-sm font-bold text-white">Michael R</h5>
                                <p class="text-xs text-gray-300">Lead, PT. TechParts</p>
                            </div>
                            <div class="ml-auto flex text-yellow-400 text-xs text-white">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div
                        class="min-w-[300px] md:min-w-[350px] bg-white border border-gray-100 p-8 rounded-[2rem] shadow-sm flex flex-col justify-between">
                        <div>
                            <i class="fa-solid fa-quote-left text-primary/30 text-4xl mb-6 block"></i>
                            <p class="text-gray-600 mb-8 leading-relaxed text-sm">"Sarah made the entire notarization
                                process quick and stress-free. She even came to my office after hours — truly above and
                                beyond!" "We've reduced production delays by 40% since adopting the platform."</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=11" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">Michael R</h5>
                                <p class="text-xs text-gray-500">Lead, PT. TechParts</p>
                            </div>
                            <div class="ml-auto flex text-yellow-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 px-4 md:px-8 bg-white mb-20">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-semibold text-center mb-4 text-dark">Frequently Asked Questions</h2>
            <p class="text-center text-gray-500 mb-12 max-w-2xl mx-auto">We provide fast, accurate, and professional
                notarization for a wide range of personal and business documents.</p>

            <div class="space-y-4">
                <!-- FAQ Item 1 (Open) -->
                <div class="bg-secondary rounded-2xl p-6 transition-all duration-300">
                    <details class="group" open>
                        <summary
                            class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900">
                            <span>What identification do I need to bring?</span>
                            <span class="transition group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down opacity-50"></i>
                            </span>
                        </summary>
                        <div class="text-gray-500 mt-4 text-sm leading-relaxed text-justify">
                            Yes! We offer a mobile notary service and can meet you at your home, office, hospital, or
                            another agreed location. Travel fees may apply depending on distance.
                        </div>
                    </details>
                </div>

                <!-- FAQ Item 2 -->
                <div
                    class="bg-white border border-gray-100 rounded-2xl p-6 transition-all duration-300 hover:shadow-md">
                    <details class="group">
                        <summary
                            class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900">
                            <span>Can you come to my home or office?</span>
                            <span class="transition group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down opacity-50"></i>
                            </span>
                        </summary>
                        <div class="text-gray-500 mt-4 text-sm leading-relaxed">
                            Yes, we can travel to your preferred location for an additional fee.
                        </div>
                    </details>
                </div>

                <!-- FAQ Item 3 -->
                <div
                    class="bg-white border border-gray-100 rounded-2xl p-6 transition-all duration-300 hover:shadow-md">
                    <details class="group">
                        <summary
                            class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900">
                            <span>How long does a notarization appointment take?</span>
                            <span class="transition group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down opacity-50"></i>
                            </span>
                        </summary>
                        <div class="text-gray-500 mt-4 text-sm leading-relaxed">
                            Most appointments take between 15-30 minutes, depending on the number of documents.
                        </div>
                    </details>
                </div>

                <!-- FAQ Item 4 -->
                <div
                    class="bg-white border border-gray-100 rounded-2xl p-6 transition-all duration-300 hover:shadow-md">
                    <details class="group">
                        <summary
                            class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900">
                            <span>What payment methods do you accept?</span>
                            <span class="transition group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down opacity-50"></i>
                            </span>
                        </summary>
                        <div class="text-gray-500 mt-4 text-sm leading-relaxed">
                            We accept cash, credit/debit cards, and bank transfers.
                        </div>
                    </details>
                </div>

                <!-- FAQ Item 5 -->
                <div
                    class="bg-white border border-gray-100 rounded-2xl p-6 transition-all duration-300 hover:shadow-md">
                    <details class="group">
                        <summary
                            class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900">
                            <span>Do I need to sign my documents before the appointment?</span>
                            <span class="transition group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down opacity-50"></i>
                            </span>
                        </summary>
                        <div class="text-gray-500 mt-4 text-sm leading-relaxed">
                            No, please do not sign until you are in the presence of the notary.
                        </div>
                    </details>
                </div>
            </div>

            <!-- Decorative Tags for FAQ -->
            <div class="hidden md:block relative h-10 mt-10">
                <div class="absolute left-0 opacity-60">
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs rotate-[-15deg] shadow-sm">documents?</span>
                    <br>
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs rotate-[10deg] ml-8 shadow-sm">business?</span>
                </div>
                <div class="absolute right-0 opacity-60 text-right">
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs rotate-[15deg] shadow-sm">appointment?</span>
                    <br>
                    <span
                        class="bg-white border border-primary text-primary px-3 py-1 rounded-full text-xs rotate-[-10deg] mr-8 shadow-sm">language?</span>
                </div>
            </div>
        </div>
    </section>

</body>

</html>