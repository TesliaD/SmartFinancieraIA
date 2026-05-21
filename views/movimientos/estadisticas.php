<?php

session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../../config/conexion.php");

$usuario_id = $_SESSION['usuario_id'];


// ==========================
// INGRESOS
// ==========================
$sql_ingresos = "SELECT SUM(monto) AS total
FROM movimientos
WHERE usuario_id='$usuario_id'
AND tipo='ingreso'";

$resultado_ingresos = mysqli_query($conn, $sql_ingresos);

$fila_ingresos = mysqli_fetch_assoc($resultado_ingresos);

$ingresos = $fila_ingresos['total'] ?: 0;


// ==========================
// GASTOS
// ==========================
$sql_gastos = "SELECT SUM(monto) AS total
FROM movimientos
WHERE usuario_id='$usuario_id'
AND tipo='gasto'";

$resultado_gastos = mysqli_query($conn, $sql_gastos);

$fila_gastos = mysqli_fetch_assoc($resultado_gastos);

$gastos = $fila_gastos['total'] ?: 0;


// ==========================
// BALANCE
// ==========================
$balance = $ingresos - $gastos;


// ==========================
// GASTOS POR CATEGORIA
// ==========================
$sql_categorias = "SELECT categoria,
SUM(monto) AS total
FROM movimientos
WHERE usuario_id='$usuario_id'
AND tipo='gasto'
GROUP BY categoria";

$resultado_categorias = mysqli_query($conn, $sql_categorias);

$categorias = [];
$totales = [];

while($fila = mysqli_fetch_assoc($resultado_categorias)){

    $categorias[] = $fila['categoria'];
    $totales[] = $fila['total'];

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Estadísticas | SmartFinanceIA
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- CSS -->
    <link rel="stylesheet"
          href="../../assets/css/estadisticas.css">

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

                <a href="../movimientos/agregar.php">

                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Movimiento

                </a>

                <a href="../movimientos/listar.php">

                    <i class="bi bi-clock-history"></i>
                    Movimientos

                </a>

                <a href="#" class="active">

                    <i class="bi bi-graph-up-arrow"></i>
                    Estadísticas

                </a>

            </div>

        </div>

        <a href="../../controllers/logout.php"
           class="logout-btn">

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
                    Estadísticas Financieras
                </h1>

                <p>
                    Visualiza el comportamiento de tus finanzas.
                </p>

            </div>

        </div>

        <!-- CARDS -->
        <div class="row mt-4 g-4">

            <!-- INGRESOS -->
            <div class="col-md-4">

                <div class="finance-card income-card">

                    <div>

                        <p>Ingresos</p>

                        <h2>
                            $<?php echo number_format($ingresos, 2); ?>
                        </h2>

                    </div>

                    <i class="bi bi-arrow-down-circle-fill"></i>

                </div>

            </div>

            <!-- GASTOS -->
            <div class="col-md-4">

                <div class="finance-card expense-card">

                    <div>

                        <p>Gastos</p>

                        <h2>
                            $<?php echo number_format($gastos, 2); ?>
                        </h2>

                    </div>

                    <i class="bi bi-arrow-up-circle-fill"></i>

                </div>

            </div>

            <!-- BALANCE -->
            <div class="col-md-4">

                <div class="finance-card balance-card">

                    <div>

                        <p>Balance</p>

                        <h2>
                            $<?php echo number_format($balance, 2); ?>
                        </h2>

                    </div>

                    <i class="bi bi-wallet2"></i>

                </div>

            </div>

        </div>

        <!-- GRAFICAS -->
        <div class="row mt-4 g-4">

            <!-- GRAFICA 1 -->
            <div class="col-lg-6">

                <div class="glass-card">

                    <div class="card-header-custom">

                        <h3>

                            <i class="bi bi-pie-chart-fill"></i>
                            Ingresos vs Gastos

                        </h3>

                    </div>

                    <canvas id="graficaFinanzas"></canvas>

                </div>

            </div>

            <!-- GRAFICA 2 -->
            <div class="col-lg-6">

                <div class="glass-card">

                    <div class="card-header-custom">

                        <h3>

                            <i class="bi bi-bar-chart-fill"></i>
                            Gastos por Categoría

                        </h3>

                    </div>

                    <canvas id="graficaCategorias"></canvas>

                </div>

            </div>

        </div>

    </main>

</div>

<script>

// ==========================
// GRAFICA DONUT
// ==========================
const ctx = document.getElementById('graficaFinanzas');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: ['Ingresos', 'Gastos'],

        datasets: [{

            data: [

                <?php echo $ingresos; ?>,
                <?php echo $gastos; ?>

            ],

            backgroundColor: [

                '#22c55e',
                '#ef4444'

            ],

            borderWidth: 0

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                labels: {

                    color: '#ffffff'

                }

            }

        }

    }

});


// ==========================
// GRAFICA CATEGORIAS
// ==========================
const categorias = <?php echo json_encode($categorias); ?>;

const totales = <?php echo json_encode($totales); ?>;

const ctxCategorias =
document.getElementById('graficaCategorias');

new Chart(ctxCategorias, {

    type: 'bar',

    data: {

        labels: categorias,

        datasets: [{

            label: 'Gastos',

            data: totales,

            backgroundColor: '#3b82f6',

            borderRadius: 10

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                labels: {

                    color: '#ffffff'

                }

            }

        },

        scales: {

            y: {

                ticks: {

                    color: '#ffffff'

                },

                grid: {

                    color: 'rgba(255,255,255,.08)'

                }

            },

            x: {

                ticks: {

                    color: '#ffffff'

                },

                grid: {

                    color: 'rgba(255,255,255,.05)'

                }

            }

        }

    }

});

</script>

</body>
</html>