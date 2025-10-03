<?php
echo "<h2>5. Número Par ou Ímpar</h2>";

if ($_POST) {
    $numero = isset($_POST['numero']) ? intval($_POST['numero']) : 0;
    
    if ($numero == 0 && $_POST['numero'] !== '0') {
        echo "<div class='error'>Por favor, digite um número válido.</div>";
    } else {
        echo "<div class='result'>";
        if ($numero % 2 == 0) {
            echo "<p class='situacao par'>O número <strong>$numero</strong> é <strong>PAR</strong></p>";
        } else {
            echo "<p class='situacao impar'>O número <strong>$numero</strong> é <strong>ÍMPAR</strong></p>";
        }
        echo "</div>";
    }
}
?>

<form method="POST" class="par-impar-form">
    <div class="form-group">
        <input type="number" name="numero" placeholder="Digite um número inteiro" 
               value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Verificar Par/Ímpar</button>
</form>

<a href='index.php'>← Voltar</a>