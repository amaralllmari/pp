<?php
echo "<h2>8. Contagem de 1 a 10</h2>";

echo "<div class='contagem-container'>";
echo "<h3>Números de 1 a 10:</h3>";

for ($i = 1; $i <= 10; $i++) {
    echo "<span class='numero'>$i</span>";
    if ($i < 10) echo "<span class='seta'> → </span>";
}

echo "</div>";

echo "<div class='code'>";
echo "<p><strong>Código utilizado:</strong></p>";
echo "<pre>for (\$i = 1; \$i <= 10; \$i++) {
    echo \"\$i \";
    if (\$i < 10) echo \"→ \";
}</pre>";
echo "</div>";
?>

<a href='index.php'>← Voltar</a>