<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google AI Studio</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Google Sans', 'Roboto', sans-serif;
            color: #202124;
        }
        
        .hero-section {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dadce0;
        }
        
        .btn-google-blue {
            background-color: #1a73e8;
            color: white;
            border-radius: 4px;
            padding: 10px 24px;
            font-weight: 500;
        }
        
        .btn-google-blue:hover {
            background-color: #1765cc;
            color: white;
        }
        
        .btn-outline {
            border: 1px solid #dadce0;
            border-radius: 4px;
            padding: 10px 24px;
            font-weight: 500;
        }
        
        .model-card {
            transition: all 0.2s ease-in-out;
            border: 1px solid #dadce0;
            border-radius: 8px;
        }
        
        .model-card:hover {
            box-shadow: 0 1px 2px 0 rgba(60,64,67,0.3), 0 1px 3px 1px rgba(60,64,67,0.15);
        }
                :root {
            --google-blue: #1a73e8;
            --google-gray-1: #f8f9fa;
            --google-gray-2: #dadce0;
            --google-gray-3: #5f6368;
            --google-gray-4: #202124;
        }

        body {
            font-family: 'Google Sans', sans-serif;
            color: var(--google-gray-4);
            background-color: var(--google-gray-1);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--google-blue);
        }

        .view-all {
            color: var(--google-blue);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            transition: transform 0.3s;
        }

        .view-all:hover {
            transform: translateX(5px);
        }

        .model-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--google-gray-2);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            height: 100%;
        }

        .model-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .model-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--google-gray-2);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .model-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #4285F4, #34A853);
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
        }

        .model-title {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .model-desc {
            color: var(--google-gray-3);
            font-size: 0.9rem;
        }

        .model-body {
            padding: 1.5rem;
        }

        .badge-container {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .badge {
            background: var(--google-gray-1);
            color: var(--google-gray-4);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .platform-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .platform-item {
            background: var(--google-gray-1);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--google-gray-4);
        }

        .learn-more {
            color: var(--google-blue);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .learn-more:hover {
            gap: 0.75rem;
        }

        /* Custom animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }
        :root {
            --google-blue: #1a73e8;
            --google-gray-1: #f8f9fa;
            --google-gray-2: #dadce0;
            --google-gray-3: #5f6368;
            --google-gray-4: #202124;
            --code-bg: #f6f8fa;
        }

        body {
            font-family: 'Google Sans', sans-serif;
            color: var(--google-gray-4);
            background-color: var(--code-bg);
        }

        .section-header {
            padding: 4rem 0 2rem;
            background-color: var(--code-bg);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--google-blue);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--google-gray-3);
            max-width: 700px;
            margin-bottom: 2rem;
        }

        .tool-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--google-gray-2);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            height: 100%;
            position: relative;
        }

        .tool-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }

        .tool-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--google-blue);
        }

        .tool-header {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .tool-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--google-blue);
            border-radius: 12px;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .tool-title {
            font-size: 1.3rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .tool-desc {
            color: var(--google-gray-3);
            font-size: 0.95rem;
        }

        .tool-body {
            padding: 0 1.5rem 1.5rem;
        }

        .try-btn {
            background: var(--google-blue);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .try-btn:hover {
            background: #1557b0;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(26, 115, 232, 0.2);
        }

        /* Glow animation */
        @keyframes glow {
            0% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(26, 115, 232, 0); }
            100% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0); }
        }

        .glow {
            animation: glow 2s infinite;
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        /* Code-like background pattern */
        .code-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(234, 238, 243, 0.8) 1px, transparent 1px),
                linear-gradient(90deg, rgba(234, 238, 243, 0.8) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.3;
            z-index: -1;
        }
           :root {
            --google-blue: #1a73e8;
            --google-gray-1: #f8f9fa;
            --google-gray-2: #dadce0;
            --google-gray-3: #5f6368;
            --google-gray-4: #202124;
            --section-bg: #f6f8fa;
        }

        body {
            font-family: 'Google Sans', sans-serif;
            color: var(--google-gray-4);
            background-color: white;
        }

        .framework-section {
            background-color: var(--section-bg);
            padding: 5rem 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--google-blue);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--google-gray-3);
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        .framework-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--google-gray-2);
            padding: 2rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }

        .framework-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        .framework-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--google-blue);
        }

        .framework-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .framework-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: white;
            font-size: 1.5rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .framework-name {
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--google-blue);
            margin-bottom: 0;
        }

        .framework-desc {
            color: var(--google-gray-3);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .try-btn {
            background: var(--google-blue);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .try-btn:hover {
            background: #1557b0;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(26, 115, 232, 0.2);
        }

        .divider {
            border: none;
            height: 1px;
            background-color: var(--google-gray-2);
            margin: 2rem auto;
            width: 80%;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes glow {
            0% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(26, 115, 232, 0); }
            100% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0); }
        }

        .glow {
            animation: glow 2s infinite;
        }
          :root {
            --google-blue: #1a73e8;
            --google-gray-1: #f8f9fa;
            --google-gray-2: #dadce0;
            --google-gray-3: #5f6368;
            --google-gray-4: #202124;
        }

        body {
            font-family: 'Google Sans', sans-serif;
            background-color: var(--google-gray-1);
            padding: 2rem 0;
        }

        .grid-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--google-blue);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--google-gray-3);
            max-width: 700px;
            margin: 0 auto;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .grid-item {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--google-gray-2);
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .grid-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .grid-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--google-blue);
        }

        .item-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .item-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: white;
            font-size: 1.5rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .item-title {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--google-blue);
            margin-bottom: 0;
        }

        .item-desc {
            color: var(--google-gray-3);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .try-btn {
            background: var(--google-blue);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .try-btn:hover {
            background: #1557b0;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(26, 115, 232, 0.2);
        }

        .divider {
            grid-column: 1 / -1;
            border: none;
            height: 1px;
            background-color: var(--google-gray-2);
            margin: 1rem 0;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes glow {
            0% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(26, 115, 232, 0); }
            100% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0); }
        }

        .glow {
            animation: glow 2s infinite;
        }
        .google-ai-footer {
  font-family: 'Google Sans', Arial, sans-serif;
  background-color: #f8f9fa;
  color: #202124;
  padding: 40px 20px;
  line-height: 1.6;
}

.footer-content {
  max-width: 1200px;
  margin: 0 auto;
}

.footer-section h3 {
  font-size: 24px;
  margin-bottom: 8px;
}

.footer-section p {
  font-size: 16px;
  color: #5f6368;
  margin-bottom: 32px;
}

.footer-columns {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
  margin-bottom: 40px;
}

.footer-column {
  flex: 1;
  min-width: 180px;
}

.footer-column h4 {
  font-size: 18px;
  margin-bottom: 16px;
}

.footer-column ul {
  list-style: none;
  padding: 0;
  margin: 0 0 16px 0;
}

.footer-column li {
  margin-bottom: 8px;
  color: #5f6368;
  font-size: 14px;
}

.footer-link {
  color: #1a73e8;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
}

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 20px;
  border-top: 1px solid #dadce0;
}

.footer-logo {
  font-size: 20px;
  font-weight: 500;
  color: #5f6368;
}

.footer-links a {
  color: #5f6368;
  text-decoration: none;
  margin-left: 24px;
  font-size: 14px;
}
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="#" style="border: none;border-radius: 5px;">
                <img src="images/n.png" alt="NeuroNexus" height="40" width="90">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Documentation</a>
                    </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#">Try NeuroNexus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Support</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="nav-link btn btn-outline" href="#">Sign in</a>
                    </li>
                     <li class="nav-item ms-2">
                        <a class="nav-link btn btn-outline" href="#">Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold mb-4">Start building</h1>
                    <p class="lead mb-4">Build with NeuroNexus AI Studio</p>
                    <p class="mb-4 text-gray-600">Start building something new, with cutting edge AI models and tools</p>
                    <div class="d-flex gap-3 mb-5">
                        <a href="#" class="btn btn-google-blue">Try NeuroNexus AI Studio</a>
                        <a href="#" class="btn btn-outline">View NeuroNexus API docs</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="images/n.png" alt="AI Studio" class="img-fluid rounded" height="40" width="90">
                </div>
            </div>
        </div>
    </section>

    <!-- Vertex AI Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="fw-bold mb-4">Build with NeuroNexus AI</h2>
                    <p class="mb-4 text-gray-600">Explore 200+ models on our enterprise platform with tools and features for AI development</p>
                    <div class="d-flex gap-3 mb-5">
                        <a href="#" class="btn btn-google-blue">Try NeuroNexus AI</a>
                        <a href="#" class="btn btn-outline">View all models</a>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <img src="images/n.png" alt="NeuroNexus AI" class="img-fluid rounded" height="40" width="90">
                </div>
            </div>
        </div>
    </section>

    <!-- Models Section -->
    <section class="py-5 bg-gray-50">
        <div class="container py-5">
            <h2 class="fw-bold mb-5 text-center">Try Latest Models</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="model-card p-4 h-100">
                        <img src="images/n.png" alt="Gemini" class="mb-3" height="40" width="90">
                        <h3 class="h5 fw-bold mb-2">NeuroNexus</h3>
                        <p class="text-gray-600">Our most intelligent AI models</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="model-card p-4 h-100">
                        <img src="images/g.png" alt="Gemma" class="mb-3" height="60">
                        <h3 class="h5 fw-bold mb-2">Gemma</h3>
                        <p class="text-gray-600">A family of lightweight, state-of-the-art open models</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="model-card p-4 h-100">
                        <img src="images/veo.png" alt="Veo" class="mb-3" height="48">
                        <h3 class="h5 fw-bold mb-2">Veo</h3>
                        <p class="text-gray-600">Our state-of-the-art video generation model</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="model-card p-4 h-100">
                        <img src="images/i.jpg" alt="Imagen" class="mb-3" height="48">
                        <h3 class="h5 fw-bold mb-2">Imagen</h3>
                        <p class="text-gray-600">Our best text-to-image model yet, engineered for creativity</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
      <div class="container py-5 text-center">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="section-title animate__animated animate__fadeInLeft">Try Latest Models</h1>
            <a href="#" class="view-all animate__animated animate__fadeInRight">
                View all models
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="row g-4">
            <!-- Gemini Card -->
            <div class="col-md-6 col-lg-3">
                <div class="model-card animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                    <div class="model-header">
                        <div class="model-icon floating">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="model-title">NeuroNexus</h2>
                            <p class="model-desc">Our most intelligent AI models</p>
                        </div>
                    </div>
                    <div class="model-body">
                        <div class="badge-container">
                            <span class="badge">TW/T</span>
                            <span class="badge">R</span>
                        </div>
                        <ul class="platform-list">
                            <li class="platform-item">NeuroNexus app</li>
                            <li class="platform-item">Google AI Studio</li>
                            <li class="platform-item">Vertex AI Studio</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Gemma Card -->
            <div class="col-md-6 col-lg-3">
                <div class="model-card animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                    <div class="model-header">
                        <div class="model-icon floating" style="background: linear-gradient(135deg, #EA4335, #FBBC05);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 8v4M12 16h.01"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="model-title">Gemma</h2>
                            <p class="model-desc">A family of lightweight, state-of-the-art open models</p>
                        </div>
                    </div>
                    <div class="model-body">
                        <div class="badge-container">
                            <span class="badge">TW/T</span>
                            <span class="badge">R</span>
                        </div>
                        <ul class="platform-list">
                            <li class="platform-item">Google AI Studio</li>
                        </ul>
                        <a href="#" class="learn-more">
                            Learn more
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Veo Card -->
            <div class="col-md-6 col-lg-3">
                <div class="model-card animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                    <div class="model-header">
                        <div class="model-icon floating" style="background: linear-gradient(135deg, #4285F4, #34A853);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="23 7 16 12 23 17 23 7"></polygon>
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                            </svg>
                        </div>
                        <div>
                            <h2 class="model-title">Veo</h2>
                            <p class="model-desc">Our state-of-the-art video generation model</p>
                        </div>
                    </div>
                    <div class="model-body">
                        <div class="badge-container">
                            <span class="badge">TW/T</span>
                            <span class="badge">R</span>
                        </div>
                        <ul class="platform-list">
                            <li class="platform-item">Gemini app</li>
                            <li class="platform-item">Flow</li>
                            <li class="platform-item">Google AI Studio</li>
                            <li class="platform-item">Vertex AI Studio</li>
                        </ul>
                        <a href="#" class="learn-more">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Imagen Card -->
            <div class="col-md-6 col-lg-3">
                <div class="model-card animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                    <div class="model-header">
                        <div class="model-icon floating" style="background: linear-gradient(135deg, #FBBC05, #EA4335);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h2 class="model-title">Imagen</h2>
                            <p class="model-desc">Our best text-to-image model yet, engineered for creativity</p>
                        </div>
                    </div>
                    <div class="model-body">
                        <div class="badge-container">
                            <span class="badge">TW/T</span>
                            <span class="badge">R</span>
                        </div>
                        <ul class="platform-list">
                            <li class="platform-item">Gemini app</li>
                            <li class="platform-item">Whisk</li>
                            <li class="platform-item">Google AI Studio</li>
                            <li class="platform-item">Vertex AI Studio</li>
                        </ul>
                        <a href="#" class="learn-more">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

 <div class="code-pattern"></div>
    
    <div class="container">
        <!-- Section Header -->
        <div class="section-header text-center text-md-start">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="section-title animate__animated animate__fadeInDown">Code with AI assistance</h1>
                    <p class="section-subtitle animate__animated animate__fadeInDown animate__delay-1s">
                        Accelerate development with integrated AI coding assistance
                    </p>
                </div>
            </div>
        </div>

        <!-- Tools Grid -->
        <div class="row g-4 pb-5">
            <!-- Codeb -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                    <div class="tool-header">
                        <div class="tool-icon floating">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Codeb</h2>
                            <p class="tool-desc">AI-first coding experience in browser and free-of-charge accelerators</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Try Codeb
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Jules -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                    <div class="tool-header">
                        <div class="tool-icon floating" style="background: linear-gradient(135deg, #34A853, #FBBC05);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z"></path>
                                <path d="M8 11.857l2.5 2.5 5-5"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Jules</h2>
                            <p class="tool-desc">An AI agent for your GitHub repositories to help you improve and understand your code</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Try Jules
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gemini Code Assist -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                    <div class="tool-header">
                        <div class="tool-icon floating" style="background: linear-gradient(135deg, #4285F4, #EA4335);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Gemini Code Assist</h2>
                            <p class="tool-desc">Coding assistant in popular IDEs like VSCode and IntelliJ at no cost</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Try Gemini Code Assist
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gemini in Android Studio -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                    <div class="tool-header">
                        <div class="tool-icon floating" style="background: linear-gradient(135deg, #0F9D58, #4285F4);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <circle cx="8" cy="10" r="1"></circle>
                                <circle cx="16" cy="10" r="1"></circle>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Gemini in Android Studio</h2>
                            <p class="tool-desc">AI support for every stage of your development lifecycle, right at your fingertips</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Download Android Studio
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Chrome DevTools -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.5s">
                    <div class="tool-header">
                        <div class="tool-icon floating" style="background: linear-gradient(135deg, #EA4335, #FBBC05);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="4"></circle>
                                <line x1="4.93" y1="4.93" x2="9.17" y2="9.17"></line>
                                <line x1="14.83" y1="14.83" x2="19.07" y2="19.07"></line>
                                <line x1="14.83" y1="9.17" x2="19.07" y2="4.93"></line>
                                <line x1="14.83" y1="9.17" x2="18.36" y2="5.64"></line>
                                <line x1="4.93" y1="19.07" x2="9.17" y2="14.83"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Chrome DevTools</h2>
                            <p class="tool-desc">Use AI assistance to streamline debugging across styling, performance, and more</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Try Chrome DevTools
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Firebase Studio -->
            <div class="col-md-6 col-lg-4">
                <div class="tool-card animate__animated animate__fadeInUp" data-wow-delay="0.6s">
                    <div class="tool-header">
                        <div class="tool-icon floating" style="background: linear-gradient(135deg, #FBBC05, #EA4335);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="tool-title">Firebase Studio</h2>
                            <p class="tool-desc">Prototype, build, deploy, & run full-stack, AI apps from your browser</p>
                        </div>
                    </div>
                    <div class="tool-body">
                        <a href="#" class="try-btn glow">
                            Try Firebase Studio
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <section class="grid-section">
        <div class="section-header">
            <h1 class="section-title animate__animated animate__fadeInDown">Leverage frameworks and tools</h1>
            <p class="section-subtitle animate__animated animate__fadeIn animate__delay-1s">
                Develop and deploy models with strong foundations in place
            </p>
        </div>

        <div class="grid-container">
            <!-- Google AI Edge -->
            <div class="grid-item animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                <div class="item-header">
                    <div class="item-icon" style="background: linear-gradient(135deg, #4285F4, #34A853);">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h2 class="item-title">Google AI Edge</h2>
                </div>
                <p class="item-desc">Deploy AI across mobile, web, and embedded applications</p>
                <a href="#" class="try-btn glow">
                    Try Google AI Edge
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Google Cloud -->
            <div class="grid-item animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                <div class="item-header">
                    <div class="item-icon" style="background: linear-gradient(135deg, #EA4335, #FBBC05);">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h2 class="item-title">Google Cloud</h2>
                </div>
                <p class="item-desc">Get personalized AI tool recommendations, and explore pre-built solutions to support your work</p>
                <a href="#" class="try-btn glow">
                    Try Invented AI
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- JAX -->
            <div class="grid-item animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                <div class="item-header">
                    <div class="item-icon" style="background: linear-gradient(135deg, #0F9D58, #4285F4);">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h2 class="item-title">JAX</h2>
                </div>
                <p class="item-desc">Build and train high-performance ML models using accelerator-optimized, differentiable NumPy-like API</p>
                <a href="#" class="try-btn glow">
                    Try JAX
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="divider"></div>

            <!-- TensorFlow -->
            <div class="grid-item animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                <div class="item-header">
                    <div class="item-icon" style="background: linear-gradient(135deg, #FF6D00, #FFAB00);">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h2 class="item-title">TensorFlow</h2>
                </div>
                <p class="item-desc">Build and train ML models for deployment in any environment</p>
                <a href="#" class="try-btn glow">
                    Try TensorFlow
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Keras -->
            <div class="grid-item animate__animated animate__fadeInUp" data-wow-delay="0.5s">
                <div class="item-header">
                    <div class="item-icon" style="background: linear-gradient(135deg, #9C27B0, #673AB7);">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h2 class="item-title">Keras</h2>
                </div>
                <p class="item-desc">Explore easy ways to train models from state-of-the-art LLMs to recommender systems</p>
                <a href="#" class="try-btn glow">
                    Try Keras
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>


<footer class="google-ai-footer">
  <div class="footer-content">
    <div class="footer-section">
      <h3>Follow us</h3>
      <p>Making AI helpful for everyone</p>
    </div>

    <div class="footer-columns">
      <div class="footer-column">
        <h4>Product</h4>
        <ul>
          <li>Discover how AI can be helpful</li>
          <li>For knowledge</li>
          <li>For creativity</li>
          <li>For productivity</li>
          <li>For students</li>
          <li>For experimenting</li>
        </ul>
        <a href="#" class="footer-link">Explore products</a>
      </div>

      <div class="footer-column">
        <h4>Research</h4>
        <ul>
          <li>Tackling challenging problems</li>
          <li>Health</li>
          <li>Science</li>
          <li>Sustainability</li>
        </ul>
        <a href="#" class="footer-link">Explore more research</a>
      </div>

      <div class="footer-column">
        <h4>Built</h4>
        <ul>
          <li>Get started building</li>
          <li>Code with AI assistance</li>
          <li>Leverage frameworks</li>
        </ul>
        <a href="#" class="footer-link">Build with Google AI</a>
      </div>

      <div class="footer-column">
        <h4>Responsibility</h4>
        <ul>
          <li>Responsibility and safety</li>
          <li>Policy</li>
          <li>Building for everyone</li>
          <li>Social impact</li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>About</h4>
        <ul>
          <li>Why AI</li>
          <li>Our AI Journey</li>
          <li>AI Principles</li>
          <li>For organizations</li>
          <li>Learn AI Skills</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-logo">Google</div>
      <div class="footer-links">
        <a href="#">About Google</a>
        <a href="#">Google Products</a>
        <a href="#">Privacy</a>
        <a href="#">Terms</a>
      </div>
    </div>
  </div>
</footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // You can add JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // Example: Add smooth scrolling to all links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
            
            // Example: Add animation to model cards on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            }, { threshold: 0.1 });
            
            document.querySelectorAll('.model-card').forEach(card => {
                observer.observe(card);
            });
        });
              new WOW().init();
        
        // Add hover effects
        document.querySelectorAll('.model-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                const icon = card.querySelector('.model-icon');
                icon.style.transform = 'scale(1.1)';
            });
            
            card.addEventListener('mouseleave', () => {
                const icon = card.querySelector('.model-icon');
                icon.style.transform = 'scale(1)';
            });
        });
      // Initialize WOW.js
        new WOW().init();
        
        // Add hover effects
        document.querySelectorAll('.grid-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const icon = item.querySelector('.item-icon');
                icon.classList.add('floating');
            });
            
            item.addEventListener('mouseleave', () => {
                const icon = item.querySelector('.item-icon');
                icon.classList.remove('floating');
            });
        })
    </script>
</body>
</html>