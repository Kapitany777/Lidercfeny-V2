<?php
session_start();

include_once("include/inc_links.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");
include_once("include/inc_text.php");

if (!Logged_in())
{
   header("Location: r_muveletek.php");
   exit();
}

$page = new Page(__FILE__,"Link ajánlása");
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
       !isset($_POST["link_kat_id"]) ||
       !isset($_POST["link_nev"]) ||
       !isset($_POST["link_url"]))
   {
      die("<p>Valamelyik adat hiányzik, nem lehetséges a link rögzítése!</p>");
   }
   
   return true;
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
<?php
$page->Header1();

if (Ellenorzes())
{
   $l = new TLinks();
   
   $l->Link_insert((integer)$_POST["link_kat_id"],Text_slashes($_POST["link_nev"]),Text_slashes($_POST["link_url"]));
}

?>

<p>
Köszönjük a beküldött linket!<br />
Hamarosan ellenőrizzük, és ha megfelelő, akkor megjelentetjük az oldalon.
</p>
</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
