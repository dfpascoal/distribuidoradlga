<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DistribuidoraDLGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
        }
        .login-header {
            background: linear-gradient(135deg, #1a3a5c, #2563eb);
            border-radius: 16px 16px 0 0;
            padding: 2rem;
            text-align: center;
        }
        .login-header h4 { color: #fff; font-weight: 700; margin: 0; }
        .login-header p  { color: rgba(255,255,255,0.75); margin: 0.25rem 0 0; font-size: 0.875rem; }
        .btn-login { background: linear-gradient(135deg, #1a3a5c, #2563eb); border: none; font-weight: 600; }
        .btn-login:hover { background: linear-gradient(135deg, #152e4d, #1d4ed8); }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <i class="bi bi-box-seam fs-1 text-white mb-2 d-block"></i>
            <h4>DistribuidoraDLGA</h4>
            <p>Sistema de Gestão de Produtos Escolares</p>
        </div>
        <div class="card-body p-4">
            {{ $slot }}
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
