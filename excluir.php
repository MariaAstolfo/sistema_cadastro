<?php

require_once "produtoDAO.php";

$id=$_POST['id'];

//Validação de dados

if(!$id){
    exit("Campo id precisa ser enviado");
}

$produtoDAO= new produtoDAO();

$produtoDAO->excluirPorId($id);

header("Location:index.php");
exit();