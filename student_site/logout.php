<?php
session_start(); //sessiya basladilir
session_destroy();//sessiya silinir
header("Location: login.php"); // login sehifesine yonlendirilir
?>