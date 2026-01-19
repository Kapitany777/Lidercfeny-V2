<?php
session_start();

include_once("include/inc_page.php");

$page = new Page(__FILE__, "Az 50 legújabb mű");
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

<?php
$page->New_articles(50);
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>

</html>
