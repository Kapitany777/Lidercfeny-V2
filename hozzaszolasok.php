<?php
session_start();

include_once("include/inc_alkotas.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (isset($_GET["cikk_id"]))
{
   $cikk_id = (integer)$_GET["cikk_id"];
   
   $a = new Alkotas($cikk_id);
   
   if ($a->cikk_id==0)
   {
      die("Hibás paraméter!");
   }
   
   if (isset($_GET["bejegyz_id"]) && isset($_GET["muvelet"]) && Is_moderator())
   {
      $bejegyz_id = (integer)$_GET["bejegyz_id"];
	  
	  $muvelet = (integer)$_GET["muvelet"];
	  
	  if ($muvelet<0 || $muvelet>1)
	  {
	     die("Hibás paraméter!");
	  }
	  
	  $a->Moderalas($cikk_id,$bejegyz_id,$muvelet);
   }
}

elseif (isset($_POST["cikk_id"]) && isset($_POST["bejegyzes"]))
{
   if (!Logged_in())
   {
      header("Location: r_muveletek.php");
      exit();
   }

   $cikk_id = (integer)$_POST["cikk_id"];
   
   $a = new Alkotas($cikk_id);
   
   if ($a->cikk_id==0)
   {
      die("Hibás paraméter!");
   }
   
   $a->Hozzaszolas_rogzitese($cikk_id,$_POST["bejegyzes"]);

   header("Location: ".$_SERVER["PHP_SELF"]."?cikk_id=".$cikk_id);
   exit();
}

else
{
   die("Hiányzó paraméter!");
}

$page = new Page(__FILE__,"Vélemények");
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
<h1><?php print($a->cikk_cim); ?> - vélemények</h1>

<p>
<?php
if (Logged_in())
{
   print("<a href=\"hozzaszolas.php?cikk_id=$a->cikk_id\">Új vélemény a művel kapcsolatban</a> &nbsp; | &nbsp;\n");
}

print("<a href=\"alkotas_megjelenitese.php?cikk_id=$a->cikk_id\">Ugrás a műre</a>\n");
?>
</p>

<hr />

<?php
$a->Hozzaszolasok_megjelenitese();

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
