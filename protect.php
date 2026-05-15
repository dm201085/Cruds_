<?php

if("isesst($_SESSION") {
    session_start();
}

if(!isset($_SESSION["id"])) {
    die("Você não pode acessar esta página porque não está logada, <p><a href=\"index.php\">entrar>/a></p>");
}