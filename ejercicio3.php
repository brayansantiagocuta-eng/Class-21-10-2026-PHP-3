<?php
function verificarNumero(int $numero): void {
    if ($numero % 2 == 0) {
        echo "El número $numero es par.\n";
    } else {
        echo "El número $numero es impar.\n";
    }
}

verificarNumero(34);
verificarNumero(27);
verificarNumero(5);
verificarNumero(1);
verificarNumero(0);
?>