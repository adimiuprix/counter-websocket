<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Nebula Counter | Real-time Nexus</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&family=Syncopate:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Reverb/Echo Assets (Tetap butuh JS build untuk Echo) -->
    @vite(['resources/js/app.js'])

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Space Grotesk', 'sans-serif'],
                        display: ['Syncopate', 'sans-serif'],
                    },
                    colors: {
                        nitro: '#00FF9C',
                        cyber: '#7000FF',
                        void: '#0A0A0B',
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer utilities {
            .text-glow {
                text-shadow: 0 0 20px rgba(0, 255, 156, 0.4);
            }

            .bg-cyber-gradient {
                background: linear-gradient(135deg, #7000FF 0%, #00FF9C 100%);
            }
        }
    </style>

    <style>
        body {
            background-color: #0A0A0B;
            color: #FFFFFF;
            overflow: hidden;
        }

        .bg-pattern {
            background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 40px 40px;
        }

        .gradient-sphere {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(112, 0, 255, 0.15) 0%, rgba(0, 255, 156, 0.05) 50%, transparent 70%);
            filter: blur(80px);
            z-index: -1;
        }

        #counter-display {
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.05em;
        }

        @keyframes scanline {
            0% {
                transform: translateY(-100%);
            }

            100% {
                transform: translateY(100%);
            }
        }

        .scanline {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(to bottom, transparent, rgba(0, 255, 156, 0.1), transparent);
            animation: scanline 8s linear infinite;
        }

        .btn-glitch {
            position: relative;
            transition: all 0.3s ease;
        }

        .btn-glitch:active {
            transform: scale(0.98);
            filter: hue-rotate(90deg);
        }
    </style>
</head>

<body class="bg-void min-h-screen flex items-center justify-center font-sans antialiased relative">

    <div class="bg-pattern absolute inset-0"></div>
    <div class="gradient-sphere top-[-200px] left-[-100px]"></div>
    <div class="gradient-sphere bottom-[-200px] right-[-100px]"></div>
    <div class="scanline"></div>

    <div class="relative w-full max-w-2xl px-6">
        <!-- Header -->
        <div class="flex flex-col items-center mb-12 space-y-4">
            <div
                class="flex items-center space-x-3 bg-white/5 border border-white/10 px-4 py-2 rounded-full backdrop-blur-md">
                <span class="flex h-2 w-2 rounded-full bg-nitro animate-ping"></span>
                <span class="text-[10px] font-display font-bold tracking-[0.2em] text-white/60">LIVE NEXUS SYSTEM</span>
            </div>
        </div>

        <!-- Main Card -->
        <div class="relative group">
            <!-- Glow Border -->
            <div
                class="absolute -inset-1 bg-gradient-to-r from-cyber via-nitro to-cyber rounded-[40px] blur opacity-20 group-hover:opacity-40 transition duration-1000">
            </div>

            <div
                class="relative bg-void/80 border border-white/10 rounded-[38px] p-12 backdrop-blur-3xl overflow-hidden">
                <!-- Inner Design Elements -->
                <div class="absolute top-0 right-0 p-8 opacity-20">
                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                        <circle cx="30" cy="30" r="28" stroke="white" stroke-dasharray="4 4" />
                    </svg>
                </div>

                <div class="text-center relative z-10">
                    <span class="text-[10px] font-display text-nitro/80 tracking-widest uppercase mb-4 block">Current
                        Magnitude</span>

                    <div class="relative flex items-center justify-center my-8">
                        <h1 id="counter-display"
                            class="text-[12rem] font-bold leading-none tracking-tighter text-white drop-shadow-[0_0_30px_rgba(255,255,255,0.1)]">
                            {{ $count }}
                        </h1>
                    </div>

                    <div class="grid grid-cols-1 gap-6 mt-12">
                        <button id="increment-btn"
                            class="btn-glitch group relative overflow-hidden bg-white text-void hover:bg-nitro transition-colors duration-500 rounded-2xl py-6 flex items-center justify-center space-x-3">
                            <span class="font-display font-bold text-sm tracking-tighter">PULSE TRIGGER</span>
                            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Footer -->
        <div class="grid grid-cols-3 gap-4 mt-8 px-4">
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                <p class="text-[9px] font-display text-white/40 mb-1">NETWORK</p>
                <p class="text-xs font-bold text-nitro">REVERB.IO</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                <p class="text-[9px] font-display text-white/40 mb-1">LATENCY</p>
                <p class="text-xs font-bold text-white"><span id="latency">-</span>ms</p>
            </div>
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                <p class="text-[9px] font-display text-white/40 mb-1">STATUS</p>
                <p class="text-xs font-bold text-white uppercase">Syncing</p>
            </div>
        </div>

        <p class="text-center mt-12 text-[10px] text-white/20 tracking-[0.3em] font-display uppercase">Collective
            Consciousness Interface v1.0</p>
    </div>

    <!-- Background Audio (Silent Trigger for UI feel) -->
    <audio id="click-sound" src="https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3"
        preload="auto"></audio>

    <script type="module">
        document.addEventListener('DOMContentLoaded', function() {
            const display = document.getElementById('counter-display');
            const btn = document.getElementById('increment-btn');
            const latency = document.getElementById('latency');
            const sound = document.getElementById('click-sound');

            function triggerHaptic() {
                if (window.navigator && window.navigator.vibrate) {
                    window.navigator.vibrate(10);
                }
            }

            btn.addEventListener('click', async () => {
                const start = Date.now();
                btn.disabled = true;
                sound.currentTime = 0;
                sound.volume = 0.2;
                sound.play().catch(() => {});
                triggerHaptic();

                try {
                    const response = await axios.post('{{ route('counter.increment') }}', {}, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    });
                    latency.innerText = Date.now() - start;
                    display.innerText = response.data.count;

                    // Animation
                    display.animate([{
                            transform: 'scale(1)',
                            filter: 'blur(0px)'
                        },
                        {
                            transform: 'scale(1.05)',
                            filter: 'blur(2px)',
                            opacity: 0.8
                        },
                        {
                            transform: 'scale(1)',
                            filter: 'blur(0px)'
                        }
                    ], {
                        duration: 200,
                        easing: 'ease-out'
                    });

                } catch (error) {
                    console.error('Pulse failed');
                } finally {
                    btn.disabled = false;
                }
            });

            // Listen for Real-time Updates
            window.Echo.channel('counter-channel')
                .listen('.counter.updated', (e) => {
                    display.innerText = e.count;

                    // Remote Pulse Animation
                    display.animate([{
                            color: '#FFFFFF'
                        },
                        {
                            color: '#00FF9C',
                            transform: 'translateY(-5px)'
                        },
                        {
                            color: '#FFFFFF',
                            transform: 'translateY(0)'
                        }
                    ], {
                        duration: 400
                    });
                });
        });
    </script>
</body>

</html>
