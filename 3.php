<?php
echo "<h2>3. Concatenação de Strings</h2>";

if ($_POST) {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $sobrenome = isset($_POST['sobrenome']) ? trim($_POST['sobrenome']) : '';
    
    if (empty($nome) || empty($sobrenome)) {
        echo "<div class='error'>Por favor, preencha ambos os campos: nome e sobrenome.</div>";
    } else {
        $nome_completo = $nome . ' ' . $sobrenome;
        
        echo "<div class='result'>";
        echo "<p>Olá, <strong>" . htmlspecialchars($nome_completo) . "</strong>, seja bem-vindo(a)!</p>";
        echo "<div class='code'>";
        echo "<p><strong>Concatenação realizada:</strong></p>";
        echo "<pre>\$nome_completo = \$nome . ' ' . \$sobrenome;</pre>";
        echo "</div>";
        echo "</div>";
    }
}
?>

<form method="POST" class="concatenacao-form">
    <div class="form-group">
        <input type="text" name="nome" placeholder="Digite seu nome" 
               value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>" required>
    </div>
    
    <div class="form-group">
        <input type="text" name="sobrenome" placeholder="Digite seu sobrenome" 
               value="<?php echo isset($_POST['sobrenome']) ? htmlspecialchars($_POST['sobrenome']) : ''; ?>" required>
    </div>
    
    <button type="submit" class="btn">Gerar Saudação</button>
</form>

<a href='index.php'>← Voltar</a>