<?php
// Si la sesión no está iniciada, la iniciamos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no hay usuario logueado, lo redirigimos a la página de inicio de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: ../vista/Inicio_sesion.php");
    exit();
}

// Incluimos el controlador de pedidos
require_once "../controlador/pedido_controlador.php";

// Incluimos la librería de Dompdf para generar PDFs
require_once "../vendor/autoload.php"; // o ../dompdf/autoload.inc.php

use Dompdf\Dompdf;

// Creamos una instancia del controlador de pedidos y obtenemos la lista de pedidos
$pedido_controlador = new Pedido_controlador();
$lista_pedidos = $pedido_controlador->listar_pedidos();

// Construimos el contenido HTML que irá al PDF
$html = '
<h1 style="text-align:center;">Lista de Pedidos</h1>
<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>Código</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Cliente</th>
            <th>Documento</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
        </tr>
    </thead>
    <tbody>';

// Recorremos cada pedido y lo agregamos al HTML
foreach ($lista_pedidos as $p) {
    $html .= '
        <tr>
            <td>'.$p['codigo'].'</td>
            <td>'.$p['fecha'].'</td>
            <td>'.$p['estado'].'</td>
            <td>'.$p['nombres'].'</td>
            <td>'.$p['documento'].'</td>
            <td>'.$p['Correo'].'</td>
            <td>'.$p['telefono'].'</td>
            <td>'.$p['direccion'].'</td>
        </tr>';
}

$html .= '
    </tbody>
</table>
';

// ==========================
// GENERAR EL PDF
// ==========================
$dompdf = new Dompdf();           // Creamos la instancia de Dompdf
$dompdf->loadHtml($html);         // Cargamos el HTML
$dompdf->setPaper('A4', 'landscape'); // Configuramos papel horizontal
$dompdf->render();                // Renderizamos el PDF
$dompdf->stream("lista_pedidos.pdf", ["Attachment" => true]); // Lo descargamos
?>
