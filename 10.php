<?php
echo "<h2>10. Somatório</h2>";

if ($_POST) {
    $n = isset($_POST['numero']) ? intval($_POST['numero']) : 0;
    
    if ($n > 0) {
        $soma = 0;
        
        for ($i = 1; $i <= $n; $i++) {
            $soma += $i;
        }
        
        echo "<div class='result'>";
        echo "<p>Somatório de 1 até $n = <strong>$soma</strong></p>";
        
        $formula = $n * ($n + 1) / 2;
        echo "<p><small>Fórmula matemática: $n × ($n + 1) ÷ 2 = $formula</small></p>";
        echo "</div>";
    } else {
        echo "<div class='error'>Por favor, digite um número maior que zero.</div>";
    }
}
?>

<form method="POST" class="soma-form">
    <div class="form-group">
        <input type="number" name="numero" placeholder="Digite um número N" min="1" 
               value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Calcular Somatório</button>
</form>

<a href='index.php'>← Voltar</a>