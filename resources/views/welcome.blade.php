<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank BKK - Legal Management System</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 25%, #2563eb 50%, #3b82f6 75%, #60a5fa 100%);
            color: white;
            min-height: 100vh;
            padding: 80px 20px 20px;
            overflow-x: hidden;
        }
        
        .nav-top {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            padding: 15px 20px;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-brand {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            min-height: calc(100vh - 120px);
        }
        
        .hero-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .hero-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
        }
        
        .hero-left h1 {
            font-size: 64px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #ffffff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-left p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 30px;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.15);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        
        .feature-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .feature-desc {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.5;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 18px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #1e40af, #2563eb);
            color: white;
            box-shadow: 0 8px 32px rgba(30, 64, 175, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(30, 64, 175, 0.6);
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-3px);
        }
        
        .hero-right {
            display: flex;
            justify-content: center;
        }
        
        .dashboard-mockup {
            background: white;
            color: #333;
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            transform: perspective(1000px) rotateY(-15deg) rotateX(10deg);
            transition: transform 0.3s ease;
            max-width: 500px;
            width: 100%;
        }
        
        .dashboard-mockup:hover {
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
        }
        
        .mockup-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .mockup-logo {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            padding: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .mockup-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .mockup-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .mockup-subtitle {
            font-size: 14px;
            color: #6b7280;
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border-left: 4px solid #1e40af;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
        }
        
        .case-preview {
            background: #f8fafc;
            border-radius: 15px;
            padding: 20px;
        }
        
        .case-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .case-row:last-child {
            border-bottom: none;
        }
        
        .case-code {
            font-weight: bold;
            color: #374151;
            font-size: 14px;
        }
        
        .case-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-closed {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            z-index: -1;
        }
        
        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 8s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            top: 10%;
            left: 10%;
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            top: 50%;
            right: 10%;
            width: 150px;
            height: 150px;
            background: white;
            border-radius: 30px;
            animation-delay: 3s;
        }
        
        .shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            animation-delay: 6s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 70px 15px 15px;
            }
            
            .container {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }
            
            .hero-left h1 {
                font-size: 48px;
            }
            
            .hero-left p {
                font-size: 18px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-mockup {
                transform: none;
                margin-top: 30px;
            }
            
            .nav-links {
                gap: 10px;
            }
            
            .nav-link {
                padding: 8px 15px;
                font-size: 14px;
            }
            
            .cta-buttons {
                justify-content: center;
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .hero-left h1 {
                font-size: 36px;
            }
            
            .stats-row {
                grid-template-columns: 1fr;
            }
            
            .btn {
                padding: 15px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    @if (Route::has('login'))
        <nav class="nav-top">
            <div class="nav-content">
                <a href="/" class="nav-brand">
                    <img src="{{ asset('images/logo-bkk-png-21.png') }}" alt="Logo BKK" class="nav-logo">
                    Bank BKK
                </a>
                <div class="nav-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    <div class="container">
        <div class="hero-left">
            <div class="hero-header">
                <img src="{{ asset('images/logo-bkk-png-21.png') }}" alt="Logo Bank BKK" class="hero-logo">
                <div>
                    <h2 style="font-size: 28px; font-weight: bold; margin-bottom: 5px;">Bank BKK</h2>
                    <p style="font-size: 16px; opacity: 0.8; margin: 0;">Legal Case Management System</p>
                </div>
            </div>
            <h1>Legal Management Made Simple</h1>
            <p>Platform digital terdepan untuk mengelola seluruh aspek permasalahan hukum Bank BKK dengan efisiensi tinggi dan transparansi penuh.</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">📋</span>
                    <div class="feature-title">Manajemen Sengketa</div>
                    <div class="feature-desc">Kelola semua jenis sengketa hukum secara terpusat</div>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📊</span>
                    <div class="feature-title">Real-time Tracking</div>
                    <div class="feature-desc">Pantau progress setiap sengketa secara real-time</div>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">🤝</span>
                    <div class="feature-title">Perikatan</div>
                    <div class="feature-desc">Kelola MOU dan kontrak dengan mudah</div>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📈</span>
                    <div class="feature-title">Smart Reports</div>
                    <div class="feature-desc">Generate laporan komprehensif otomatis</div>
                </div>
            </div>
            
            <div class="cta-buttons">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        🚀 Go to Dashboard
                    </a>
                    <a href="{{ route('legal-cases.index') }}" class="btn btn-secondary">
                        📋 View Cases
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        🔐 Login to System
                    </a>
                @endauth
            </div>
        </div>

        <div class="hero-right">
            <div class="dashboard-mockup">
                <div class="mockup-header">
                    <div class="mockup-logo">
                        <img src="{{ asset('images/logo-bkk-png-21.png') }}" alt="Logo BKK">
                    </div>
                    <div>
                        <div class="mockup-title">Legal Dashboard</div>
                        <div class="mockup-subtitle">Sistem Permasalahan Hukum</div>
                    </div>
                </div>
                
                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-number">147</div>
                        <div class="stat-label">Total Sengketa</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">23</div>
                        <div class="stat-label">Aktif</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Resolved</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Perikatan</div>
                    </div>
                </div>
                
                <div class="case-preview">
                    <div class="case-row">
                        <span class="case-code">KB-2025-01-001</span>
                        <span class="case-badge badge-active">Aktif</span>
                    </div>
                    <div class="case-row">
                        <span class="case-code">SN-2025-01-002</span>
                        <span class="case-badge badge-closed">Selesai</span>
                    </div>
                    <div class="case-row">
                        <span class="case-code">CP-2025-01-003</span>
                        <span class="case-badge badge-active">Progress</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>