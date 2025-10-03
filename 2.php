<?php
echo "<h2>2. Variáveis e Operações</h2>";

$num1 = 15;
$num2 = 3;

$soma = $num1 + $num2;
$subtracao = $num1 - $num2;
$multiplicacao = $num1 * $num2;
$divisao = $num2 != 0 ? $num1 / $num2 : "Indefinida (divisão por zero)";

echo "<div class='result'>";
echo "<h3>Operações Matemáticas</h3>";
echo "<p><strong>Números utilizados:</strong> $num1 e $num2</p>";
echo "<div class='operacoes-grid'>";
echo "<div class='operacao'><strong>Soma:</strong> $num1 + $num2 = <span class='resultado'>$soma</span></div>";
echo "<div class='operacao'><strong>Subtração:</strong> $num1 - $num2 = <span class='resultado'>$subtracao</span></div>";
echo "<div class='operacao'><strong>Multiplicação:</strong> $num1 × $num2 = <span class='resultado'>$multiplicacao</span></div>";
echo "<div class='operacao'><strong>Divisão:</strong> $num1 ÷ $num2 = <span class='resultado'>" . (is_numeric($divisao) ? number_format($divisao, 2) : $divisao) . "</span></div>";
echo "</div>";
echo "</div>";

echo "<div class='code'>";
echo "<p><strong>Código PHP utilizado:</strong></p>";
echo "<pre>
\$num1 = 15;
\$num2 = 3;

\$soma = \$num1 + \$num2;
\$subtracao = \$num1 - \$num2;
\$multiplicacao = \$num1 * \$num2;
\$divisao = \$num2 != 0 ? \$num1 / \$num2 : \"Indefinida (divisão por zero)\";
</pre>";
echo "</div>";
?>

<a href='index.php'>← Voltar</a>