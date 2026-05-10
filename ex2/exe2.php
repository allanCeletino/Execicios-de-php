<?php
$nome = $_POST["nome"];
$idade = $_POST["idade"];
$profiso = $_POST["profiso"];
$salario = $_POST["salario"];

echo"seu nome: ".$nome. "<br>"."e sua idade: ".$idade ."<br>"." e sua profisso: ". $profiso ."<br>". "com um salario: ". $salario;
echo"<br><hr><br>";
if($salario>2000){
    echo"salario".$salario;
} else{
    echo"nao tem salarioi";
}

?>