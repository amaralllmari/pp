<?php
echo "<h2>6. Maioridade</h2>";

if ($_POST) {
    $idade = isset($_POST['idade']) ? intval($_POST['idade']) : 0;
    
    if ($idade < 0 || $idade > 150) {
        echo "<div class='error'>Por favor, digite uma idade válida (entre 0 e 150 anos).</div>";
    } else {
        echo "<div class='result'>";
        if ($idade >= 18) {
            echo "<p class='situacao maior'>Com <strong>$idade anos</strong> você é <strong>MAIOR</strong> de idade</p>";
        } else {
            echo "<p class='situacao menor'>Com <strong>$idade anos</strong> você é <strong>MENOR</strong> de idade</p>";
        }
        echo "</div>";
    }
}
?>

<form method="POST" class="idade-form">
    <div class="form-group">
        <input type="number" name="idade" placeholder="Digite sua idade" min="0" max="150" 
               value="<?php echo isset($_POST['idade']) ? htmlspecialchars($_POST['idade']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Verificar Maioridade</button>
</form>

<a href='index.php'>← Voltar</a>