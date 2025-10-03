<?php
echo "<h2>12. Maior Número</h2>";

function encontrarMaior($numeros) {
    if (empty($numeros)) {
        return "Array vazio";
    }
    return max($numeros);
}

$array = [23, 45, 12, 67, 34, 89, 5];
$maior = encontrarMaior($array);

echo "<div class='result'>";
echo "<p>Array: [" . implode(", ", $array) . "]</p>";
echo "<p>Maior número: <strong>$maior</strong></p>";
echo "</div>";

echo "<h3>Outros exemplos:</h3>";

$array2 = [10, 20, 30, 40, 50];
$array3 = [-5, -2, -10, -1];
$array4 = [100];

echo "<div class='code'>";
echo "<p>Array [10, 20, 30, 40, 50]: Maior = " . encontrarMaior($array2) . "</p>";
echo "<p>Array [-5, -2, -10, -1]: Maior = " . encontrarMaior($array3) . "</p>";
echo "<p>Array [100]: Maior = " . encontrarMaior($array4) . "</p>";
echo "</div>";
?>

<a href='index.php'>← Voltar</a>