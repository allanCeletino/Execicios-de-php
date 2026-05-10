    <!DOCTYPE html>
<html lang="en">

    <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="styles.css">
      <title>Execiciso 2</title>

    </head>
    <body>
        <div class="caixa">
            <h1>bem vido a sistem do banco inter</h1>
            <h4>aknakovanovnonanvlannavnlac<br>lamcamclavsdvdwvbvmamcamcamcm<br>ubdvobovbjbvijbshivbidbibi</h4>
        </div>

        <div>
            <form method="POST">
            <input type="text" name="nome" placeholder="fala o seu nome">
            <br>
            <input type="number" name="idade" placeholder="fala sua idade">
            <br>
            <button type="submit"> Enviar</button>
        </form>
        </div>    
        <div class="resultado">
            <form method="POST">
                <?php
                if($_SERVER["REQUEST_METHOD"] == "POST"){

                $nome = $_POST["nome"];
                $idade = $_POST["idade"];

                echo"seu nome e $nome e sua idade e $idade";
                }


                 ?>
            </form>
        </div>





    
    </body>
</html>