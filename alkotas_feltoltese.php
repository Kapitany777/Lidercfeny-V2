<?php
session_start();

include_once("include/inc_categories.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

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

<script language="javascript" type="text/javascript" src="javascript/alkotasell.js"></script>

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
Oldalunkra a fenti menüsorban látható műfajokhoz kapcsolódó műveket várunk.
Ezek kategóriáinknak megfelelően lehetnek például novellák, versek, könyv- és filmajánlók, de
nyitottak vagyunk minden egyéb lehetséges témára.
</p>

<p style="font-weight: bold">
    Arra kérünk, hogy légy szíves, és ne küldj be az oldalra olyan műveket, amelyeket egy mesterséges intelligencia algoritmusokat használó program segítségével hoztál létre.
    Tiszteljük meg egymást, a Lidércfény Online látogatóit azzal, hogy csak saját kútfőből származó alkotásokat teszünk itt közzé.
</p>

<p>
    Az MI algoritmusokkal kapcsolatos álláspontunkat a következő cikkben olvashatod el:
    <a href="alkotas_megjelenitese.php?cikk_id=13657" target="_blank">Amatőr irodalmi kiáltvány V1.0</a>.
</p>

<hr />

<form action="alkotas_rogz.php" method="post" name="formalkotas" id="formalkotas" onsubmit="return Validate();">
<table border="0" cellpadding="2" cellspacing="2">

<tr>
<td>Kategória:</td>
<td>
<?php
    $k = new Categories();
    $k->Render();
?>
</td>
</tr>

<tr>
<td>Az alkotás címe:</td>
<td><input type="text" name="cikk_cim" class="input" maxlength="80" size="60" /></td>
</tr>

<tr>
<td colspan="2">
Az alkotás szövege (a címet ide már nem kell beírni):
</td>
</tr>

<tr>
<td colspan="2">
<textarea cols="85" rows="15" name="cikk_szoveg" class="input"></textarea>
</td>
</tr>

<tr>
<td colspan="2"><br /><input type="submit" value="Beküldés" class="button" /></td>
</tr>

</table>
</form>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
