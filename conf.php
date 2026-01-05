<?php
$serverinimi='localhost';
$kasutajanimi='irinamerkulova';
$parool='12345';
$andmebaasinimi='irinamerkulova';
$yhendus=new mysqli($serverinimi, $kasutajanimi, $parool, $andmebaasinimi);
$yhendus->set_charset("utf8");