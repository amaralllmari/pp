<?php
echo "<h2>7. Notas do Aluno</h2>";

if ($_POST) {
    $nota1 = isset($_POST['nota1']) ? floatval($_POST['nota1']) : 0;
    $nota2 = isset($_POST['nota2']) ? floatval($_POST['nota2']) : 0;
    $media = ($nota1 + $nota2) / 2;
    
    if ($nota1 < 0 || $nota1 > 10 || $nota2 < 0 || $nota2 > 10) {
        echo "<div class='error'>As notas devem estar entre 0 e 10.</div>";
    } else {
        echo "<div class='result'>";
        echo "<p><strong>Nota 1:</strong> " . number_format($nota1, 1) . "</p>";
        echo "<p><strong>Nota 2:</strong> " . number_format($nota2, 1) . "</p>";
        echo "<p><strong>Média:</strong> " . number_format($media, 1) . "</p>";
        
        if ($media >= 7) {
            echo "<p class='situacao aprovado'>Situação: APROVADO</p>";
        } elseif ($media >= 5) {
            echo "<p class='situacao recuperacao'>Situação: RECUPERAÇÃO</p>";
        } else {
            echo "<p class='situacao reprovado'>Situação: REPROVADO</p>";
        }
        echo "</div>";
    }
}
?>

<form method="POST" class="notas-form">
    <div class="form-group">
        <input type="number" step="0.1" name="nota1" placeholder="Nota 1 (0-10)" min="0" max="10" 
               value="<?php echo isset($_POST['nota1']) ? htmlspecialchars($_POST['nota1']) : ''; ?>" required>
    </div>
    
    <div class="form-group">
        <input type="number" step="0.1" name="nota2" placeholder="Nota 2 (0-10)" min="0" max="10" 
               value="<?php echo isset($_POST['nota2']) ? htmlspecialchars($_POST['nota2']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Calcular Média</button>
</form>

<a href='index.php'>← Voltar</a>