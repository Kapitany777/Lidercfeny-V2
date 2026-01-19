<?php
session_start();

include_once("include/inc_database.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");
include_once("include/inc_text.php");

if (!Logged_in())
{
   header("Location: r_muveletek.php");
   exit();
}

$page = new Page(__FILE__,"Új alkotás beküldése");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<?php $page->Charset(); ?>
<link rel="stylesheet" href="felulet/main.css" type="text/css" />

<?php $page->Title(); ?>

<?php
function Ellenorzes()
{
   if (!isset($_SESSION["vfelh_id"]) ||
       !isset($_POST["kat_tet_id"]) ||
       !isset($_POST["cikk_cim"]) ||
       !isset($_POST["cikk_szoveg"]) ||
       strlen($_POST["cikk_cim"])<1 ||
       strlen($_POST["cikk_szoveg"])<1)
   {
      die("<p>Valamelyik adat hiányzik, nem lehetséges az alkotás rögzítése!</p>");
   }
}


function Alkotas_rogzitese()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "insert into ".DB."_cikkek
   (cikk_id,
    kat_tet_id,
    cikk_cim,
    felh_id,
    datum,
    talalatszam,
    eletjel,
    megjelent,
    ut_lat_dat,
    cikk_szoveg)
	
   values
   
   (null,
    ".(integer)$_POST["kat_tet_id"].",
    '".Text_slashes($_POST["cikk_cim"])."',
    '".$_SESSION["vfelh_id"]."',
    now(),
    0,
    '0',
    null,
    null,
    '".Text_slashes($_POST["cikk_szoveg"])."')";

   if (mysql_query($sql, $kapcs))
   {
      print("<p>\n");
      print("Köszönjük a beküldött alkotást!<br />\n");
      print("Hamarosan átnézzük, és ha megfelel stílusunknak, megjelentetjük az oldalon.<br />\n");
      print("Előfordulhat, hogy a helyesírási hibákat kijavítjuk, vagy a kategóriát módosítjuk, de a művet nem változtatjuk meg.\n");
      print("</p>\n");
   }
   
   else
   
   {
      print("<p>Az alkotás beküldése során hiba történt!</p>\n");
      print("<p>" . mysql_error($kapcs) . "</p>");
   }
   
   TDatabase::db_close($kapcs);
}

?>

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

<?php
Ellenorzes();

Alkotas_rogzitese();
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
