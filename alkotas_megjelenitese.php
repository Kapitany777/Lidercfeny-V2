<?php
session_start();

include_once("include/inc_alkotas.php");
include_once("include/inc_convert.php");
include_once("include/inc_database.php");
include_once("include/inc_page.php");

$cikk_id = Get_konvertalasa("cikk_id");

$a = new Alkotas($cikk_id);

if ($a->cikk_id === 0)
{
   die("Hibás paraméter!");
}

$page = new Page(__FILE__, $a->cikk_cim);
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

<?php
$a->Cikkszamlalo_novelese();
$a->Felhasznalo_naplozasa();
$a->Alkotas_megjelenitese();
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
