<?php
session_start();


$_SESSION["nivel"] = 1;  
$_SESSION["intentos"] = 0; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Servidor Perdido - Inicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        
        <div class="glitch-wrapper">
            <h1 class="glitch" data-text="EL SERVIDOR PERDIDO"> ⚔️EL SERVIDOR PERDIDO 🛡️</h1>
        </div>

             <p> 📜 [BITÁCORA]: 2035. Un antiguo servidor de respaldo ha sido encontrado en una sala abandonada del datacenter.</p>
             <p>Para recuperar los archivos, deberás superar una serie de pistas digitales.</p>

             <div class="acciones">
            <a href="juego.php" class="boton"> 🎮 CONECTAR A LA CORRIENTE</a>
        </div>
    </div>
</body>
</html>