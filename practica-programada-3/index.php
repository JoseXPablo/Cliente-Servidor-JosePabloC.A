<?php
// Arreglo donde se van a guardar las transacciones
$transacciones = array();

// Funcion para registrar una transaccion nueva
function registrarTransaccion($id, $descripcion, $monto) {
    global $transacciones;

    $transaccion = array(
        "id" => $id,
        "descripcion" => $descripcion,
        "monto" => $monto
    );

    array_push($transacciones, $transaccion);
}

// Funcion para generar el estado de cuenta
function generarEstadoDeCuenta() {
    global $transacciones;

    $montoContado = 0;
    $textoArchivo = "ESTADO DE CUENTA\n\n";

    echo "ESTADO DE CUENTA<br><br>";

    // Recorremos las transacciones para mostrarlas y sumar el total
    for ($i = 0; $i < count($transacciones); $i++) {
        $t = $transacciones[$i];

        echo "ID: " . $t["id"] . " - " . $t["descripcion"] . " - $" . $t["monto"] . "<br>";

        $textoArchivo = $textoArchivo . "ID: " . $t["id"] . " - " . $t["descripcion"] . " - $" . $t["monto"] . "\n";

        $montoContado = $montoContado + $t["monto"];
    }

    // Calculos que pide la practica
    $interes = $montoContado * 0.026;
    $montoConInteres = $montoContado + $interes;
    $cashBack = $montoContado * 0.001;
    $montoFinal = $montoConInteres - $cashBack;

    // Mostramos los totales en pantalla
    echo "<br>";
    echo "Monto de contado: $" . $montoContado . "<br>";
    echo "Monto con interes (2.6%): $" . $montoConInteres . "<br>";
    echo "Cash back (0.1%): $" . $cashBack . "<br>";
    echo "Monto final a pagar: $" . $montoFinal . "<br>";

    // Agregamos los totales al texto que se va a guardar en el archivo
    $textoArchivo = $textoArchivo . "\n";
    $textoArchivo = $textoArchivo . "Monto de contado: $" . $montoContado . "\n";
    $textoArchivo = $textoArchivo . "Monto con interes (2.6%): $" . $montoConInteres . "\n";
    $textoArchivo = $textoArchivo . "Cash back (0.1%): $" . $cashBack . "\n";
    $textoArchivo = $textoArchivo . "Monto final a pagar: $" . $montoFinal . "\n";

    // Generamos el archivo de texto
    $archivo = fopen("estado_cuenta.txt", "w") or die("No se pudo abrir el archivo!");
    fwrite($archivo, $textoArchivo);
    fclose($archivo);
}

// Registramos transacciones de ejemplo
registrarTransaccion(1, "Compra en supermercado", 45000);
registrarTransaccion(2, "Pago en restaurante", 18500);
registrarTransaccion(3, "Compra en linea", 32000);

// Generamos el estado de cuenta
generarEstadoDeCuenta();
?>
