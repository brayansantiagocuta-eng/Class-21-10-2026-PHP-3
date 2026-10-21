<?php
function sumar(int $a, int $b): int {
    return $a + $b;
}
echo sumar(3, 4);

function saludarA(string $nombre = "invitado"): string {
    return "Hola, $nombre";
}
echo saludarA();
echo saludarA("Laura");
?>