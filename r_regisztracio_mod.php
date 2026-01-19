<?php
session_start();

include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (!Logged_in())

{
   header("Location: r_muveletek.php");
   exit();
}

$page = new Page(__FILE__,"Regisztrációs adatok módosítása");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<?php $page->Charset(); ?>
<link rel="stylesheet" href="felulet/main.css" type="text/css" />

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
$page->Header1();

Regisztracio_ellenorzese();

Regisztracio_modositasa();
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
