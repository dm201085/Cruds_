<?php

if(!isesset($_start)); {
    session_start();
}

session_destroy();

header("location: index.php");
