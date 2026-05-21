<?php

session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../../config/conexion.php");

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT * FROM movimientos
WHERE usuario_id='$usuario_id'
ORDER BY fecha DESC";

$resultado = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis Movimientos | SmartFinanceIA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/movimientos.css">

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

                <a href="agregar.php">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Movimiento
                </a>

                <a href="#" class="active">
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

        <!-- TOPBAR -->
        <div class="topbar">

            <div>

                <h1>
                    Mis Movimientos
                </h1>

                <p>
                    Historial completo de ingresos y gastos.
                </p>

            </div>

            <a href="agregar.php" class="btn-add">

                <i class="bi bi-plus-circle-fill me-2"></i>
                Nuevo Movimiento

            </a>

        </div>

        <!-- TABLA -->
        <div class="glass-card mt-4">

            <div class="table-responsive">

                <table class="table custom-table align-middle">

                    <thead>

                        <tr>

                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                            <th>Fecha</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

                        <tr>

                            <!-- TIPO -->
                            <td>

                                <?php if($fila['tipo'] == 'ingreso'){ ?>

                                    <span class="badge-income">

                                        <i class="bi bi-arrow-down-circle-fill"></i>
                                        Ingreso

                                    </span>

                                <?php }else{ ?>

                                    <span class="badge-expense">

                                        <i class="bi bi-arrow-up-circle-fill"></i>
                                        Gasto

                                    </span>

                                <?php } ?>

                            </td>

                            <!-- CATEGORIA -->
                            <td>

                                <?php echo $fila['categoria']; ?>

                            </td>

                            <!-- DESCRIPCION -->
                            <td>

                                <?php echo $fila['descripcion']; ?>

                            </td>

                            <!-- MONTO -->
                            <td>

                                <strong>

                                    $<?php echo number_format($fila['monto'], 2); ?>

                                </strong>

                            </td>

                            <!-- FECHA -->
                            <td>

                                <?php echo $fila['fecha']; ?>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>