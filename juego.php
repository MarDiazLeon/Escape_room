<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["nivel"])) { $_SESSION["nivel"] = 1; }
if (!isset($_SESSION["intentos"])) { $_SESSION["intentos"] = 0; }

$nivel = $_SESSION["nivel"];
$mensaje = "";

// Procesar la respuesta del usuario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $respuesta_usuario = trim($_POST["respuesta"]);
    $sql_validar = "SELECT * FROM pistas WHERE orden = $nivel";
    $resultado_val = $conexion->query($sql_validar);
    $pista_validar = $resultado_val->fetch_assoc();
    $_SESSION["intentos"]++;

    // Validar la respuesta del usuario
    if (strcasecmp($respuesta_usuario, $pista_validar["respuesta"]) == 0) {
        // Incrementar el nivel del usuario
        $_SESSION["nivel"]++;
        $nivel = $_SESSION["nivel"];

        // Reiniciar el contador de intentos para el nuevo nivel       
        $sql_chequeo = "SELECT * FROM pistas WHERE orden = $nivel";
        $resultado_chequeo = $conexion->query($sql_chequeo);
        
        if ($resultado_chequeo->num_rows == 0) {
            header("Location: final.php");
            exit();
        } else {
            $mensaje ="✨ " . $pista_validar["mensaje_exito"];
            header("Refresh: 5; url=juego.php");
        }
    } else {
        $_SESSION["intentos"]++; 

        $mensaje = '
        <div class="error-flotante-rpg">
            <img src="error.gif" alt="ERROR" class="gif-error-retro">
            <h2 class="texto-error-retro">❌ ERROR! SISTEMA INESTABLE!</h2>
        </div>
        ';

        header("Refresh: 3; url=juego.php");
    }
}

// Consultar la pista actual
$sql = "SELECT * FROM pistas WHERE orden = $nivel";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    header("Location: final.php");
    exit();
}
$pista = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Escape Room</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor">
        
        <img src="personaje.gif" alt="Héroe" class="personaje-dialogo">
        
        <?php if (!empty($mensaje)): ?>
            <?php echo $mensaje; ?>
        <?php endif; ?>

        <h1>⚔️ EL SERVIDOR PERDIDO 🛡️</h1>
        
        <div class="pista-box">
            <h2>👾 NIVEL <?php echo $pista['orden']; ?></h2>
            <hr style="border-color: #33ff33; margin-bottom: 15px;">
            <p>🔍 <strong>Pista encontrada:</strong></p>
            <p>💬 <?php echo $pista['pregunta']; ?></p>
        </div>

        <form method="POST" action="juego.php" onsubmit="return validarFormulario();">
            <input type="text" name="respuesta" placeholder="Escribe tu comando..." required autocomplete="off" autofocus>
            <button type="submit">⚔️ EJECUTAR COMANDO</button>
        </form>

    </div> 

    <script src="script.js"></script>
</body>
</html>