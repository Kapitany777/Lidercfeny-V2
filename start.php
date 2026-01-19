<?php
session_start();

include_once("include/inc_alkotasok.php");
include_once("include/inc_counter.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

$page = new Page(__FILE__,"Főoldal");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Kapitány">

    <link rel="stylesheet" href="felulet/main.css" type="text/css">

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

<p>
Üdvözlünk, <?php print((Logged_in()?$_SESSION["vfelh_nev"]:"Látogató")); ?>!
Örülünk, hogy ellátogattál hozzánk, (mint <?php print(TCounter::GetVisitors()); ?>. látogató)
a Lidércfény Online Kulturális Magazinhoz! Ezen oldal célja, hogy amatőr,
szárnypróbálgató íróknak, költőknek lehetőséget adjunk műveik
megjelentetésére. Főbb kategóriáink: novellák, versek, könyv- és filmajánlók, szépirodalom,
sci-fi, fantasy, horror és neoprimitív írások. Írásaid mellett természetesen
lehetőség van a bemutatkozásra is, mely az <a href="alkotoink.php">Alkotóink</a>
rovatban kap helyet. Ez felfogható egy szűkebb, speciális önéletrajznak is.
</p>

<p>
Ha fel szeretnéd venni velünk a kapcsolatot, akkor a legegyszerűbb módon a <a href="forum.php">
fórumon</a> keresztül érhetsz el bennünket. Bővebb információt a
kapcsolatfelvételről és a művek beküldéséről a <a href="kapcsolat.php">Kapcsolat</a>
link alatt találhatsz.
</p>

<hr>

<?php
// $page->Christmas();
// $page->Easter();
?>

    <!--p style="text-align: center;">
        <a href="palyazat/XIII_LFP_kiiras.pdf" target="_blank">
            <img src="palyazat/palyazat13.jpg" alt="Lidércfény Pályázat" width="600">
        </a>
    </p>

    <hr-->


<h2>Legújabb műveink</h2>

<?php
$page->New_articles(Page::UJ_ALKOTASOK_SZAMA);

print("<p style=\"text-align: center;\">\n");
print("<a href=\"alkotasok_legujabb.php\">Az 50 legújabb mű</a>\n");
print("</p>\n");

$a = new Alkotasok(0);
$cikkdb = $a->Uj_alkotasok_szama();

if ($cikkdb > 0)
{
   if (Is_cikk_elbiralo())
   {
      print("<p><em><a href=\"alkotasok_elbiralasa.php\">Jelenleg ".$cikkdb." további új alkotás vár ellenőrzésre.</a></em></p>\n");
   }
   else
   {
      print("<p><em>Jelenleg ".$cikkdb." további új alkotás vár ellenőrzésre.</em></p>\n");
   }
}
?>

<hr>


<h2>Legújabb hozzászólások</h2>

<?php
$page->New_comments();
?>

<hr>


<h2>Legújabb fórumbejegyzések</h2>

<?php
$page->New_forums();
?>


<hr>


<h2>Megjegyzések</h2>

<ul>
<li>Az oldalon található művek szabadon elolvashatóak, saját használatra letölthetőek.</li>
<li>Az alkotó tudtán kívül az oldalon található anyagok részét, vagy egészét publikálni szigorúan tilos.</li>
<li>Minden, az oldalon megjelenő írás a szerzői jogi törvény védelme alatt áll!</li>
<li>A Lidércfény Online Kulturális Magazin minden része, az oldalt működtetők tulajdonát képezi (beleértve az oldalt működtető programokat, adatbázist, grafikát és minden egyéb hozzá tartozó részt). Ezek bárminemű engedély nélküli másolása, felhasználása ismételten tilos.</li>
<li>Az oldalon szereplő véleményekért és hozzászólásokért annak írója felel. Az oldal készítői ezekért nem vállalják a felelősséget.</li>
<li>Az oldal készítőinek jogában áll a nem megfelelő hozzászólásokat, véleményeket moderálni. Az oldal készítői ki fogják moderálni az értelmetlen, csak szitkokat, valamint meg nem indokolt kritikát tartalmazó hozzászólásokat.</li>
<li>Az oldal készítői ki fogják moderálni a politikával vagy politikai nézetekkel (legyen az akár bal-, akár jobboldali) kapcsolatos bejegyzéseket.</li>
<li>Az oldal készítői ki fogják moderálni azokat a hozzászólásokat, amelyek mások vallási meggyőződését sérthetik.</li>
<li>Az oldal készítői ki fogják moderálni az online szerencsejátékokkal kapcsolatos hozzászólásokat.</li>
<li>Ha tetszett a honlap, akkor örömmel vesszük, ha a saját honlapodra teszel egy ide mutató linket.</li>
</ul>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
