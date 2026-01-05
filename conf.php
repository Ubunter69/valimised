<?php
$serverinimi='localhost';
$kasutajanimi='mareklukk';
$parool='123456';
$andmebaasinimi='valimised';
$yhendus=new mysqli($serverinimi, $kasutajanimi, $parool, $andmebaasinimi);
$yhendus->set_charset("utf8");