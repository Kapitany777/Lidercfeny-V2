<?php
session_start();

include_once("include/inc_alkotasok.php");
include_once("include/inc_page.php");

if (isset($_GET["kat_tet_id"]))
{
   $kat_tet_id = (integer)$_GET["kat_tet_id"];
}
else
{
   $kat_tet_id = 1;
}


if (isset($_GET["oldal"]))
{
   $oldal = (integer)$_GET["oldal"];
}
else
{
   $oldal = 1;
}


$a = new Alkotasok($kat_tet_id);

$page = new Page(__FILE__, $a->Kategoria_neve());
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
$page->Submenu($kat_tet_id);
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

$a->Alkotasok_megjelenitese($oldal);
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
