<!Doctype   html>

<html lang="pt-br">    

<head>

    <meta charset="utf-8">

    <title>Meu primeiro site</title>
</head>
<body>
     
    <?php
    $nome = "João \n"; 

     echo  "<h1> Olá, $nome! Seja bem-vindo!<br></h1>" ;

     echo "<p>Este é o meu primeiro site.</p>";
    


    $numero1 = 10;
    $numero2 = 4;

    $resultado = $numero1 - $numero2;

    echo "10 - 4 = $resultado<br> <br> ";

    
    $numero1 = 7;
    $numero2 = 5;

    $resultado = $numero1 * $numero2;

    echo "7 x 5 = $resultado<br> <br>";


    $idade = 25;
    $cidade = "São Paulo";

    echo "Tenho $idade anos e moro em $cidade.<br> <br>";


   
    $numero = 12;

    $dobro = $numero * 2;

    echo "12 x 2 = $dobro <br><br>";
?>

    
</body>

<html>