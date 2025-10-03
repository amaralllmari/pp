<?php
echo "<h2>11. Lista de Frutas</h2>";

$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Morango"];

echo "<h3>Lista de Frutas:</h3>";
echo "<ul>";

foreach ($frutas as $fruta) {
    echo "<li>" . htmlspecialchars($fruta) . "</li>";
}

echo "</ul>";

echo "<div class='code'>";
echo "<p><strong>Array utilizado:</strong></p>";
echo "<pre>" . htmlspecialchars('$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Morango"];') . "</pre>";
echo "</div>";
?>

<a href='index.php'>← Voltar</a>