<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<title>Mensagem</title>
</head>
<body>
<div class="w3-container w3-teal">
<h1>
<?php
echo "".$_POST['txtNome']." ! <br>";
echo "Valor total da Compra: R$ ".$_POST['txtValorTotal']."<br>";

$txtValorTotal = $_POST['txtValorTotal'];

if($_POST['cmbRegiao'] == "Sudeste")
{
    echo "Neste mês estamos com frete grátis para o SUDESTE";
}
elseif($_POST['cmbRegiao'] == "Centro-Oeste" || $_POST['cmbRegiao'] == "Nordeste")
{
    $txtValorTotal -= $txtValorTotal * 0.25;

    echo "O valor ficou: " . $txtValorTotal;
}
elseif($_POST['cmbRegiao'] == "Norte")
{
    $txtValorTotal -= $txtValorTotal * 0.50;
    echo "o valor fico " . $txtValorTotal;
}
elseif($_POST['cmbRegiao'] == "Sul")
{
        $txtValorTotal -= $txtValorTotal * 0.75;
         echo "o valor fico " . $txtValorTotal;

}

?>
</h1>
</div>
</body>
</html>