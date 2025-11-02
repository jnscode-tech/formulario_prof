<?php

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$dataNasc = $_POST['dataNasc'];
$telefone = $_POST['telefone'];
$genero = $_POST['genero'];
$curso = $_POST['curso'];
$mensagem = $_POST['mensagem'];
$termos = isset($_POST['termos'])? 'Aceito': 'Não aceito';
$interesses = isset($_POST["interesses"])? $_POST["interesses"]:[];

//exibir
/* isset se a variável existe e se ela é verdadeira */

echo "<strong> Nome: </strong>".$nome."<br>";
echo "<strong> E-mail: </strong>".$email."<br>";
echo "<strong> Senha: </strong>".$senha."<br>";
echo "<strong> Data Nasc: </strong>".$dataNasc."<br>";
echo "<strong> Telefone: </strong>".$telefone."<br>";
echo "<strong> Genero: </strong>".$genero."<br>";
echo "<strong> Curso: </strong>".$curso."<br>";
echo "<strong> Mensagem: </strong>".$mensagem."<br>";
echo "<strong> Termos: </strong>".$termos."<br>";
echo "<strong> Interesses: </strong>".implode(" , ", $interesses)."<br>"

?>