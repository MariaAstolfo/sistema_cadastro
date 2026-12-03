<?php
require_once "PEdidoDAO.php";

$produtoId=$_POST['produto_id'];
$quantidade=$_POST['quantidade'];

if (!$produtoId || $quantidade<0){
    exit("Alguns campos não foram preenchidos");
}

$pedidoDAO= new PedidoDAO();

$pedidoDAO->cadastrar($produtoId, $quantidade);

header("Location: cadastrarPedido.php");
exit;