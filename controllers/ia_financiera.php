<?php

// ==========================
// PROMPT IA
// ==========================
$prompt = "
Analiza estas finanzas personales.

Ingresos: $ingresos
Gastos: $gastos
Balance: $balance

Da recomendaciones:
- claras
- modernas
- amigables
- útiles
- cortas

Máximo 5 recomendaciones.
";


// DATOS
$data = [

    "model" => "llama3.2",

    "prompt" => $prompt,

    "stream" => false

];


// CURL
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "http://localhost:11434/api/generate");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

curl_setopt($ch, CURLOPT_HTTPHEADER, [

    "Content-Type: application/json"

]);


// RESPUESTA
$response = curl_exec($ch);


// ERROR
if(curl_errno($ch)){

    $ia = "
    <div class='alert alert-danger'>
        Error al conectar con Ollama:
        " . curl_error($ch) . "
    </div>
    ";

}else{

    $resultadoIA = json_decode($response, true);

    if(isset($resultadoIA['response'])){

        $ia = nl2br($resultadoIA['response']);

    }else{

        $ia = "
        <div class='alert alert-warning'>
            No se pudo obtener respuesta de la IA.
        </div>
        ";

    }

}

curl_close($ch);

?>