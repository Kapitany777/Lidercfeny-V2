<?php
session_start();

include_once("include/inc_forum.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (isset($_GET["kat_id"]) && isset($_GET["oldal"]))
{
   $kat_id = (integer)$_GET["kat_id"];
   $oldal = (integer)$_GET["oldal"];
   
   $f = new TForum($kat_id,$oldal);
   
   if (isset($_GET["bejegyz_id"]) && isset($_GET["muvelet"]) && Is_moderator())
   {
	  $bejegyz_id = (integer)$_GET["bejegyz_id"];
	  $muvelet = (integer)$_GET["muvelet"];
	  
	  if ($muvelet<0 || $muvelet>1)
	  {
	     die("Hibás paraméter!");
	  }
	  
	  $f->Moderalas($bejegyz_id,$muvelet);
   }
}

elseif (isset($_POST["fokat_id"]) && isset($_POST["kat_nev"]) && isset($_POST["kat_leiras"]) && isset($_POST["bejegyzes"]))
{
   if (!Logged_in())
   {
      header("Location: r_muveletek.php");
      exit();
   }

   $fokat_id = (integer)$_POST["fokat_id"];
   
   $f = new TForum(1,1);
   
   $f->Kategoria_es_bejegyzes_rogzitese($fokat_id,$_POST["kat_nev"],$_POST["kat_leiras"],$_POST["bejegyzes"]);
   
   $kat_id = $f->kat_id;
   
   header("Location: ".$_SERVER["PHP_SELF"]."?kat_id=".$kat_id."&oldal=1");
   exit();
}

elseif (isset($_POST["kat_id"]) && isset($_POST["bejegyzes"]))
{
   if (!Logged_in())
   {
      header("Location: r_muveletek.php");
      exit();
   }

   $kat_id = (integer)$_POST["kat_id"];
   
   $f = new TForum($kat_id,1);
   
   $f->Bejegyzes_rogzitese($_POST["bejegyzes"]);

   header("Location: ".$_SERVER["PHP_SELF"]."?kat_id=".$kat_id."&oldal=1");
   exit();
}

else
{
   die("Hiányzó paraméter!");
}

$page = new Page(__FILE__,"Fórum - ".$f->kat_nev);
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

$f->Megjelenites();
?>
</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
