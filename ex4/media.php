<?php 

$nome = $_POST['nome'];
$nota1 = $_POST['nota1'];
$nota2 = $_POST['nota2'];
$nota3 = $_POST['nota3'];

$media = (($_POST['nota1']+$_POST['nota2']+$_POST['nota3']) / 3);
echo" o aluno " .$_POST['nome']. "e sau nota final ".$media;



?>