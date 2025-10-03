<?php
echo "<h2>4. Conversão de Tipos</h2>";

if ($_POST) {
    $decimal = isset($_POST['decimal']) ? floatval($_POST['decimal']) : 0;
    
    if ($decimal == 0 && $_POST['decimal'] !== '0' && $_POST['decimal'] !== '0.00') {
        echo "<div class='error'>Por favor, digite um número decimal válido.</div>";
    } else {
        $arredondado_cima = ceil($decimal);
        $arredondado_baixo = floor($decimal);
        $convertido_inteiro = intval($decimal);
        
        echo "<div class='result'>";
        echo "<h3>Resultados da Conversão:</h3>";
        echo "<p><strong>Número original:</strong> " . number_format($decimal, 2, ',', '.') . "</p>";
        echo "<p><strong>Arredondado para cima (ceil):</strong> $arredondado_cima</p>";
        echo "<p><strong>Arredondado para baixo (floor):</strong> $arredondado_baixo</p>";
        echo "<p><strong>Convertido para inteiro (intval):</strong> $convertido_inteiro</p>";
        echo "</div>";
    }
}
?>

<form method="POST" class="conversao-form">
    <div class="form-group">
        <input type="number" step="0.01" name="decimal" placeholder="Digite um número decimal" 
               value="<?php echo isset($_POST['decimal']) ? htmlspecialchars($_POST['decimal']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Converter Número</button>
</form>

<a href='index.php'>← Voltar</a>