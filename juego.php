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
// Configuración dinámica para los 4 niveles del Escape Room
if ($nivel == 1) {
    $imagen_fondo = "escenario1.jpg"; 
    $top_objeto = "45%";  
    $left_objeto = "60%"; 
    $ancho_objeto = "60px";
    $alto_objeto = "60px";
} 
else if ($nivel == 2) {
    $imagen_fondo = "escenario2.jpg";
    $top_objeto = "35%";  
    $left_objeto = "40%"; 
    $ancho_objeto = "65px";
    $alto_objeto = "65px";
} 
else if ($nivel == 3) {
    $imagen_fondo = "escenario3.jpg"; 
    $top_objeto = "50%";  
    $left_objeto = "70%"; 
    $ancho_objeto = "55px";
    $alto_objeto = "55px";
} 
else if ($nivel == 4) {
    $imagen_fondo = "escenario4.jpg"; 
    $top_objeto = "25%";  
    $left_objeto = "30%"; 
    $ancho_objeto = "70px";
    $alto_objeto = "70px";
} 
else {
    // Caso de respaldo por si acaso
    $imagen_fondo = "escenario1.jpg";
    $top_objeto = "50%";
    $left_objeto = "50%";
    $ancho_objeto = "50px";
    $alto_objeto = "50px";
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
    <title>Escape Room - El Servidor Perdido</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor">
        
        <img src="personaje.gif" alt="Héroe" class="personaje-dialogo">
        
        <?php if (!empty($mensaje)): ?>
            <?php echo $mensaje; ?>
        <?php endif; ?>

        <h1>⚔️ EL SERVIDOR PERDIDO 🛡️</h1>

        <div class="escenario-investigacion" style="background-image: url('<?php echo $imagen_fondo; ?>');">
            <div class="objeto-oculto" onclick="revelarPista()" style="
                top: <?php echo $top_objeto; ?>; 
                left: <?php echo $left_objeto; ?>; 
                width: <?php echo $ancho_objeto; ?>; 
                height: <?php echo $alto_objeto; ?>;">
            </div>
        </div>
        
        <div class="pista-box">
            <h2>👾 NIVEL <?php echo $pista['orden']; ?></h2>
            <hr style="border-color: #33ff33; margin-bottom: 10px;">
            <p id="instruccion-analisis" style="text-align: center; color: #ffcc00; font-weight: bold;">
                ⚠️ USA EL CURSOR SOBRE LA IMAGEN PARA INVESTIGAR EL ENTORNO...
            </p>
            <div id="contenido-pista" style="display: none;">
            <p>🔍 <strong>Pista encontrada:</strong></p>
            <p>💬 <?php echo $pista['pregunta']; ?></p>
        </div>
        </div>

        <form method="POST" action="juego.php" onsubmit="return validarFormulario();">
            <input type="text" name="respuesta" placeholder="Escribe tu comando..." required autocomplete="off" autofocus>
            <button type="submit">⚔️ EJECUTAR COMANDO</button>
        </form>

    </div> 

    <script>
        function revelarPista() {
            document.getElementById('instruccion-analisis').style.display = 'none';
            document.getElementById('contenido-pista').style.display = 'block';
            document.querySelector('.pista-box').style.borderColor = '#ffcc00';
        }
    </script>
</body>
</html>