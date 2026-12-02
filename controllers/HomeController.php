<?php
include_once("daos/ProductoDAO.php");

class HomeController
{
    public function index()
    {
        $productos = ProductoDAO::getMasElegidos(4);
        $idsPersonalizables = ProductoDAO::getIdsPersonalizables();
        $view = "views/home.php";
        include_once 'views/main.php';
    }
}