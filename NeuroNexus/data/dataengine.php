<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scale Data Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #000;
        }
        .logo-icon {
            background: linear-gradient(135deg, #3B82F6, #8B5CF6, #EC4899);
            transform: rotate(45deg);
        }
        .logo-inner {
            transform: rotate(-45deg);
        }
        .grid-tunnel {
            perspective: 1000px;
        }
        .tunnel-segment {
            transform-style: preserve-3d;
            position: relative;
        }
        .tunnel-path {
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, rgba(255,255,255,0.3), rgba(255,255,255,0.8), rgba(255,255,255,0.3));
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }
        .data-particle {
            position: absolute;
            border-radius: 50%;
            background: white;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.8);
        }
        .stage-label {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
        }
        .neon-glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.6);
        }
        .company-logo {
            filter: grayscale(100%) brightness(2);
            opacity: 0.8;
            transition: all 0.3s ease;
        }
        .company-logo:hover {
            filter: grayscale(0%) brightness(1);
            opacity: 1;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-5px) translateX(2px); }
            50% { transform: translateY(-10px) translateX(-2px); }
            75% { transform: translateY(-5px) translateX(2px); }
        }
    </style>
</head>
<body class="text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
        <!-- Main Content -->
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-8">
            <!-- Left Side -->
            <div class="lg:w-1/2 space-y-6">
                <div class="flex items-center space-x-3">
                    <div class="logo-icon w-12 h-12 rounded-md flex items-center justify-center">
                        <div class="logo-inner w-6 h-6 border-2 border-white rounded-sm"></div>
                    </div>
                    <span class="text-gray-400 text-sm font-medium">scale</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">Data Engine</h1>
                <p class="text-gray-400 text-lg sm:text-xl max-w-lg">
                    Collect, curate, and annotate data. Train models and evaluate. Repeat.
                </p>
                <button class="bg-white text-black font-medium px-6 py-3 rounded-md hover:bg-gray-100 transition duration-300 flex items-center">
                    Book a Demo 
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <!-- Right Side - 3D Grid Tunnel -->
            <div class="lg:w-1/2 w-full grid-tunnel relative h-64 sm:h-80 lg:h-96">
                <div class="tunnel-segment w-full h-full relative">
                    <!-- Tunnel path -->
                    <div class="tunnel-path top-1/2"></div>
                    
                    <!-- Stages -->
                    <div class="absolute top-1/2 left-0 transform -translate-y-1/2 w-full flex justify-between px-4 sm:px-8">
                        <!-- Raw Data -->
                        <div class="relative">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full neon-glow flex items-center justify-center">
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-blue-500 rounded-full"></div>
                            </div>
                            <div class="stage-label text-sm sm:text-base">Raw Data</div>
                        </div>
                        
                        <!-- Curate -->
                        <div class="relative">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full neon-glow flex items-center justify-center">
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-purple-500 rounded-full"></div>
                            </div>
                            <div class="stage-label text-sm sm:text-base">Curate</div>
                        </div>
                        
                        <!-- Annotate -->
                        <div class="relative">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full neon-glow flex items-center justify-center">
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-pink-500 rounded-full"></div>
                            </div>
                            <div class="stage-label text-sm sm:text-base">Annotate</div>
                        </div>
                        
                        <!-- Evaluate -->
                        <div class="relative">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full neon-glow flex items-center justify-center">
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-blue-400 rounded-full"></div>
                            </div>
                            <div class="stage-label text-sm sm:text-base">Evaluate</div>
                        </div>
                        
                        <!-- HQ Data -->
                        <div class="relative">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white rounded-full neon-glow flex items-center justify-center">
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-green-400 rounded-full"></div>
                            </div>
                            <div class="stage-label text-sm sm:text-base">HQ Data</div>
                        </div>
                    </div>
                    
                    <!-- Data particles -->
                    <div class="data-particle w-2 h-2 sm:w-3 sm:h-3" style="top: 45%; left: 10%; animation-delay: 0s;"></div>
                    <div class="data-particle w-1 h-1 sm:w-2 sm:h-2" style="top: 55%; left: 30%; animation-delay: 0.3s;"></div>
                    <div class="data-particle w-2 h-2 sm:w-3 sm:h-3" style="top: 50%; left: 50%; animation-delay: 0.6s;"></div>
                    <div class="data-particle w-1 h-1 sm:w-2 sm:h-2" style="top: 48%; left: 70%; animation-delay: 0.9s;"></div>
                    <div class="data-particle w-2 h-2 sm:w-3 sm:h-3" style="top: 52%; left: 85%; animation-delay: 1.2s;"></div>
                    
                    <!-- Arrows between stages -->
                    <svg class="absolute top-1/2 left-0 w-full h-2 -translate-y-1/2" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <marker id="arrowhead" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto">
                                <polygon points="0 0, 10 3.5, 0 7" fill="white" />
                            </marker>
                        </defs>
                        <line x1="5%" y1="50%" x2="95%" y2="50%" stroke="white" stroke-width="1" stroke-dasharray="4,4" marker-end="url(#arrowhead)" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Trusted By Section -->
        <div class="mt-24 sm:mt-32">
            <p class="text-center text-gray-400 mb-6">Trusted by</p>
            <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-8 md:gap-10">
                <!-- Company logos (using text for simplicity, replace with actual logos in production) -->
                <div class="company-logo text-lg font-bold">OpenAI</div>
                <div class="company-logo text-lg font-bold">Meta</div>
                <div class="company-logo text-lg font-bold">Microsoft</div>
                <div class="company-logo text-lg font-bold">GM</div>
                <div class="company-logo text-lg font-bold">Adept</div>
                <div class="company-logo text-lg font-bold">Cohere</div>
                <div class="company-logo text-lg font-bold">Instacart</div>
                <div class="company-logo text-lg font-bold">Square</div>
                <div class="company-logo text-lg font-bold">Pinterest</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate data particles
            const particles = document.querySelectorAll('.data-particle');
            
            particles.forEach(particle => {
                // Randomize initial positions slightly
                const randomY = Math.random() * 20 - 10;
                const randomX = Math.random() * 10 - 5;
                particle.style.top = `calc(${particle.style.top} + ${randomY}px)`;
                particle.style.left = `calc(${particle.style.left} + ${randomX}px)`;
                
                // Add animation
                particle.style.animation = `float ${3 + Math.random() * 2}s infinite ease-in-out`;
                particle.style.animationDelay = `${Math.random() * 2}s`;
            });
            
            // Button hover effect
            const demoButton = document.querySelector('button');
            demoButton.addEventListener('mouseenter', () => {
                demoButton.querySelector('svg').style.transform = 'translateX(3px)';
            });
            demoButton.addEventListener('mouseleave', () => {
                demoButton.querySelector('svg').style.transform = 'translateX(0)';
            });
            
            // Make tunnel segments interactive
            const tunnelSegments = document.querySelectorAll('.tunnel-segment > div:not(.tunnel-path)');
            tunnelSegments.forEach(segment => {
                segment.addEventListener('mouseenter', () => {
                    segment.querySelector('div').style.transform = 'scale(1.1)';
                    segment.querySelector('div').style.boxShadow = '0 0 20px rgba(59, 130, 246, 0.8)';
                });
                segment.addEventListener('mouseleave', () => {
                    segment.querySelector('div').style.transform = 'scale(1)';
                    segment.querySelector('div').style.boxShadow = '0 0 10px rgba(59, 130, 246, 0.5)';
                });
            });
        });
    </script>
</body>
</html>