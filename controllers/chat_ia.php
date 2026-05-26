<?php

session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['usuario_id'])){

    echo json_encode([
        "respuesta" => "Debes iniciar sesión"
    ]);

    exit;
}

$pregunta = $_POST['pregunta'];


// PROMPT
$prompt = "
Eres un asesor financiero inteligente.

Responde de forma clara,
corta y amigable.

Pregunta del usuario:
$pregunta
";


// DATOS OLLAMA
$data = [

    "model" => "llama3.2",

    "prompt" => $prompt,

    "stream" => false

];


// CURL
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,
"http://localhost:11434/api/generate");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS,
json_encode($data));

curl_setopt($ch, CURLOPT_HTTPHEADER, [

    "Content-Type: application/json"

]);

$response = curl_exec($ch);


// ERROR
if(curl_errno($ch)){

    echo json_encode([

        "respuesta" =>
        "Error al conectar con Ollama"

    ]);

    exit;
}

curl_close($ch);


// DECODIFICAR
$resultado = json_decode($response, true);


// RESPUESTA
if(isset($resultado['response'])){

    echo json_encode([

        "respuesta" =>
        nl2br($resultado['response'])

    ]);

}else{

    echo json_encode([

        "respuesta" =>
        "No se pudo generar respuesta"

    ]);

}