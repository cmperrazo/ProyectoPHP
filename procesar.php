<?php
//1. Sintaxis y Semantica, activamos el modo estricto de la version de PHP 8.x
declare(strict_types=1);
//Verificamos los datos que llegan desde el formulario a traves del metoto post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //2. Recepcion y conversión de los tipos de datos
    //?? Por si el dato no existe
    $componenteRecibido = $_POST['componente'] ?? '';
    //Convertimos el string en un número entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //radio button
    $porcentajeDescuento = (int) ($_POST['descuento'] ?? 0);
    //Estructuras de control
    //Usamos una función llamada match (PHP 8.X) que es equivalente a un switch
    $precioUnitario = match ($componenteRecibido) {
        'procesador' => 350.50,
        'ram' => 85.00,
        'almacenamiento' => 160.75,
        'grafica' => 420.00,
        'monitor' => 199.99,
        'perifericos' => 45.50,
        'fuente' => 95.00,
        default => 0.00,
    };
    //Calculo Matemático con operador y expresiones
    $subtotal = $precioUnitario * $cantidad;
    $descuento = 0.0;
    //if para la logica del negocio
    if ($porcentajeDescuento > 0) {
        $descuento = $subtotal * ($porcentajeDescuento / 100);
    }
    //Expresion final
    $totalPagar = $subtotal - $descuento;
    //Imprimir la salidad de datos utilizando html con php
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>";
    echo "<title>Resultado de Cotización</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='bg-light'><div class='container mt-5'>";

    echo "<div class='alert alert-success shadow'>";
    echo "<h2 class='alert-heading'>Resumen de Pedido</h2>";
    echo "<hr>";

    echo "<p><strong>Componente:</strong> " . htmlspecialchars($componenteRecibido) . "</p>";
    echo "<p><strong>Cantidad:</strong> " . $cantidad . " unidades</p>";
    echo "<p><strong>Precio Unitario:</strong> $" . number_format($precioUnitario, 2) . "</p>";
    echo "<p><strong>Subtotal:</strong> $" . number_format($subtotal, 2) . "</p>";
    if ($porcentajeDescuento > 0) {
        echo "<p class='text-danger'><strong>Descuento Aplicado del (" . $porcentajeDescuento . "%):</strong> -$" . number_format($descuento, 2) . "</p>";
    }
    echo "<h3><strong>Total a Pagar:</strong> $" . number_format($totalPagar, 2) . "</h3>";
    echo "<a href='index.html' class='btn btn-outline-success mt-3'>Realizar otra Cotización</a>";
} else {
    header("Location: index.html");
    exit;
}


?>