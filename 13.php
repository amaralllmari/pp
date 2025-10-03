<?php
echo "<h2>13. Contador de Vogais</h2>";

function contarVogais($palavra) {
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    $contador = 0;
    
    foreach (str_split(strtolower($palavra)) as $letra) {
        if (in_array($letra, $vogais)) {
            $contador++;
        }
    }
    
    return $contador;
}

if ($_POST) {
    $palavra = isset($_POST['palavra']) ? trim($_POST['palavra']) : '';
    
    if (!empty($palavra)) {
        $quantidade = contarVogais($palavra);
        
        echo "<div class='result'>";
        echo "<p>Palavra: <strong>" . htmlspecialchars($palavra) . "</strong></p>";
        echo "<p>Quantidade de vogais: <strong>$quantidade</strong></p>";
        echo "</div>";
    } else {
        echo "<div class='error'>Por favor, digite uma palavra.</div>";
    }
}
?>

<form method="POST" class="contador-form">
    <div class="form-group">
        <input type="text" name="palavra" placeholder="Digite uma palavra" 
               value="<?php echo isset($_POST['palavra']) ? htmlspecialchars($_POST['palavra']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Contar Vogais</button>
</form>

<a href='index.php'>← Voltar</a>