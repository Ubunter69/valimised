<?php
require ('conf.php');
//+1 punkt
global $yhendus;
if(isset($_REQUEST['lisa1punkt'])) {
    $paring = $yhendus->prepare("Update valimised SET punktid=punktid+1 where id=?");
    $paring->bind_param('i', $_REQUEST['lisa1punkt']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']); // aadressiriba puhastab päring ja jääb failinimi
    $yhendus->close();
}
//lisamine admetabelisse
if(isset($_REQUEST['presidentNimi']) && !empty($_REQUEST['presidentNimi'])) {
    $paring = $yhendus->prepare("
INSERT INTO valimised(president, pilt, lisamisaeg) VALUES (?, ?, NOW())");
    $paring->bind_param('ss', $_REQUEST['presidentNimi'], $_REQUEST['pilt']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
    $yhendus->close();
}
//kommentaari lisamine -Update
if(isset($_REQUEST['uue_komment_id'])) {
    $paring = $yhendus->prepare("
Update valimised SET kommentaarid=CONCAT(kommentaarid, ?) where id=?");
    $komment2=$_REQUEST['uus_kommentaar']."\n";
    $paring->bind_param('si',$komment2, $_REQUEST['uue_komment_id']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']); // aadressiriba puhastab päring ja jääb failinimi
    $yhendus->close();
}
/*Tee uus leht nimega galerii.php

Leht näitab ainult ümmargused presidendi pildid andmebaasist
ja kui klikida pildi peale siis tuleb pealkiri, punktid,
lisamisaeg, kommentaarid ning kommentaaride ja punktide lisamine*/


?>
<!DOCTYPE html>
<html>
<head>
    <title>Valimiste leht</title>
</head>
<body>

<h1>TARpv24 presidendi valimised</h1>
<nav>
    <ul>
        <li>
            <a href="valimised.php"> Kasutaja leht</a>
        </li>
        <li>
            <a href="valimisedAdmin.php"> Admin leht</a>
        </li>
    </ul>
</nav>
<table>
    <tr>
        <th>Nimi</th>
        <th>Pilt</th>
        <th>Punktid</th>
        <th>Lisamisaeg</th>
        <th>+1 punkt</th>
        <th>Kommentaarid</th>
    </tr>
    <?php
    global $yhendus;
    $paring=$yhendus->prepare("
Select id, president, pilt, punktid, lisamisaeg, kommentaarid from valimised WHERE avalik=1");
    $paring->bind_result($id, $president, $pilt, $punktid, $lisamisaeg, $kommentaarid);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>";
        echo "<td>".$president."</td>";
        echo "<td><img src='$pilt' alt='pilt'></td>";
        echo "<td>".$punktid."</td>";
        echo "<td>".$lisamisaeg."</td>";
        echo "<td><a href='?lisa1punkt=$id'> +1 punkt</a></td>";
        echo "<td>".nl2br(htmlspecialchars($kommentaarid))."</td>";
        echo "<td>
<form action='?' method='POST'>
<input type='hidden' name='uue_komment_id' value='$id'>
<label for='uus_kommentaar'></label>
<input type='text' name='uus_kommentaar' id='uus_kommentaar'>
<input type='submit' value='ok'>
</form></td>";
        echo "</tr>";
    }
    ?>

</table>
<h2>Lisa oma presidendi</h2>
<form action="?" method="post">
    <label for="presidentNimi">President nimi:</label>
    <input type="text" name="presidentNimi" id="presidentNimi">
    <br>
    <label for="pilt">Presidendi pilt:</label>
    <textarea name="pilt" id="pilt"></textarea>
    <br>
    <input type="submit" value="Lisa">
</form>

</body>
</html>
