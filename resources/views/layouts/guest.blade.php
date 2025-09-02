<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Sistem Manajemen Hukum - PT BPR BKK PURWODADI (Perseroda)</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo-bkk-png-21.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-bkk-png-21.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- BKK Custom Theme -->
        <link rel="stylesheet" href="{{ asset('css/bkk-theme.css') }}">
        
        <!-- Custom Animation Style -->
        <style>
            @keyframes gradientMove {
                0% {
                    background-position: 100% 100%;
                }
                25% {
                    background-position: 0% 100%;
                }
                50% {
                    background-position: 0% 0%;
                }
                75% {
                    background-position: 100% 0%;
                }
                100% {
                    background-position: 100% 100%;
                }
            }
            
            @keyframes smoothFlip {
                0% {
                    transform: rotateY(0deg) scale(1);
                    opacity: 1;
                }
                50% {
                    transform: rotateY(180deg) scale(0.95);
                    opacity: 0.9;
                }
                100% {
                    transform: rotateY(360deg) scale(1);
                    opacity: 1;
                }
            }
            
            @keyframes fadeOut {
                0% {
                    opacity: 1;
                    transform: scale(1);
                }
                100% {
                    opacity: 0;
                    transform: scale(0.95);
                }
            }
            
            .animated-gradient {
                background: linear-gradient(135deg, var(--bkk-blue-dark), var(--bkk-blue), var(--bkk-blue-light), var(--bkk-yellow-dark), var(--bkk-yellow), var(--bkk-blue-light), var(--bkk-blue-dark));
                background-size: 400% 400%;
                animation: gradientMove 39s ease-in-out infinite;
                transition: all 0.3s ease;
                will-change: background-position;
            }
            
            .backflip-animation {
                animation: smoothFlip 0.6s linear;
                transform-style: preserve-3d;
                will-change: transform, opacity;
            }
            
            .fade-out-animation {
                animation: fadeOut 0.3s ease-out forwards;
            }
            
            .auth-form-container {
                perspective: 1200px;
                transform-style: preserve-3d;
                transition: all 0.3s ease;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased overflow-hidden">
        <div class="animated-gradient fixed inset-0"></div>
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
            <div class="text-center">
                <a href="/" class="flex flex-col items-center space-y-3">
                    <img src="{{ asset('images/logo-bkk-png-21.png') }}?v={{ time() }}" alt="BKK Jawa Tengah" class="h-20 w-auto" loading="eager">
                    <div class="text-white font-bold drop-shadow-lg">
                        <div class="text-xl">BANK BKK</div>
                        <div class="text-sm text-white/90">PT BPR BKK PURWODADI (Perseroda)</div>
                        <div class="text-xs text-white/80 mt-1">Sistem Manajemen Hukum</div>
                    </div>
                </a>
            </div>

            <div class="auth-form-container w-full sm:max-w-md mt-6 px-6 py-8 bg-white/20 backdrop-blur-lg shadow-2xl overflow-hidden sm:rounded-2xl border border-white/30" id="authContainer">
                {{ $slot }}
                
                <!-- Back to Welcome Button -->
                <div class="mt-6 text-center">
                    <a href="{{ route('welcome') }}" 
                       class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white text-sm font-medium hover:bg-white/20 hover:border-white/30 transition-all duration-200 space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
            
            <div class="mt-8 text-center text-xs text-white/80 drop-shadow">
                © 2025 PT BPR BKK PURWODADI (Perseroda)
            </div>
        </div>
        
        <script>
            let isTransitioning = false;
            
            function instantTransition(targetUrl) {
                if (isTransitioning) return;
                isTransitioning = true;
                
                const container = document.getElementById('authContainer');
                
                // Immediate animation start
                container.classList.add('backflip-animation');
                
                // Navigate at exactly the right moment (middle of flip)
                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 300); // Navigate at 50% of animation
            }
            
            document.addEventListener('DOMContentLoaded', function() {
                const authLinks = document.querySelectorAll('a[href*="login"], a[href*="register"]');
                authLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Immediate visual feedback
                        this.style.transform = 'scale(0.95)';
                        this.style.transition = 'transform 0.1s ease';
                        
                        // Start transition immediately
                        const targetUrl = this.href;
                        instantTransition(targetUrl);
                    });
                });
                
                // Instant entrance - no delay
                const container = document.getElementById('authContainer');
                container.style.transition = 'all 0.3s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0) scale(1)';
            });
        </script>
    </body>
</html>
