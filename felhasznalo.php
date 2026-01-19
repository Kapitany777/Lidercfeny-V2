<?php
session_start();

include_once("include/inc_convert.php");
include_once("include/inc_page.php");
include_once("include/inc_user.php");

$felh_id = Get_konvertalasa("felh_id");

$u = new TUser($felh_id);

$page = new Page(__FILE__,$u->felh_nev." bemutatkozása");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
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
$u->Informations();

$page->previousPage();
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
