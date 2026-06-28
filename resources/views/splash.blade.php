<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Catatan Mahasiswa</title>
    <meta http-equiv="refresh" content="3;url=/token">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            text-align: center;
            animation: fadeIn 1s ease-in;
        }

        .logo {
            width: 120px;
            height: 120px;
            margin: 0 auto 25px;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo svg {
            width: 70px;
            height: 70px;
        }

        h1 {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        p {
            font-size: 18px;
            opacity: 0.9;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .loading-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
        }

        .loading-dots span {
            width: 12px;
            height: 12px;
            background: white;
            border-radius: 50%;
            display: inline-block;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots span:nth-child(2) { animation-delay: -0.16s; }

        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 480px) {
            h1 { font-size: 28px; }
            .logo { width: 90px; height: 90px; }
            .logo svg { width: 50px; height: 50px; }
            p { font-size: 15px; }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Logo SVG (Buku + Graduation Cap) -->
    <div class="logo">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Buku -->
            <rect x="20" y="35" width="60" height="45" rx="4" fill="#1e3c72" stroke="white" stroke-width="3"/>
            <line x1="35" y1="45" x2="65" y2="45" stroke="white" stroke-width="2.5"/>
            <line x1="35" y1="52" x2="65" y2="52" stroke="white" stroke-width="2.5"/>
            <line x1="35" y1="59" x2="55" y2="59" stroke="white" stroke-width="2.5"/>
            <!-- Graduation Cap -->
            <path d="M50 18 L18 35 L50 52 L82 35 L50 18Z" fill="white" stroke="#1e3c72" stroke-width="3"/>
            <rect x="44" y="50" width="12" height="8" fill="white" rx="2"/>
            <circle cx="50" cy="58" r="4" fill="#1e3c72"/>
            <!-- Toga -->
            <rect x="38" y="64" width="24" height="6" rx="2" fill="white"/>
            <rect x="42" y="70" width="16" height="8" rx="2" fill="white"/>
        </svg>
    </div>

    <h1>🎓 Catatan Mahasiswa</h1>
    <p>Kelola Mata Kuliah, Tugas, dan Materi</p>

    <div class="loading-dots">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

</body>
</html>