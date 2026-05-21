<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SmartFinanceIA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body>

<div class="login-wrapper">

    <div class="row login-card g-0">

        <!-- FORMULARIO -->
        <div class="col-md-6">

            <div class="login-form">

                <div class="mb-5">

                    <div class="icon-box">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>

                    <h1 class="brand">
                        SmartFinanceIA
                    </h1>

                    <p class="subtitle">
                        Administra tus finanzas inteligentes de forma rápida y segura.
                    </p>

                </div>

                <form action="../../controllers/procesar_login.php" method="POST">

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Correo electrónico
                        </label>

                        <input type="email"
                               name="correo"
                               class="form-control"
                               placeholder="ejemplo@correo.com"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Contraseña
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="********"
                               required>
                    </div>

                    <div class="d-grid mt-4">

                        <button class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Iniciar Sesión
                        </button>

                    </div>

                </form>

                <div class="text-center mt-4 extra-links">

                    <small>
                        ¿No tienes cuenta?
                        <a href="../../views/auth/register.php">
                            Regístrate aquí
                        </a>
                    </small>

                </div>

            </div>

        </div>

        <!-- LADO DERECHO -->
        <div class="col-md-6 finance-side d-none d-md-block">

            <div class="overlay"></div>

            <div class="finance-content">

                <h1 class="finance-title">
                    Controla tu dinero
                </h1>

                <p class="finance-text">
                    Lleva el control total de tus ingresos,
                    gastos, inversiones y metas financieras
                    en una sola plataforma moderna e inteligente.
                </p>

                <div class="mt-4">

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3"></i>
                        Seguridad avanzada
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3"></i>
                        Reportes financieros
                    </div>

                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-3"></i>
                        Inteligencia Artificial
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>