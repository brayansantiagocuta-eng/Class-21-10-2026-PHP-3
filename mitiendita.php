<?php
function calcularIVA(float $precio, float $tasa = 0.19): float {
    return round($precio * (1 + $tasa), 2);
}

function formatearPrecio(float $valor): string {
    return '$' . number_format($valor, 0, ',', '.');
}

function saludar(string $nombre = "invitado"): string {
    return "Hola, $nombre";
}

function aplicarDescuento(float $precio, float $porcentaje = 0): float {
    return $precio - ($precio * $porcentaje / 100);
}

function totalCarrito(float ...$precios): float {
    return array_sum($precios);
}

function descontarStock(int &$stock, int $cantidad): void {
    $stock -= $cantidad;
}


$nombre = "Angilu";
$productos = [
    ["nombre" => "Cuaderno", "precio" => 15000, "iva" => 0.19, "descuento" => 0, "cantidad" => 3, "stock" => 10],
    ["nombre" => "Lapicero", "precio" => 5000, "iva" => 0.19, "descuento" => 0, "cantidad" => 2, "stock" => 12],
    ["nombre" => "Mochila", "precio" => 80000, "iva" => 0.19, "descuento" => 10, "cantidad" => 1, "stock" => 5],
    ["nombre" => "Borrador", "precio" => 3000, "iva" => 0.05, "descuento" => 0, "cantidad" => 2, "stock" => 8],
    ["nombre" => "Regla", "precio" => 7000, "iva" => 0.19, "descuento" => 0, "cantidad" => 1, "stock" => 6],
];

echo '<p style="font-size: 24px; color: #efbf04;">' . htmlspecialchars(saludar($nombre), ENT_QUOTES, 'UTF-8') . ' 🌚</p>';

$totalesCarrito = [];
foreach ($productos as &$producto) {
    $precioConDescuento = aplicarDescuento($producto["precio"], $producto["descuento"]);
    $precioFinal = calcularIVA($precioConDescuento, $producto["iva"]);
    $totalesCarrito[] = $precioFinal * $producto["cantidad"];
    descontarStock($producto["stock"], $producto["cantidad"]);

    echo '<p style="font-size: 18px; color: #333;">'
        . htmlspecialchars($producto["nombre"], ENT_QUOTES, 'UTF-8')
        . ' — ' . $producto["cantidad"] . ' unidad(es), precio con IVA: '
        . formatearPrecio($precioFinal)
        . ($producto["descuento"] > 0 ? ' (descuento del ' . $producto["descuento"] . '%)' : '')
        . ' — Stock restante: ' . $producto["stock"]
        . '</p>';
}
unset($producto);

echo '<p style="font-size: 20px; color: #5145a5;">Total del carrito: ' . formatearPrecio(totalCarrito(...$totalesCarrito)) . '</p>';
?>