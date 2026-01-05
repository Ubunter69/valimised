<?php if (isset($_GET['code'])) {die(highlight_file(__FILE__, 1));}?>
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
//Näitamine
if(isset($_REQUEST['naita_id'])) {
    $paring = $yhendus->prepare("Update valimised SET avalik=1 where id=?");
    $paring->bind_param('i', $_REQUEST['naita_id']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']); // aadressiriba puhastab päring ja jääb failinimi
    $yhendus->close();
}
//Peida
if(isset($_REQUEST['peida_id'])) {
    $paring = $yhendus->prepare("Update valimised SET avalik=0 where id=?");
    $paring->bind_param('i', $_REQUEST['peida_id']);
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
        <th>Haldus</th>
    </tr>
    <?php
    global $yhendus;
    $paring=$yhendus->prepare("
Select id, president, pilt, punktid, lisamisaeg, avalik from valimised");
    $paring->bind_result($id, $president, $pilt, $punktid, $lisamisaeg,$avalik);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>";
        echo "<td>".$president."</td>";
        echo "<td><img src='$pilt' alt='pilt'></td>";
        echo "<td>".$punktid."</td>";
        echo "<td>".$lisamisaeg."</td>";
        echo "<td><a href='?lisa1punkt=$id'> +1 punkt</a></td>";
        $tekst="Näita";
        $seisund="naita_id";
        $tekstLehel="Peidetud";
        if($avalik==1){
            $tekstLehel="Näidatud";
            $seisund="peida_id";
            $tekst="Peida";
        }
        echo "<td><a href='?$seisund=$id'>$tekst</a></td>";
        echo "<td>$tekstLehel</td>";
        echo "</tr>";
    }
    /*ADMIN:
    1. delete presidenti kandidaadi
    2. punktid nulliks
    3. ei saa +1/-1 punkt
    4. admin kohe saab lisada avalikuse staatus

    */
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
