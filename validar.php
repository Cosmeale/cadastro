<!-- //http://localhost/aula8/index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Document</title>
</head>
<body>
    <header>
    <h1>
        desenvolvimento web
    </h1>
    <h3>
        programação php banco de dados
    </h3>
    </header><br><br>

    <?php

    require_once 'conexao.php';

    $usuario=$_POST['usuario'];
    $email=$_POST['email'];
    $senha=$_POST['senha'];

    $bancoDados=new db();
    $link=$bancoDados->conectar();

    $sql="insert into usuarios(usuario, email, senha) values ('$usuario', '$email', '$senha')";
    mysqli_query($link, $sql);

    ?>
    <br><br>
    <section>
    <h2>Dados cadastrados com sucesso!</h2>
    

    <a href="index.php">Voltar</a>
    </section>

  
</body>
</html>