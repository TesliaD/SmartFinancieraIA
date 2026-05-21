<?php
session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nuevo Movimiento | SmartFinanceIA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/agregar.css">

</head>

<body>

<div class="page-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div>

            <h2 class="logo">

                <i class="bi bi-bar-chart-line-fill"></i>
                SmartFinanceIA

            </h2>

            <div class="menu mt-5">

                <a href="../dashboard/dashboard.php">
                    <i class="bi bi-grid-fill"></i>
                    Dashboard
                </a>

                <a href="#" class="active">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Movimiento
                </a>

                <a href="../movimientos/listar.php">
                    <i class="bi bi-clock-history"></i>
                    Movimientos
                </a>

            </div>

        </div>

        <a href="../../controllers/logout.php" class="logout-btn">

            <i class="bi bi-box-arrow-left"></i>
            Cerrar sesión

        </a>

    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="topbar">

            <div>

                <h1>
                    Nuevo Movimiento
                </h1>

                <p>
                    Registra ingresos y gastos de forma inteligente.
                </p>

            </div>

        </div>

        <!-- FORMULARIO -->
        <div class="glass-card mt-4">

            <div class="form-header">

                <div class="form-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <h3>
                        Agregar Movimiento
                    </h3>

                    <small>
                        Completa la información financiera
                    </small>
                </div>

            </div>

            <form action="../../controllers/guardar_movimiento.php"
                  method="POST"
                  class="mt-4">

                <!-- TIPO -->
                <div class="mb-4">

                    <label class="form-label">
                        Tipo de movimiento
                    </label>

                    <select name="tipo"
                            class="form-control"
                            required>

                        <option value="">
                            Seleccione tipo
                        </option>

                        <option value="ingreso">
                            Ingreso
                        </option>

                        <option value="gasto">
                            Gasto
                        </option>

                    </select>

                </div>

                <!-- CATEGORIA -->
                <div class="mb-4">

                    <label class="form-label">
                        Categoría
                    </label>

                    <input type="text"
                           name="categoria"
                           class="form-control"
                           placeholder="Ej. Comida, Salario, Transporte..."
                           required>

                </div>

                <!-- DESCRIPCION -->
                <div class="mb-4">

                    <label class="form-label">
                        Descripción
                    </label>

                    <input type="text"
                           name="descripcion"
                           class="form-control"
                           placeholder="Descripción opcional">

                </div>

                <!-- MONTO -->
                <div class="mb-4">

                    <label class="form-label">
                        Monto
                    </label>

                    <input type="number"
                           step="0.01"
                           name="monto"
                           class="form-control"
                           placeholder="$0.00"
                           required>

                </div>

                <!-- FECHA -->
                <div class="mb-4">

                    <label class="form-label">
                        Fecha
                    </label>

                    <input type="date"
                           name="fecha"
                           class="form-control"
                           required>

                </div>

                <!-- BOTONES -->
                <div class="d-flex gap-3 mt-5">

                    <button class="btn-save">

                        <i class="bi bi-check-circle-fill me-2"></i>
                        Guardar Movimiento

                    </button>

                    <a href="../dashboard/index.php"
                       class="btn-cancel">

                        Cancelar

                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>