<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neuro Nexus | Explore AI</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Tilt.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tilt.js/1.2.1/tilt.jquery.min.js"></script>
    <style>
        /* Base Styles */
        :root {
            --primary: #6e44ff;
            --secondary: #00e5ff;
            --dark: #0a0a12;
            --darker: #050508;
            --neon-glow: 0 0 10px rgba(110, 68, 255, 0.7),
                         0 0 20px rgba(0, 229, 255, 0.5),
                         0 0 30px rgba(110, 68, 255, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: var(--darker);
            color: white;
            overflow-x: hidden;
        }
        
        /* Particle Network Background */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            opacity: 0.3;
        }
        
        /* Main Container */
        .explore-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 100px 20px;
            position: relative;
        }
        
        /* Header */
        .section-header {
            text-align: center;
            margin-bottom: 80px;
            position: relative;
        }
        
        .section-header h1 {
            font-size: 4.5rem;
            font-weight: 800;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }
        
        .section-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* Explore Grid */
        .explore-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            perspective: 1500px;
        }
        
        /* Explore Card */
        .explore-card {
            background: rgba(15, 15, 25, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            backdrop-filter: blur(10px);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .explore-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(110, 68, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .explore-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--neon-glow);
            border-color: rgba(110, 68, 255, 0.3);
        }
        
        .explore-card:hover::before {
            transform: translateX(100%);
        }
        
        .card-icon {
            font-size: 3.5rem;
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            transition: all 0.3s ease;
        }
        
        .explore-card:hover .card-icon {
            transform: scale(1.1);
            filter: drop-shadow(0 0 10px rgba(110, 68, 255, 0.7));
        }
        
        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(90deg, white, #e0e0e0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .card-desc {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .card-features {
            list-style: none;
            margin-bottom: 30px;
        }
        
        .card-features li {
            padding: 8px 0;
            position: relative;
            padding-left: 25px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .card-features li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 2px;
            background: var(--secondary);
        }
        
        .card-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(110, 68, 255, 0.4);
        }
        
        .card-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(110, 68, 255, 0.6);
        }
        
        /* Floating Orbs */
        .floating-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.2;
            z-index: -1;
        }
        
        .orb-1 {
            width: 300px;
            height: 300px;
            background: var(--primary);
            top: -100px;
            left: -100px;
            animation: float 15s infinite ease-in-out;
        }
        
        .orb-2 {
            width: 400px;
            height: 400px;
            background: var(--secondary);
            bottom: -150px;
            right: -100px;
            animation: float 18s infinite ease-in-out reverse;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translate(0, 0);
            }
            50% {
                transform: translate(50px, 50px);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-header h1 {
                font-size: 3rem;
            }
            
            .explore-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Particle Network Background -->
    <div id="particles-js"></div>
    
    <!-- Floating Orbs -->
    <div class="floating-orb orb-1"></div>
    <div class="floating-orb orb-2"></div>
    
    <!-- Main Content -->
    <section class="explore-container">
        <div class="section-header" data-aos="fade-up">
            <h1>Explore NeuroNexus</h1>
            <p>Discover the limitless possibilities of Neuro Nexus. Dive into our AI ecosystem and unlock the future of intelligent technology.</p>
        </div>
        
        <div class="explore-grid">
            <!-- Products Card -->
            <div class="explore-card" data-aos="fade-up" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                <i class="bi bi-robot card-icon"></i>
                <h3 class="card-title">Products</h3>
                <p class="card-desc">Experience our cutting-edge AI solutions designed to transform industries.</p>
                <ul class="card-features">
                    <li>Chat AI - Conversational intelligence</li>
                    <li>Vision AI - Image recognition</li>
                    <li>Speech AI - Voice synthesis</li>
                    <li>Code AI - Automated programming</li>
                </ul>
                <a href="#" class="card-btn">
                    Explore Products <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <!-- Learn AI Card -->
            <div class="explore-card" data-aos="fade-up" data-aos-delay="100" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                <i class="bi bi-book card-icon"></i>
                <h3 class="card-title">Learn AI</h3>
                <p class="card-desc">Master artificial intelligence with our comprehensive learning resources.</p>
                <ul class="card-features">
                    <li>Beginner to advanced courses</li>
                    <li>Interactive tutorials</li>
                    <li>AI glossary & concepts</li>
                    <li>Certification programs</li>
                </ul>
                <a href="#" class="card-btn">
                    Start Learning <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <!-- Developers Card -->
            <div class="explore-card" data-aos="fade-up" data-aos-delay="200" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                <i class="bi bi-code-slash card-icon"></i>
                <h3 class="card-title">Developers</h3>
                <p class="card-desc">Build the future with our powerful AI APIs and developer tools.</p>
                <ul class="card-features">
                    <li>Comprehensive API docs</li>
                    <li>SDKs for all platforms</li>
                    <li>Sandbox environment</li>
                    <li>Community support</li>
                </ul>
                <a href="#" class="card-btn">
                    Developer Portal <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <!-- Research Card -->
            <div class="explore-card" data-aos="fade-up" data-aos-delay="300" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                <i class="bi bi-file-earmark-bar-graph card-icon"></i>
                <h3 class="card-title">Research</h3>
                <p class="card-desc">Explore our groundbreaking AI research and innovations.</p>
                <ul class="card-features">
                    <li>Latest research papers</li>
                    <li>Case studies</li>
                    <li>Model architectures</li>
                    <li>Benchmark results</li>
                </ul>
                <a href="#" class="card-btn">
                    View Research <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <!-- Community Card -->
            <div class="explore-card" data-aos="fade-up" data-aos-delay="400" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                <i class="bi bi-people card-icon"></i>
                <h3 class="card-title">Community</h3>
                <p class="card-desc">Join our vibrant community of AI enthusiasts and experts.</p>
                <ul class="card-features">
                    <li>AI news & updates</li>
                    <li>Discussion forums</li>
                    <li>Hackathons</li>
                    <li>User spotlights</li>
                </ul>
                <a href="#" class="card-btn">
                    Join Community <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        
    </section>

    <!-- Scripts -->
    <!-- jQuery (for Tilt.js) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Particles.js -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Tilt.js Initialization -->
    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Initialize particle.js
        particlesJS("particles-js", {
            "particles": {
                "number": {
                    "value": 80,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#6e44ff"
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 5
                    }
                },
                "opacity": {
                    "value": 0.5,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#6e44ff",
                    "opacity": 0.2,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 1,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": true,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 0.5
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 40,
                        "duration": 2,
                        "opacity": 8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 200,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 4
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });
        
        // Initialize tilt.js on cards
        $(document).ready(function() {
            $('.explore-card').tilt({
                glare: true,
                maxGlare: 0.2,
                scale: 1.02
            });
        });
    </script>
</body>
</html>