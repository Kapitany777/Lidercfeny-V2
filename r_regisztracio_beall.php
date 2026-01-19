<?php
session_start();

include_once("include/inc_database.php");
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

<script language="javascript" type="text/javascript">
function Validate()

{
  if (document.formregmod.felh_nev.value.length<1)
  
   {
     alert("Kérlek, adj meg egy felhasználói nevet!");
     return false;
   }
   
  if (document.formregmod.nev.value.length<1)
  
   {
     alert("Kérlek, adj meg egy nevet!");
     return false;
   } 
   
  return true;
}
</script>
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
if (Logged_in())

{
   $kapcs = TDatabase::db_connect();

   $sql =
   "select email,
           nev,
           varos,
	   honlap,
	   bemutatkozas
      from ".DB."_felhasznalok
     where felh_nev = '".$_SESSION["vfelh_nev"]."'";

   $e = mysql_query($sql,$kapcs);
   $st = mysql_fetch_assoc($e);

   TDatabase::db_close($kapcs);
}
?>

<form action="r_regisztracio_mod.php" method="post" name="formregmod" id="formregmod" onsubmit="return Validate();">
<table border="0" cellpadding="2" cellspacing="2">
<tr>
<td>Felhasználói név (*):</td>
<td>
<?php
print($_SESSION["vfelh_nev"]);
print("<input type=\"hidden\" class=\"reg\" name=\"felh_nev\" size=\"20\" maxlength=\"20\" value=\"".$_SESSION["vfelh_nev"]."\">\n");
?>
</td>
</tr>

<tr>
<td>Jelszó (*):</td>
<td>
<input type="password" class="input" name="jelszo" size="20" maxlength="20" />
</td>
</tr>

<tr>
<td>E-mail cím (*):</td>
<td>
<input type="text" class="input" name="email" size="40" maxlength="40" value="<?php print($st["email"]); ?>" />
</td>
</tr>

<tr>
<td>Név (*):</td>
<td><input type="text" class="input" name="nev" size="40" maxlength="80" value="<?php print($st["nev"]); ?>" /></td>
</tr>

<tr>
<td>Város:</td>
<td><input type="text" class="input" name="varos" size="40" maxlength="40" value="<?php print($st["varos"]); ?>" /></td>
</tr>

<tr>
<td>Honlap címe:</td>
<td><input type="text" class="input" name="honlap" size="40" maxlength="80" value="<?php print($st["honlap"]); ?>" /></td>
</tr>

<tr>
<td colspan="2">Bemutatkozás:</td>
</tr>

<tr>
<td colspan="2"><textarea cols="85" rows="10" name="bemutatkozas" class="input"><?php print($st["bemutatkozas"]); ?></textarea></td>
</tr>

<tr>
<td colspan="2"><br /><input type="submit" value="Módosítás" class="button" /></td>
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
