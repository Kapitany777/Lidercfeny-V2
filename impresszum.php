<?php
session_start();

include_once("include/inc_page.php");

$page = new Page(__FILE__,"Impresszum");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Kapitány">

    <link rel="stylesheet" href="felulet/main.css" type="text/css">
    <link rel="stylesheet" href="felulet/css/impresszum.css" type="text/css">

    <?php $page->Title(); ?>
</head>

<body>

<div id="container">

<?php
$page->Heading();
$page->Menu();
?>

<div id="things">

<div id="operation">

<?php
$page->Operations();
?>

</div>

<div id="othercontent">

<?php
$page->OtherContents();
?>

</div>

<div id="content">
<?php $page->Header1(); ?>

<h2>Készítők</h2>

<p>
PHP programozás: <a href="felhasznalo.php?felh_id=1">Kapitány</a><br>
Grafika: <a href="felhasznalo.php?felh_id=3">Jimmy Cartwright</a><br>
</p>

<hr>

<h2>Szerkesztők</h2>

<p>
<a href="felhasznalo.php?felh_id=1">Kapitány</a><br>
<a href="felhasznalo.php?felh_id=3">Jimmy Cartwright</a><br>
<a href="felhasznalo.php?felh_id=27">Homoergaster</a><br>
<a href="felhasznalo.php?felh_id=2">Ida</a><br>
</p>

<p style="text-align: center;">
    <img src="images/lfhq.jpg" alt="Lidércfény HQ" width="610" height="139">
</p>

<hr>

<h2>Megjegyzések</h2>

    <ul>
        <li>Az oldalon található művek szabadon elolvashatóak, saját használatra letölthetőek.</li>
        <li>Az alkotó tudtán kívül az oldalon található anyagok részét, vagy egészét publikálni szigorúan tilos.</li>
        <li>Minden, az oldalon megjelenő írás a szerzői jogi törvény védelme alatt áll!</li>
        <li>A Lidércfény Online Kulturális Magazin minden része, az oldalt működtetők tulajdonát képezi (beleértve az oldalt működtető programokat, adatbázist, grafikát és minden
            egyéb hozzá tartozó részt). Ezek bárminemű engedély nélküli másolása, felhasználása ismételten tilos.
        </li>
        <li>Az oldalon szereplő véleményekért és hozzászólásokért annak írója felel. Az oldal készítői ezekért nem vállalják a felelősséget.</li>
        <li>Az oldal készítőinek jogában áll a nem megfelelő hozzászólásokat, véleményeket moderálni. Az oldal készítői ki fogják moderálni az értelmetlen, csak szitkokat, valamint
            meg nem indokolt kritikát tartalmazó hozzászólásokat.
        </li>
        <li>Az oldal készítői ki fogják moderálni a politikával vagy politikai nézetekkel (legyen az akár bal-, akár jobboldali) kapcsolatos bejegyzéseket.</li>
        <li>Az oldal készítői ki fogják moderálni azokat a hozzászólásokat, amelyek mások vallási meggyőződését sérthetik.</li>
        <li>Az oldal készítői ki fogják moderálni az online szerencsejátékokkal kapcsolatos hozzászólásokat.</li>
        <li>Ha tetszett a honlap, akkor örömmel vesszük, ha a saját honlapodra teszel egy ide mutató linket.</li>
    </ul>

<hr>

<div class="imageContainer">
    <a href="https://www.w3.org/Style/CSS/Buttons/" target="_blank"><img src="felulet/mwcos.gif" class="techImage" width="88" height="31" alt="CSS"></a>
    <a href="https://www.php.net/" target="_blank"><img src="felulet/php-power-white.gif" class="techImage" width="88" height="31" alt="PHP"></a>
    <a href="https://www.mysql.com/" target="_blank"><img src="felulet/workswithmysql-88.png" class="techImage" width="88" height="31" alt="MySQL"></a>
</div>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
