<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercícios PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Exercícios de PHP</h1>
        <div class="menu">
            <?php
            $exercicios = [
                1 => "Olá Mundo",
                2 => "Variáveis e Operações", 
                3 => "Concatenação de Strings",
                4 => "Conversão de Tipos",
                5 => "Número Par ou Ímpar",
                6 => "Maioridade",
                7 => "Notas do Aluno", 
                8 => "Contagem de 1 a 10",
                9 => "Tabuada",
                10 => "Somatório",
                11 => "Lista de Frutas",
                12 => "Maior Número",
                13 => "Contador de Vogais",
                14 => "Cadastro Simples",
                15 => "Calculadora Simples"
            ];
            
            foreach($num as $num => $titulo) {
                echo "<a href='$num.php'>$num. $titulo</a>";
            }
            ?>
        </div>
    </div>
</body>
</html>