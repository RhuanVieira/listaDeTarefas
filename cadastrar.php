<?php



$sql = "SELECT * FROM alunos";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de login | CRUD</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container">
        <h1>CRUD CADASTRO</h1>

        <form action="criar.php" method="post">
            <label for="">Rm/email educacional</label>
        <input type="text" name="rm" placeholder="Ex: 8499" required>

         <label for="">senha</label>
        <input type="password" name="senha" placeholder="Digite sua senha" required>

        <button type="submit">Enviar</button>
        </form>
        
    </div>
    
</body>
</html>