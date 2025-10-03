<?php
echo "<h2>9. Tabuada</h2>";

if ($_POST) {
    $numero = isset($_POST['numero']) ? intval($_POST['numero']) : 0;
    
    if ($numero != 0) {
        echo "<h3>Tabuada do $numero</h3>";
        echo "<div class='tabuada-container'>";
        
        for ($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            echo "<div class='tabuada-item'>";
            echo "$numero × $i = <strong>$resultado</strong>";
            echo "</div>";
        }
        
        echo "</div>";
    } else {
        echo "<div class='error'>Por favor, digite um número válido.</div>";
    }
}
?>

<form method="POST" class="tabuada-form">
    <div class="form-group">
        <input type="number" name="numero" placeholder="Digite um número" 
               value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Gerar Tabuada</button>
</form>

<a href='index.php'>← Voltar</a>