<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Under Maintenance | Capital Taxplus</title>
    <link rel="icon" href="{{ asset('images/logoB.jpeg') }}" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0c1b3a;
            color: #fff;
            overflow: hidden;
            position: relative;
        }

        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        body::before {
            width: 500px;
            height: 500px;
            top: -150px;
            right: -100px;
            background: radial-gradient(circle, rgba(0,123,255,0.15) 0%, transparent 70%);
        }
        body::after {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -80px;
            background: radial-gradient(circle, rgba(30,58,138,0.2) 0%, transparent 70%);
        }

        .error-wrapper {
            text-align: center;
            padding: 20px;
            position: relative;
            z-index: 2;
            max-width: 560px;
            width: 100%;
        }

        .error-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 50px 40px 45px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255,255,255,0.05) inset;
            animation: floatIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            position: relative;
            overflow: hidden;
        }

        .error-card::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(0, 123, 255, 0.08);
            pointer-events: none;
        }
        .error-card::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(30, 58, 138, 0.1);
            pointer-events: none;
        }

        @keyframes floatIn {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Pulsing glow for maintenance */
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(96,165,250,0.25); }
            50% { box-shadow: 0 0 20px 6px rgba(96,165,250,0.18); }
        }

        .error-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 28px;
            background: linear-gradient(135deg, rgba(96,165,250,0.15), rgba(96,165,250,0.05));
            border: 2px solid rgba(96,165,250,0.2);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            animation: pulse 2.5s ease-in-out infinite;
        }
        .error-icon i {
            font-size: 2.4rem;
            color: #60a5fa;
        }

        .error-code {
            font-size: 5.5rem;
            font-weight: 900;
            letter-spacing: -3px;
            line-height: 1;
            margin-bottom: 8px;
            background: linear-gradient(90deg, #ffffff, #93c5fd);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .error-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 16px;
            letter-spacing: 0.3px;
        }

        .error-divider {
            width: 56px;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #00c2ff);
            border-radius: 2px;
            margin: 0 auto 20px;
        }

        .error-message {
            font-size: 0.95rem;
            color: #94a3b8;
            line-height: 1.75;
            margin-bottom: 32px;
            position: relative;
            z-index: 1;
        }

        .error-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 34px;
            background: linear-gradient(135deg, #007bff, #00b4ff);
            color: #fff;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 123, 255, 0.35);
            position: relative;
            z-index: 1;
        }
        .error-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 123, 255, 0.5);
            background: linear-gradient(135deg, #0056b3, #007bff);
        }

        .error-footer {
            margin-top: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0.45;
            position: relative;
            z-index: 1;
        }
        .error-footer img {
            height: 28px;
            border-radius: 6px;
        }
        .error-footer span {
            font-size: 0.85rem;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.5px;
        }

        @media (max-width: 576px) {
            .error-card { padding: 40px 24px 35px; }
            .error-code { font-size: 4rem; }
            .error-title { font-size: 1.1rem; }
            .error-icon { width: 74px; height: 74px; border-radius: 18px; }
            .error-icon i { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <div class="error-wrapper">
        <div class="error-card">
            <div class="error-icon">
                <i class="fa-solid fa-gear"></i>
            </div>
            <div class="error-code">503</div>
            <h1 class="error-title">Under Maintenance</h1>
            <div class="error-divider"></div>
            <p class="error-message">
                We're performing scheduled maintenance to improve your experience. We'll be back online shortly. Thank you for your patience!
            </p>
            <a href="{{ url('/') }}" class="error-btn">
                <i class="fa-solid fa-rotate-right"></i> Try Again
            </a>
            <div class="error-footer">
                <img src="{{ asset('images/logoB.jpeg') }}" alt="Logo">
                <span>CAPITAL TAXPLUS</span>
            </div>
        </div>
    </div>
</body>
</html>
