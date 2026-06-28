<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Token</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .card {
            border-radius: 20px;
            overflow: hidden;
            animation: fadeIn 0.6s ease;
        }

        .logo-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 10px;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .logo-wrapper svg {
            width: 45px;
            height: 45px;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            padding: 25px 20px 15px;
            text-align: center;
            color: white;
        }

        .card-header-custom h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .token-box {
            background: #f0f4ff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 2px dashed #1e3c72;
        }

        .token-box h2 {
            font-size: 32px;
            font-weight: 700;
            color: #1e3c72;
            letter-spacing: 4px;
            margin: 0;
        }

        .token-box small {
            color: #6c757d;
            font-size: 13px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 60, 114, 0.4);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
        }

        .form-control:focus {
            border-color: #1e3c72;
            box-shadow: 0 0 0 0.25rem rgba(30, 60, 114, 0.15);
        }

        .alert {
            border-radius: 12px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .card-header-custom h1 { font-size: 20px; }
            .token-box h2 { font-size: 24px; }
            .logo-wrapper { width: 65px; height: 65px; }
            .logo-wrapper svg { width: 35px; height: 35px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row vh-100 align-items-center justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-lg border-0">

                <!-- Header dengan Logo -->
                <div class="card-header-custom">
                    <div class="logo-wrapper">
                        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="20" y="35" width="60" height="45" rx="4" fill="#1e3c72" stroke="white" stroke-width="3"/>
                            <line x1="35" y1="45" x2="65" y2="45" stroke="white" stroke-width="2.5"/>
                            <line x1="35" y1="52" x2="65" y2="52" stroke="white" stroke-width="2.5"/>
                            <line x1="35" y1="59" x2="55" y2="59" stroke="white" stroke-width="2.5"/>
                            <path d="M50 18 L18 35 L50 52 L82 35 L50 18Z" fill="white" stroke="#1e3c72" stroke-width="3"/>
                            <rect x="44" y="50" width="12" height="8" fill="white" rx="2"/>
                            <circle cx="50" cy="58" r="4" fill="#1e3c72"/>
                            <rect x="38" y="64" width="24" height="6" rx="2" fill="white"/>
                            <rect x="42" y="70" width="16" height="8" rx="2" fill="white"/>
                        </svg>
                    </div>
                    <h1>🔐 Verifikasi Token</h1>
                </div>

                <div class="card-body p-4">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="token-box">
                        <h2>{{ $token }}</h2>
                        <small>Ketik ulang kata di atas</small>
                    </div>

                    <form method="POST" action="/cek-token" class="mt-4">
                        @csrf

                        <input
                            type="text"
                            name="token"
                            class="form-control mb-3"
                            placeholder="Ketik token disini"
                            required
                        >

                        <button
                            type="submit"
                            class="btn btn-primary w-100">
                            Verifikasi
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>