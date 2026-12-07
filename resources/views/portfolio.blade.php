
<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aidil Chairi Willian - Web Developer Portfolio">

    <title>Aidil Chairi | Portfolio</title>

    <link rel="icon"
      type="image/svg+xml"
      href="{{ asset('assets/favicon.svg') }}?v=2">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        accent: '#6366f1'
                    }
                }
            }
        }

        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            transition: background-color .3s, color .3s;
        }

        .gradient-text {
            background: linear-gradient(90deg, #60a5fa, #818cf8, #c084fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .glass {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .glow {
            box-shadow: 0 0 80px rgba(99, 102, 241, .15);
        }

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: all .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>


<!-- PROJECT IMAGE LIGHTBOX -->
<div id="projectLightbox"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 p-5 backdrop-blur-sm">

    <button id="closeLightbox"
        type="button"
        aria-label="Close image"
        class="absolute right-6 top-6 text-3xl text-white transition hover:text-indigo-400">
        &times;
    </button>

    <div class="w-full max-w-5xl">
        <p id="lightboxTitle"
            class="mb-4 text-center text-sm font-semibold text-white">
        </p>

        <img id="lightboxImage"
            src=""
            alt="Project Preview"
            class="mx-auto max-h-[80vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
    </div>
</div>


<body class="bg-[#e9edf2] text-slate-900 dark:bg-[#080b16] dark:text-white">

    <!-- NAVBAR -->
    <header class="fixed top-0 z-50 w-full border-b border-slate-200/70 bg-white/80 glass dark:border-white/5 dark:bg-[#080b16]/80">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="#" class="text-2xl font-extrabold tracking-tight">
                ACW<span class="text-indigo-500">.</span>
            </a>

<div class="hidden items-center gap-8 text-sm text-slate-600 dark:text-slate-300 md:flex">
    <a href="/" data-section="home" class="hover:text-indigo-500">Home</a>
    <a href="/" data-section="about" class="hover:text-indigo-500">About</a>
    <a href="/" data-section="experience" class="hover:text-indigo-500">Experience</a>
    <a href="/" data-section="projects" class="hover:text-indigo-500">Projects</a>
    <a href="/" data-section="skills" class="hover:text-indigo-500">Skills</a>
    <a href="/" data-section="certifications" class="hover:text-indigo-500">certifications</a> 
</div>

            <div class="flex items-center gap-3">
                <button id="themeToggle" aria-label="Toggle theme"
                    class="rounded-full border border-slate-200 p-2.5 hover:bg-slate-100 dark:border-white/10 dark:hover:bg-white/10">
                    <i data-lucide="sun" class="hidden h-5 w-5 dark:block"></i>
                    <i data-lucide="moon" class="h-5 w-5 dark:hidden"></i>
                </button>

                <a href="/"
                    class="hidden rounded-full bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500 sm:block">
                    Welcome <span>↗</span>
                </a>

                <button id="menuToggle" aria-label="Open menu" class="p-2 md:hidden">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>
            </div>
        </nav>


<div id="mobileMenu" class="hidden border-t border-slate-200 bg-white px-6 py-5 dark:border-white/10 dark:bg-[#080b16] md:hidden">
    <div class="flex flex-col gap-5 text-sm">
        <a href="/" data-section="home" class="transition-colors hover:text-blue-500">Home</a>
        <a href="/" data-section="about" class="transition-colors hover:text-blue-500">About</a>
        <a href="/" data-section="experience" class="transition-colors hover:text-blue-500">Experience</a>
        <a href="/" data-section="projects" class="transition-colors hover:text-blue-500">Projects</a>
        <a href="/" data-section="skills" class="transition-colors hover:text-blue-500">Skills</a>
        <a href="/" data-section="certifications" class="transition-colors hover:text-blue-500">Certifications</a>
    </div>
</div>

    </header>


    <main>

        <!-- HERO -->
       
<!-- HERO SECTION -->
<section id="home" class="relative flex min-h-screen items-center overflow-hidden px-6 pt-28">

    <!-- Background Effects -->
    <div class="pointer-events-none absolute -left-40 top-32 h-96 w-96 rounded-full bg-blue-600/10 blur-[130px]"></div>
    <div class="pointer-events-none absolute right-0 top-20 h-96 w-96 rounded-full bg-purple-600/10 blur-[130px]"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/2 h-64 w-64 rounded-full bg-indigo-600/10 blur-[120px]"></div>

    <div class="relative mx-auto grid w-full max-w-7xl items-center gap-16 py-20 lg:grid-cols-2">

        <!-- LEFT CONTENT -->
        <div class="reveal relative z-10">

            <!-- Availability -->
            <div class="mb-8 inline-flex items-center gap-3 rounded-full border border-green-500/20 bg-green-500/5 px-4 py-2">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-500 opacity-50"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-500"></span>
                </span>
                <span class="text-xs font-medium tracking-wide text-slate-600 dark:text-slate-300">
                    Welcome to my portfolio
                </span>
            </div>

            <!-- Heading -->
            <p class="mb-3 text-lg font-medium text-slate-500 dark:text-slate-400">
                Hello, I'm
            </p>

            <h1 class="max-w-2xl text-5xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl xl:text-6xl">
                Aidil Chairi
                <span class="gradient-text">Willian.</span>
            </h1>

            <!-- Role -->
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <span class="text-xl font-bold text-slate-800 dark:text-white sm:text-2xl">
                    Web Developer
                </span>
                <span class="h-6 w-px bg-slate-300 dark:bg-white/20"></span>
                <span class="text-lg font-medium text-indigo-500">
                    Problem Solver
                </span>
            </div>

            <!-- Description -->
            <p class="mt-7 max-w-xl text-base leading-8 text-slate-600 dark:text-slate-400">
                I build modern and efficient web applications
                with clean code, thoughtful design, and
                meaningful digital solutions.
            </p>

            <!-- CTA -->
            <div class="mt-9 flex flex-wrap gap-4">

<a href="/" data-section="projects"
    class="group inline-flex items-center gap-3 rounded-full bg-indigo-600 px-7 py-4 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-300 hover:-translate-y-1 hover:bg-indigo-500 hover:shadow-indigo-600/40">
    Explore My Work
    <i data-lucide="arrow-up-right" class="h-4 w-4 transition group-hover:translate-x-1 group-hover:-translate-y-1"></i>
</a>

                <a href="https://wa.me/6282391141981"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-full border border-slate-300 px-7 py-4 text-sm font-semibold transition duration-300 hover:border-green-500 hover:text-green-500 dark:border-white/20 dark:hover:border-green-500">
                    Contact Me
                    <i data-lucide="message-circle" class="h-4 w-4"></i>
                </a>

            </div>



<!-- Social Links -->
<div class="mt-12 flex items-center gap-3">

    <!-- GitHub -->
    <a href="https://github.com/aidilchw"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="GitHub"
        class="rounded-xl border border-slate-200 bg-white p-3 text-slate-600 transition hover:-translate-y-1 hover:border-indigo-500 hover:text-indigo-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">

        <svg xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="currentColor"
            class="h-5 w-5">
            <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2.17c-3.2.7-3.87-1.36-3.87-1.36-.52-1.32-1.28-1.67-1.28-1.67-1.04-.71.08-.7.08-.7 1.15.08 1.75 1.18 1.75 1.18 1.02 1.75 2.67 1.24 3.32.95.1-.74.4-1.24.72-1.52-2.55-.29-5.24-1.28-5.24-5.7 0-1.26.45-2.29 1.18-3.1-.12-.29-.51-1.47.11-3.06 0 0 .96-.31 3.15 1.18a10.9 10.9 0 0 1 5.73 0c2.18-1.49 3.14-1.18 3.14-1.18.63 1.59.24 2.77.12 3.06.73.81 1.17 1.84 1.17 3.1 0 4.43-2.7 5.4-5.26 5.69.42.36.78 1.06.78 2.14v3.17c0 .31.21.68.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5Z"/>
        </svg>
    </a>

    <!-- Instagram -->
    <a href="https://www.instagram.com/ch_dils/"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Instagram"
        class="rounded-xl border border-slate-200 bg-white p-3 text-slate-600 transition hover:-translate-y-1 hover:border-indigo-500 hover:text-indigo-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">

        <svg xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            class="h-5 w-5">
            <rect x="3" y="3" width="18" height="18" rx="5"/>
            <circle cx="12" cy="12" r="4"/>
            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
        </svg>
    </a>

    <!-- LinkedIn -->
    <a href="https://www.linkedin.com/in/aidilchairi/"
        aria-label="LinkedIn"
        target="_blank"
        rel="noopener noreferrer"
        class="rounded-xl border border-slate-200 bg-white p-3 text-slate-600 transition hover:-translate-y-1 hover:border-indigo-500 hover:text-indigo-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">

        <svg xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="currentColor"
            class="h-5 w-5">
            <path d="M20.45 2H3.55C2.69 2 2 2.68 2 3.52v16.96c0 .84.69 1.52 1.55 1.52h16.9c.86 0 1.55-.68 1.55-1.52V3.52c0-.84-.69-1.52-1.55-1.52ZM7.93 18.45H4.95V9h2.98v9.45ZM6.44 7.71a1.73 1.73 0 1 1 0-3.46 1.73 1.73 0 0 1 0 3.46Zm12.01 10.74h-2.97v-4.6c0-1.1-.02-2.51-1.53-2.51-1.54 0-1.78 1.2-1.78 2.43v4.68H9.2V9h2.85v1.29h.04c.4-.75 1.37-1.53 2.82-1.53 3.01 0 3.56 1.98 3.56 4.55v5.14Z"/>
        </svg>
    </a>

</div>



        </div>


        <!-- RIGHT VISUAL -->
        <div class="reveal relative mx-auto w-full max-w-lg">

            <!-- Decorative Glow -->
            <div class="absolute inset-10 rounded-full bg-indigo-600/20 blur-[100px]"></div>

            <!-- Floating Badge Top -->
            <div class="absolute -right-3 top-0 z-20 flex items-center gap-2 rounded-xl border border-slate-200 bg-white/90 px-4 py-3 shadow-xl dark:border-white/10 dark:bg-slate-900/90 sm:-right-6">
                <i data-lucide="code-2" class="h-5 w-5 text-indigo-500"></i>
                <span class="text-xs font-semibold">Clean Code</span>
            </div>

            <!-- Main Code Card -->
            <div class="glow relative z-10 overflow-hidden rounded-2xl border border-slate-200 bg-white/95 shadow-2xl dark:border-white/10 dark:bg-[#111827]/95">

                <!-- Window Header -->
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5 dark:border-white/10">

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-red-500"></span>
                        <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
                        <span class="h-3 w-3 rounded-full bg-green-500"></span>
                    </div>

                    <span class="text-xs text-slate-400">developer.js</span>

                    <i data-lucide="code" class="h-4 w-4 text-indigo-500"></i>
                </div>

                <!-- Code Content -->
                <div class="overflow-x-auto p-6 font-mono text-xs leading-8 sm:p-8 sm:text-sm">

                    <p class="text-purple-500">const <span class="text-blue-500">developer</span> = {</p>

                    <p class="pl-5">
                        <span class="text-slate-500 dark:text-slate-400">name:</span>
                        <span class="text-green-600 dark:text-green-400">'Aidil Chairi Willian'</span>,
                    </p>

                    <p class="pl-5">
                        <span class="text-slate-500 dark:text-slate-400">role:</span>
                        <span class="text-green-600 dark:text-green-400">'Web Developer'</span>,
                    </p>

                    <p class="pl-5">
                        <span class="text-slate-500 dark:text-slate-400">education:</span>
                        <span class="text-green-600 dark:text-green-400">'Information Systems'</span>,
                    </p>

                    <p class="pl-5 text-slate-500 dark:text-slate-400">skills: [</p>

                    <p class="pl-10 text-blue-600 dark:text-blue-400">
                        'Laravel', 'PHP',
                    </p>

                    <p class="pl-10 text-blue-600 dark:text-blue-400">
                        'MySQL', 'Tailwind CSS'
                    </p>

                    <p class="pl-5 text-slate-500 dark:text-slate-400">],</p>

                    <p class="pl-5">
                        <span class="text-slate-500 dark:text-slate-400">passion:</span>
                        <span class="text-green-600 dark:text-green-400">'Building Web Apps'</span>
                    </p>

                    <p class="text-purple-500">};</p>

                </div>

                <!-- Card Footer -->
                <div class="mx-6 mb-6 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100 px-4 py-4 dark:border-white/5 dark:bg-white/5 sm:mx-8">

                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-indigo-500/10 p-2">
                            <i data-lucide="terminal" class="h-5 w-5 text-indigo-500"></i>
                        </div>

                        <div>
                            <p class="text-xs font-semibold">Currently learning</p>
                            <p class="mt-1 text-[10px] text-slate-500 dark:text-slate-400">
                                Always improving
                            </p>
                        </div>
                    </div>

                    <span class="text-xs font-semibold text-indigo-500">
                        Web Development
                    </span>

                </div>

            </div>

            <!-- Floating Technology Badge -->
            <div class="absolute -bottom-7 -left-3 z-20 flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xl dark:border-white/10 dark:bg-slate-900 sm:-left-8">

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-500/10">
                    <i data-lucide="layers" class="h-6 w-6 text-orange-500"></i>
                </div>

                <div>
                    <p class="text-xs font-bold">Laravel Developer</p>
                    <p class="mt-1 text-[10px] text-slate-500 dark:text-slate-400">
                        Building Web Applications
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>


<!-- ABOUT -->
<section id="about" class="px-6 py-28">
    <div class="mx-auto max-w-7xl">

        <!-- Section Heading -->
        <div class="reveal mb-14">
            <p class="mb-3 font-semibold text-indigo-500">
                01 — ABOUT ME
            </p>
            <h2 class="text-3xl font-bold sm:text-4xl">
                Turning Ideas Into
                <span class="gradient-text">Digital Solutions.</span>
            </h2>
        </div>

        <div class="grid gap-10 lg:grid-cols-2">

            <!-- Left: Introduction -->
            <div class="reveal">
                <h3 class="mb-5 text-2xl font-semibold">
                    A little about myself.
                </h3>

                <p class="leading-8 text-slate-600 dark:text-slate-400">
                    I'm a fresh graduate in Information Systems
                    from Universitas Metamedia, with an interest
                    in web development, database management,
                    and technology.
                </p>

                <p class="mt-5 leading-8 text-slate-600 dark:text-slate-400">
                    I enjoy developing web applications,
                    exploring new technologies, and solving
                    problems through practical digital solutions.
                    I'm continuously improving my technical
                    skills and expanding my knowledge.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                        Web Development
                    </span>
                    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                        Database Management
                    </span>
                    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                        System Analysis
                    </span>
                </div>
            </div>

            <!-- Right: Information Cards -->
            <div class="reveal grid grid-cols-1 gap-4 sm:grid-cols-2">

                <!-- Card 1 -->
                <div class="rounded-2xl border border-slate-200 bg-[#f8f9fb] p-6 transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/5">
                    <i data-lucide="user-round"
                       class="mb-5 h-7 w-7 text-indigo-500"></i>

                    <h4 class="font-semibold">Who I Am</h4>

                    <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
Information Systems graduate with an interest in technology, software development, and digital innovation.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="rounded-2xl border border-slate-200 bg-[#f8f9fb] p-6 transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/5">
                    <i data-lucide="code-2"
                       class="mb-5 h-7 w-7 text-indigo-500"></i>

                    <h4 class="font-semibold">What I Do</h4>

                    <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
Focused on developing functional, responsive, and user-friendly web applications, with an interest in creating practical solutions to real-world problems.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="rounded-2xl border border-slate-200 bg-[#f8f9fb] p-6 transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/5">
                    <i data-lucide="database"
                       class="mb-5 h-7 w-7 text-indigo-500"></i>

                    <h4 class="font-semibold">Technical Focus</h4>

                    <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        Laravel, PHP, MySQL, JavaScript,
                        and Tailwind CSS.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="rounded-2xl border border-slate-200 bg-[#f8f9fb] p-6 transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/5">
                    <i data-lucide="target"
                       class="mb-5 h-7 w-7 text-indigo-500"></i>

                    <h4 class="font-semibold">Career Goal</h4>

                    <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        To develop my skills and experience in Information Technology, particularly in application and information systems development, while contributing to effective, innovative, and impactful digital solutions.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>


                <!-- EDUCATION -->

<!-- EDUCATION -->
<section id="education" class="bg-[#e9edf2] px-6 py-28 dark:bg-white/[0.02]">
    <div class="mx-auto max-w-7xl">

        <!-- Section Heading -->
        <div class="reveal mb-14">
            <p class="mb-3 font-semibold text-indigo-500">
                02 — EDUCATION
            </p>
            <h2 class="text-3xl font-bold sm:text-4xl">
                Academic <span class="gradient-text">Background.</span>
            </h2>
            <p class="mt-4 max-w-2xl leading-7 text-slate-500 dark:text-slate-400">
                My educational journey, academic achievements,
                and learning experience.
            </p>
        </div>

        <!-- Education Card -->
        <div class="reveal overflow-hidden rounded-2xl border border-slate-200 bg-[#f8f9fb] dark:border-white/10 dark:bg-white/5">

            <div class="p-8 sm:p-10">

                <!-- University Information -->
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-500/10">
                        <i data-lucide="graduation-cap"
                           class="h-9 w-9 text-indigo-500"></i>
                    </div>

                    <div class="flex-1">
                        <span class="text-xs font-semibold tracking-wider text-indigo-500">
                            BACHELOR'S DEGREE
                        </span>

                        <h3 class="mt-2 text-xl font-bold sm:text-2xl">
                            Bachelor of Information Systems
                        </h3>

                        <p class="mt-2 text-slate-500 dark:text-slate-400">
                            Universitas Metamedia
                        </p>
                    </div>

                    <div class="h-fit rounded-full bg-indigo-500/10 px-4 py-2 text-sm font-medium text-indigo-500">
                        2022 – 2026
                    </div>

                </div>

                <div class="my-8 border-t border-slate-200 dark:border-white/10"></div>

                <!-- Academic Statistics -->
                <div class="grid gap-5 sm:grid-cols-2">

                    <div class="rounded-xl bg-slate-100 p-6 dark:bg-white/5">
                        <div class="flex items-center gap-3">
                            <i data-lucide="award"
                               class="h-6 w-6 text-indigo-500"></i>

                            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Grade Point Average
                            </span>
                        </div>

                        <h4 class="mt-4 text-3xl font-bold">
                            3.45
                            <span class="text-base font-medium text-slate-400">
                                / 4.00
                            </span>
                        </h4>
                    </div>

                    <div class="rounded-xl bg-slate-100 p-6 dark:bg-white/5">
                        <div class="flex items-center gap-3">
                            <i data-lucide="calendar-days"
                               class="h-6 w-6 text-indigo-500"></i>

                            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Study Period
                            </span>
                        </div>

                        <h4 class="mt-4 text-2xl font-bold">
                            2022 – 2026
                        </h4>
                    </div>

                </div>

                <!-- Academic Focus -->
                <div class="mt-8">
                    <h4 class="mb-4 font-semibold">
                        Academic Focus
                    </h4>

                    <div class="flex flex-wrap gap-2">
                        <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                            Web Development
                        </span>

                        <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                            Database Management
                        </span>

                        <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                            System Analysis
                        </span>

                        <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs font-medium text-indigo-500">
                            Information Systems
                        </span>
                    </div>
                </div>

                <!-- Final Project -->
                <div class="mt-8 rounded-xl border border-indigo-500/20 bg-indigo-500/5 p-6">

                    <div class="flex items-center gap-3">
                        <i data-lucide="book-open-check"
                           class="h-6 w-6 text-indigo-500"></i>

                        <h4 class="font-semibold">
                            Final Project
                        </h4>
                    </div>

                    <h5 class="mt-4 font-semibold leading-7">
                        Student Management Information System and
                        Financial Recording at 1st Course
                    </h5>

                    <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        Developed a web-based information system to integrate
                        student management and financial record-keeping for a
                        tutoring institution. The application provides multiple
                        user roles (Owner, Admin, and Student) with different
                        access permissions.
                    </p>

                    <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        Key features include student data management, monthly
                        tuition fee (SPP) tracking, payment history, and financial
                        transaction management covering income and expenses.
                        The system also automatically records tuition payments
                        as income, provides financial summaries through an owner
                        dashboard, and generates reports in Excel and PDF formats.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-lg bg-indigo-500/10 px-3 py-2 text-xs text-indigo-500">
                            Laravel
                        </span>

                        <span class="rounded-lg bg-indigo-500/10 px-3 py-2 text-xs text-indigo-500">
                            PHP
                        </span>

                        <span class="rounded-lg bg-indigo-500/10 px-3 py-2 text-xs text-indigo-500">
                            MySQL
                        </span>

                        <span class="rounded-lg bg-indigo-500/10 px-3 py-2 text-xs text-indigo-500">
                            Tailwind CSS
                        </span>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>


        <!-- EXPERIENCE -->
<section id="experience" class="bg-[#e9edf2] px-6 py-28 dark:bg-white/[0.02]">
                <div class="mx-auto max-w-7xl">

                <div class="reveal mb-14">
                    <p class="mb-3 font-semibold text-indigo-500">03 — EXPERIENCE</p>
                    <h2 class="text-3xl font-bold sm:text-4xl">My Professional Journey.</h2>
                </div>

                <div class="reveal rounded-2xl border border-slate-200 bg-white p-8 dark:border-white/10 dark:bg-white/5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row">
                        <div>
                            <p class="text-sm font-semibold text-indigo-500">Internship</p>
                            <h3 class="mt-2 text-xl font-bold">IT Operations Intern</h3>
                            <p class="mt-1 text-slate-500 dark:text-slate-400">PLN UID Sumatera Barat</p>
                        </div>
                        <span class="h-fit rounded-full bg-indigo-500/10 px-4 py-2 text-sm text-indigo-500">Professional Experience</span>
                    </div>


<!-- EXPERIENCE DESCRIPTION -->
<p class="mt-6 max-w-4xl leading-8 text-slate-600 dark:text-slate-400">
    Contributed to the development of an internal web-based
    IT service ticket management application using Laravel.
    The application was designed to support the recording,
    monitoring, and management of IT service incidents,
    from initial reporting to recovery tracking.
</p>

<p class="mt-4 max-w-4xl leading-8 text-slate-600 dark:text-slate-400">
    Key features included ticket submission and management,
    incident documentation with file uploads, service recovery
    time tracking using a stop-clock mechanism, network
    connection monitoring, and WhatsApp-ready incident report
    generation. The application also supported user access
    management with Superadmin, Admin, and Staff roles,
    as well as activity reporting.
</p>

<!-- TECHNOLOGIES -->
<div class="mt-6 flex flex-wrap gap-2">
    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs text-indigo-500">Laravel</span>
    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs text-indigo-500">PHP</span>
    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs text-indigo-500">MySQL</span>
    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs text-indigo-500">JavaScript</span>
    <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-xs text-indigo-500">Tailwind CSS</span>
</div>

                </div>

            </div>
        </section>



<!-- PROJECTS -->
<section id="projects" class="px-6 py-28">
    <div class="mx-auto max-w-7xl">

        <div class="reveal mb-14 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="mb-3 font-semibold text-indigo-500">04 — MY WORK</p>
                <h2 class="text-3xl font-bold sm:text-4xl">
                    Featured <span class="gradient-text">Projects.</span>
                </h2>
                <p class="mt-4 text-slate-500 dark:text-slate-400">
                    A selection of projects I've worked on.
                </p>
            </div>
        </div>

        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">

            <!-- 1ST COURSE -->
            <article class="reveal group overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-2 hover:border-indigo-500/50 dark:border-white/10 dark:bg-white/5">

                <button type="button"
                    class="project-image block h-48 w-full overflow-hidden bg-slate-100 dark:bg-slate-800"
                    data-image="assets/images/projects/les 2.png"
                    data-title="1st Course">

                    <img src="assets/images/projects/les 2.png"
                        alt="1st Course Application Screenshot"
                        class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                </button>

                <div class="p-7">
                    <span class="text-xs font-semibold text-indigo-500">WEB APPLICATION</span>
                    <h3 class="mt-3 text-xl font-bold">1st Course</h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        Student management and financial
                        recording system for a tutoring institution.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2 text-xs text-indigo-500">
                        <span>Laravel</span><span>· PHP</span><span>· MySQL</span>
                    </div>

                    <a href="https://github.com/aidilchw/1stcourse"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-7 inline-flex items-center gap-2 text-sm font-semibold hover:text-indigo-500">
                        View Source Code
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </article>

            <!-- IT TICKET MONITORING -->
            <article class="reveal group overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-2 hover:border-indigo-500/50 dark:border-white/10 dark:bg-white/5">

                <button type="button"
                    class="project-image block h-48 w-full overflow-hidden bg-slate-100 dark:bg-slate-800"
                    data-image="assets/images/projects/pln 3.png"
                    data-title="IT Ticket Monitoring">

                    <img src="assets/images/projects/pln 3.png"
                        alt="IT Ticket Monitoring Application Screenshot"
                        class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                </button>

                <div class="p-7">
                    <span class="text-xs font-semibold text-purple-500">INTERNSHIP PROJECT</span>
                    <h3 class="mt-3 text-xl font-bold">IT Ticket Monitoring</h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        Internal application for recording
                        and monitoring IT service incidents.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2 text-xs text-indigo-500">
                        <span>Laravel</span><span>· PHP</span><span>· MySQL</span>
                    </div>

                    <a href="https://github.com/aidilchw/Project-PLN"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-7 inline-flex items-center gap-2 text-sm font-semibold hover:text-indigo-500">
                        View Source Code
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </article>

            <!-- PERSONAL PORTFOLIO -->
            <article class="reveal group overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-2 hover:border-indigo-500/50 dark:border-white/10 dark:bg-white/5">

                <button type="button"
                    class="project-image block h-48 w-full overflow-hidden bg-slate-100 dark:bg-slate-800"
                    data-image="assets/images/projects/portfolio.png"
                    data-title="Personal Portfolio">

                    <img src="assets/images/projects/portfolio.png"
                        alt="Personal Portfolio Website Screenshot"
                        class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                </button>

                <div class="p-7">
                    <span class="text-xs font-semibold text-blue-500">PERSONAL PROJECT</span>
                    <h3 class="mt-3 text-xl font-bold">Personal Portfolio</h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-400">
                        A responsive portfolio website
                        showcasing my skills and projects.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2 text-xs text-indigo-500">
                        <span>HTML</span><span>· Tailwind CSS</span><span>· JavaScript</span>
                    </div>

                    <span class="mt-7 inline-flex items-center gap-2 text-sm text-slate-400">
                        Current Project
                    </span>
                </div>
            </article>

        </div>
    </div>
</section>



        <!-- SKILLS -->
<section id="skills" class="bg-[#e9edf2] px-6 py-28 dark:bg-white/[0.02]">
                <div class="mx-auto max-w-7xl">

                <div class="reveal mb-14">
                    <p class="mb-3 font-semibold text-indigo-500">05 — MY EXPERTISE</p>
                    <h2 class="text-3xl font-bold sm:text-4xl">
                        Skills & <span class="gradient-text">Technologies.</span>
                    </h2>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                    @foreach ([
                        ['PHP', 'code-2'],
                        ['Laravel', 'layers'],
                        ['MySQL', 'database'],
                        ['JavaScript', 'file-code'],
                        ['HTML', 'code'],
                        ['CSS', 'palette'],
                        ['Tailwind CSS', 'wind'],
                        ['GitHub', 'github']
                    ] as $skill)

                        <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 text-center transition hover:-translate-y-1 hover:border-indigo-500/50 dark:border-white/10 dark:bg-white/5">
                            @if ($skill[1] === 'github')
                                <svg class="mx-auto mb-4 h-8 w-8 text-indigo-500"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.1.79-.25.79-.56v-2.17c-3.2.7-3.87-1.36-3.87-1.36-.53-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.71.08-.71 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.56-.29-5.26-1.28-5.26-5.7 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.47.11-3.06 0 0 .97-.31 3.17 1.18a11 11 0 0 1 5.77 0c2.2-1.49 3.16-1.18 3.16-1.18.63 1.59.24 2.77.12 3.06.74.81 1.18 1.84 1.18 3.1 0 4.43-2.7 5.4-5.28 5.69.42.36.78 1.06.78 2.14v3.2c0 .31.21.67.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5Z"/>
                                </svg>
                            @else
                                <i data-lucide="{{ $skill[1] }}"
                                class="mx-auto mb-4 h-8 w-8 text-indigo-500"></i>
                            @endif
                            <h3 class="text-sm font-semibold">{{ $skill[0] }}</h3>
                        </div>

                    @endforeach

                </div>
            </div>
        </section>

    <!-- Certifications -->
<section id="certifications" class="py-24">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between mb-10">
            <div>
                <p class="text-sm tracking-widest text-blue-500 mb-3">
                    06 — CERTIFICATIONS
                </p>
                <h2 class="text-3xl font-bold">
                    Professional Certifications.
                </h2>
            </div>

        <!-- Navigation Arrows -->
        <div class="flex gap-3">

            <!-- Previous -->
            <button
                type="button"
                onclick="scrollCertificates(-1)"
                aria-label="Previous certificates"
                class="flex h-11 w-11 items-center justify-center rounded-full
                border border-slate-300 bg-white text-slate-700
                shadow-sm transition hover:border-indigo-500
                hover:bg-indigo-600 hover:text-white
                dark:border-white/20 dark:bg-slate-800 dark:text-white">

                <i data-lucide="chevron-left" class="h-5 w-5"></i>
            </button>

            <!-- Next -->
            <button
                type="button"
                onclick="scrollCertificates(1)"
                aria-label="Next certificates"
                class="flex h-11 w-11 items-center justify-center rounded-full
                border border-slate-300 bg-white text-slate-700
                shadow-sm transition hover:border-indigo-500
                hover:bg-indigo-600 hover:text-white
                dark:border-white/20 dark:bg-slate-800 dark:text-white">

                <i data-lucide="chevron-right" class="h-5 w-5"></i>
            </button>

        </div>

        </div>

        
<!-- Certificate Slider -->
<div id="certificateSlider"
    class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4"
    style="scrollbar-width: none;">

    <!-- Certificate 1 -->
    <div class="certificate-card flex-none w-[280px] md:w-[320px] snap-start">
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-white/20">

            <!-- Clickable Image -->
            <button type="button"
                class="certificate-image block h-48 w-full overflow-hidden bg-white"
                data-image="{{ asset('assets/images/certificates/Dev Generative AI.jpg') }}"
                data-title="Alibaba Cloud Certified Developer - Generative AI">

                <img
                    src="{{ asset('assets/images/certificates/Dev Generative AI.jpg') }}"
                    alt="Alibaba Cloud Generative AI Certificate"
                    class="h-48 w-full object-cover object-center transition duration-300 hover:scale-105">
            </button>

            <!-- Description -->
            <div class="bg-white p-5 dark:bg-[#080b16]">
                <h3 class="mb-2 text-sm font-semibold">
                    Alibaba Cloud Certified Developer - Generative AI
                </h3>

                <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
Learned the fundamentals of Generative AI, including Large Language Models (LLMs), prompt engineering, and AI application development, with an understanding of technologies such as RAG and AI agents.
                </p>

                <p class="mt-3 text-xs font-medium text-amber-600 dark:text-amber-400">
                    <i data-lucide="calendar-clock" class="mr-1 inline h-4 w-4"></i>
                    Expires on: 02 January 2027
                </p>
            </div>

        </div>
    </div>

    <!-- Certificate 2 -->
    <div class="certificate-card flex-none w-[280px] md:w-[320px] snap-start">
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-white/20">

            <button type="button"
                class="certificate-image block h-48 w-full overflow-hidden bg-white"
                data-image="{{ asset('assets/images/certificates/Resource Access Management Fundamentals.png') }}"
                data-title="Alibaba Cloud Resource Orchestration Service Fundamentals">

                <img
                    src="{{ asset('assets/images/certificates/Resource Access Management Fundamentals.png') }}"
                    alt="Alibaba Cloud ROS Certificate"
                    class="h-full w-full object-contain transition duration-300 hover:scale-105">
            </button>

            <div class="bg-white p-5 dark:bg-[#080b16]">
                <h3 class="mb-2 text-sm font-semibold">
                    Resource Access Management Fundamentals
                </h3>

                <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
Learned the fundamentals of cloud resource management and infrastructure automation using Alibaba Cloud Resource Orchestration Service (ROS), including template-based resource deployment and Infrastructure as Code (IaC).
                </p>

                <p class="mt-3 text-xs font-medium text-amber-600 dark:text-amber-400">
                    <i data-lucide="calendar-clock" class="mr-1 inline h-4 w-4"></i>
                    Expires on: 14 April 2027
                </p>
            </div>

        </div>
    </div>

       <!-- Certificate 3 -->
    <div class="certificate-card flex-none w-[280px] md:w-[320px] snap-start">
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-white/20">

            <button type="button"
                class="certificate-image block h-48 w-full overflow-hidden bg-white"
                data-image="{{ asset('assets/images/certificates/Automate & Scale The Power of IaC and DevOps.jpg') }}"
                data-title="Alibaba Cloud Resource Orchestration Service Fundamentals">

                <img
                    src="{{ asset('assets/images/certificates/Automate & Scale The Power of IaC and DevOps.jpg') }}"
                    alt="Alibaba Cloud ROS Certificate"
                    class="h-full w-full object-contain transition duration-300 hover:scale-105">
            </button>

            <div class="bg-white p-5 dark:bg-[#080b16]">
                <h3 class="mb-2 text-sm font-semibold">
                    Automate & Scale The Power of IaC and DevOps
                </h3>

                <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
Learned the fundamentals of Infrastructure as Code (IaC) and DevOps, focusing on infrastructure automation, cloud resource management, and scalable deployment practices.</p>

                <p class="mt-3 text-xs font-medium text-amber-600 dark:text-amber-400">
                    <i data-lucide="calendar-clock" class="mr-1 inline h-4 w-4"></i>
                    Expires on: 18 April 2027
                </p>
            </div>

        </div>
    </div>

       <!-- Certificate 4 -->
    <div class="certificate-card flex-none w-[280px] md:w-[320px] snap-start">
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-white/20">

            <button type="button"
                class="certificate-image block h-48 w-full overflow-hidden bg-white"
                data-image="{{ asset('assets/images/certificates/Resource Orchestration Service.jpg') }}"
                data-title="Alibaba Cloud Resource Orchestration Service Fundamentals">

                <img
                    src="{{ asset('assets/images/certificates/Resource Orchestration Service.jpg') }}"
                    alt="Alibaba Cloud ROS Certificate"
                    class="h-full w-full object-contain transition duration-300 hover:scale-105">
            </button>

            <div class="bg-white p-5 dark:bg-[#080b16]">
                <h3 class="mb-2 text-sm font-semibold">
                    Resource Orchestration Service
                </h3>

                <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
Learned the fundamentals of Alibaba Cloud Resource Orchestration Service (ROS), focusing on Infrastructure as Code (IaC), automated cloud resource provisioning, and template-based infrastructure management.                </p>

                <p class="mt-3 text-xs font-medium text-amber-600 dark:text-amber-400">
                    <i data-lucide="calendar-clock" class="mr-1 inline h-4 w-4"></i>
                    Expires on: 22 April 2027
                </p>

</div>

        </div>
    </div>

           <!-- Certificate 4 -->
    <div class="certificate-card flex-none w-[280px] md:w-[320px] snap-start">
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-white/20">

            <button type="button"
                class="certificate-image block h-48 w-full overflow-hidden bg-white"
                data-image="{{ asset('assets/images/certificates/Introduction to IaC and DevOps Practices.jpg') }}"
                data-title="Alibaba Cloud Introduction to Infrastructure as Code (IaC) and DevOps Practices">

                <img
                    src="{{ asset('assets/images/certificates/Introduction to IaC and DevOps Practices.jpg') }}"
                    alt="Alibaba Cloud ROS Certificate"
                    class="h-full w-full object-contain transition duration-300 hover:scale-105">
            </button>

            <div class="bg-white p-5 dark:bg-[#080b16]">
                <h3 class="mb-2 text-sm font-semibold">
                    Introduction to Infrastructure as Code (IaC) and DevOps Practices
                </h3>

                <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
Learned the fundamentals of Infrastructure as Code (IaC) and DevOps practices, focusing on infrastructure automation, configuration management, and application deployment workflows.
                <p class="mt-3 text-xs font-medium text-amber-600 dark:text-amber-400">
                    <i data-lucide="calendar-clock" class="mr-1 inline h-4 w-4"></i>
                    Expires on: 18 April 2027
                </p>

</div>

        </div>
    </div>

    <!-- Duplicate card structure for certificates 3–9 -->

</div>

    </div>
</section>



    </main>


    <!-- FOOTER -->
    <footer class="border-t border-slate-200 px-6 py-8 dark:border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-5 text-sm sm:flex-row">
            <a href="#" class="text-xl font-extrabold"><span class="text-indigo-500"></span></a>

            <p class="text-slate-500 dark:text-slate-400">
                © 2026 ACW. All rights reserved.
            </p>

<a href="/" data-section="home" class="text-slate-500 transition hover:text-indigo-500">
    Back to top ↑
</a>
        </div>
    </footer>


    <!-- JAVASCRIPT -->
    <script>


document.addEventListener('click', function (event) {
    const link = event.target.closest('[data-section]');

    if (!link) return;

    event.preventDefault();

    const id = link.dataset.section;
    const section = document.getElementById(id);

    if (section) {
        section.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    // Menghapus hash dari URL
    history.replaceState(null, '', window.location.pathname + window.location.search);

    // Menutup mobile menu
    document.getElementById('mobileMenu')?.classList.add('hidden');
});


// CERTIFICATE IMAGE LIGHTBOX
function openCertificate(button) {
    lightboxImage.src = button.dataset.image;
    lightboxTitle.textContent = button.dataset.title;

    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');

    document.body.style.overflow = 'hidden';
}

// Certificate thumbnail
document.querySelectorAll('.certificate-image').forEach(button => {
    button.addEventListener('click', () => {
        openCertificate(button);
    });
});

function scrollCertificates(direction) {
    const slider = document.getElementById('certificateSlider');

    slider.scrollBy({
        left: direction * 350,
        behavior: 'smooth'
    });
}

// PROJECT IMAGE LIGHTBOX
const projectImages = document.querySelectorAll('.project-image');
const lightbox = document.getElementById('projectLightbox');
const lightboxImage = document.getElementById('lightboxImage');
const lightboxTitle = document.getElementById('lightboxTitle');
const closeLightbox = document.getElementById('closeLightbox');

projectImages.forEach(button => {
    button.addEventListener('click', () => {
        lightboxImage.src = button.dataset.image;
        lightboxTitle.textContent = button.dataset.title;

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');

        document.body.style.overflow = 'hidden';
    });
});

function hideLightbox() {
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');

    lightboxImage.src = '';
    document.body.style.overflow = '';
}

closeLightbox.addEventListener('click', hideLightbox);

lightbox.addEventListener('click', (event) => {
    if (event.target === lightbox) {
        hideLightbox();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !lightbox.classList.contains('hidden')) {
        hideLightbox();
    }
});


        lucide.createIcons();

        const themeToggle = document.getElementById('themeToggle');

        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            lucide.createIcons();
        });

        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });
    </script>

</body>
</html>
