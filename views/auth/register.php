<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Registro | SmartFinanceIA
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="../../assets/css/register.css">

</head>

<body>

<div class="register-wrapper">

    <div class="row register-card g-0">

        <!-- FORMULARIO -->
        <div class="col-lg-6">

            <div class="register-form">

                <!-- LOGO -->
                <div class="mb-5">

                    <div class="icon-box">

                        <i class="bi bi-wallet2"></i>

                    </div>

                    <h1 class="brand">
                        SmartFinanceIA
                    </h1>

                    <p class="subtitle">
                        Crea tu cuenta y comienza
                        a administrar tus finanzas
                        de forma inteligente.
                    </p>

                </div>

                <!-- FORM -->
                <form action="../../controllers/guardar_usuario.php"
                      method="POST">

                    <!-- NOMBRE -->
                    <div class="mb-4">

                        <label class="form-label">

                            Nombre completo

                        </label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               placeholder="Ingresa tu nombre"
                               required>

                    </div>

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label class="form-label">

                            Correo electrónico

                        </label>

                        <input type="email"
                               name="correo"
                               class="form-control"
                               placeholder="ejemplo@correo.com"
                               required>

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4">

                        <label class="form-label">

                            Contraseña

                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="********"
                               required>

                    </div>

                    <!-- BOTON -->
                    <div class="d-grid mt-4">

                        <button class="btn-register">

                            <i class="bi bi-person-plus-fill me-2"></i>
                            Crear Cuenta

                        </button>

                    </div>

                </form>

                <!-- LOGIN -->
                <div class="text-center mt-4 login-link">

                    <small>

                        ¿Ya tienes una cuenta?

                        <a href="login.php">

                            Inicia sesión

                        </a>

                    </small>

                </div>

            </div>

        </div>

        <!-- LADO DERECHO -->
        <div class="col-lg-6 register-side d-none d-lg-block">

            <div class="overlay"></div>

            <div class="side-content">

                <h1 class="side-title">

                    Control total
                    de tus finanzas

                </h1>

                <p class="side-text">

                    Organiza ingresos,
                    gastos, estadísticas
                    y recomendaciones
                    inteligentes en una
                    sola plataforma moderna.

                </p>

                <div class="features mt-5">

                    <div class="feature-item">

                        <i class="bi bi-check-circle-fill"></i>

                        IA Financiera

                    </div>

                    <div class="feature-item">

                        <i class="bi bi-check-circle-fill"></i>

                        Estadísticas inteligentes

                    </div>

                    <div class="feature-item">

                        <i class="bi bi-check-circle-fill"></i>

                        Seguridad y control

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>