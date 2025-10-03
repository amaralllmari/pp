<?php
echo "<h2>15. Calculadora Simples</h2>";

if ($_POST) {
    $num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
    $num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
    $operacao = $_POST['operacao'] ?? 'soma';
    $resultado = 0;
    $simbolo = "+";
    
    switch ($operacao) {
        case 'soma':
            $resultado = $num1 + $num2;
            $simbolo = "+";
            break;
        case 'subtracao':
            $resultado = $num1 - $num2;
            $simbolo = "-";
            break;
        case 'multiplicacao':
            $resultado = $num1 * $num2;
            $simbolo = "×";
            break;
        case 'divisao':
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
                $simbolo = "÷";
            } else {
                $resultado = "Erro: Divisão por zero!";
                $simbolo = "÷";
            }
            break;
        default:
            $resultado = "Operação inválida";
            $simbolo = "?";
    }
    
    echo "<div class='result'>";
    echo "<p><strong>Resultado:</strong> $num1 $simbolo $num2 = $resultado</p>";
    echo "</div>";
}
?>

<form method="POST" class="calculadora-form">
    <div class="form-group">
        <input type="number" step="any" name="num1" placeholder="Primeiro número" required 
               value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <select name="operacao" required>
            <option value="soma" <?php echo (isset($_POST['operacao']) && $_POST['operacao'] == 'soma') ? 'selected' : ''; ?>>Soma (+)</option>
            <option value="subtracao" <?php echo (isset($_POST['operacao']) && $_POST['operacao'] == 'subtracao') ? 'selected' : ''; ?>>Subtração (-)</option>
            <option value="multiplicacao" <?php echo (isset($_POST['operacao']) && $_POST['operacao'] == 'multiplicacao') ? 'selected' : ''; ?>>Multiplicação (×)</option>
            <option value="divisao" <?php echo (isset($_POST['operacao']) && $_POST['operacao'] == 'divisao') ? 'selected' : ''; ?>>Divisão (÷)</option>
        </select>
    </div>
    
    <div class="form-group">
        <input type="number" step="any" name="num2" placeholder="Segundo número" required 
               value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; ?>">
    </div>
    
    <button type="submit" class="btn">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>