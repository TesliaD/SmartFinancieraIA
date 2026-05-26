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

$ingresos = $fila_ingresos['total'];


// ==========================
// GASTOS
// ==========================
$sql_gastos = "SELECT SUM(monto) AS total
FROM movimientos
WHERE usuario_id='$usuario_id'
AND tipo='gasto'";

$resultado_gastos = mysqli_query($conn, $sql_gastos);

$fila_gastos = mysqli_fetch_assoc($resultado_gastos);

$gastos = $fila_gastos['total'];


// ==========================
// EVITAR NULL
// ==========================
$ingresos = $ingresos ?: 0;
$gastos = $gastos ?: 0;


// ==========================
// BALANCE
// ==========================
$balance = $ingresos - $gastos;

// ==========================
// IA OLLAMA
// ==========================
include("../../controllers/ia_financiera.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | SmartFinanceIA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/dashboard.css">

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div>

            <h2 class="logo">

                <i class="bi bi-bar-chart-line-fill"></i>
                SmartFinanceIA

            </h2>

            <div class="menu mt-5">

                <a href="#" class="active">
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

                <a href="../movimientos/estadisticas.php">
                    <i class="bi bi-graph-up-arrow"></i>
                    Estadísticas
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
                    Bienvenido,
                    <?php echo $_SESSION['nombre']; ?>
                </h1>

                <p>
                    Aquí tienes el resumen de tus finanzas.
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

        <!-- IA -->
        <div class="glass-card mt-4">

            <div class="d-flex align-items-center mb-3">

                <div class="ai-icon">

                    <i class="bi bi-cpu-fill"></i>

                </div>

                <div>

                    <h3 class="mb-0">
                        SmartFinance AI
                    </h3>

                    <small>
                        Recomendaciones inteligentes
                    </small>

                </div>

            </div>

            <div class="ai-response">

                <?php echo $ia; ?>

            </div>

        </div>

        <hr class="my-4">

            <h4 class="mb-3">

                <i class="bi bi-chat-dots-fill"></i>
                Pregúntale a la IA

            </h4>

            <form id="formIA">

                <div class="row g-3">

                    <div class="col-md-10">

                        <input type="text"
                            id="preguntaIA"
                            class="form-control ai-input"
                            placeholder="Ejemplo: ¿Cómo puedo ahorrar dinero?"
                            required>

                    </div>

                        <div class="col-md-3 col-lg-2">

                            <button type="submit"
                                    class="btn-ai">

                                <i class="bi bi-send-fill"></i>

                                <span>
                                    Preguntar
                                </span>

                            </button>

                        </div>

                </div>

            </form>

            <!-- RESPUESTA -->
            <div class="ai-chat-response mt-4"
                id="respuestaIA">

                Esperando pregunta...

            </div>


    </main>

</div>
    <script>

    const formIA =
    document.getElementById('formIA');

    formIA.addEventListener('submit', async(e)=>{

        e.preventDefault();

        const pregunta =
        document.getElementById('preguntaIA').value;

        const respuestaDiv =
        document.getElementById('respuestaIA');

        respuestaDiv.innerHTML =
        "Pensando...";

        // FORM DATA
        const formData = new FormData();

        formData.append('pregunta', pregunta);

        // FETCH
        const response = await fetch(

            '../../controllers/chat_ia.php',

            {

                method:'POST',

                body:formData

            }

        );

        const data = await response.json();

        respuestaDiv.innerHTML =
        data.respuesta;

    });

    </script>
</body>
</html>