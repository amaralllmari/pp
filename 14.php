<?php
echo "<h2>14. Cadastro Simples</h2>";

if ($_POST) {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $idade = isset($_POST['idade']) ? trim($_POST['idade']) : '';
    
    $erros = [];
    
    if (empty($nome)) $erros[] = "Nome é obrigatório";
    if (empty($email)) $erros[] = "E-mail é obrigatório";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "E-mail inválido";
    if (empty($idade)) $erros[] = "Idade é obrigatória";
    elseif ($idade < 0) $erros[] = "Idade não pode ser negativa";
    
    if (empty($erros)) {
        echo "<h3>Dados Cadastrados:</h3>";
        echo "<table>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        echo "<tr><td>Nome</td><td>" . htmlspecialchars($nome) . "</td></tr>";
        echo "<tr><td>E-mail</td><td>" . htmlspecialchars($email) . "</td></tr>";
        echo "<tr><td>Idade</td><td>" . htmlspecialchars($idade) . " anos</td></tr>";
        echo "</table>";
    } else {
        echo "<div class='error'><strong>Erros:</strong><ul>";
        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }
}
?>

<form method="POST" class="cadastro-form">
    <div class="form-group">
        <input type="text" name="nome" placeholder="Nome completo" 
               value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <input type="email" name="email" placeholder="E-mail" 
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <input type="number" name="idade" placeholder="Idade" min="0" 
               value="<?php echo isset($_POST['idade']) ? htmlspecialchars($_POST['idade']) : ''; ?>">
    </div>
    
    <button type="submit" class="btn">Cadastrar</button>
</form>

<a href='index.php'>← Voltar</a>