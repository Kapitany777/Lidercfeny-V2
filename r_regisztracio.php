<?php
session_start();

include_once("include/inc_regisztracio.php");
include_once("include/inc_page.php");

if (Logged_in())

{
   header("Location: r_muveletek.php");
   exit();
}

$page = new Page(__FILE__,"Regisztráció");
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
  if (document.formreg.felh_nev.value.length<1)
  
   {
     alert("Kérlek, adj meg egy felhasználói nevet!");
     return false;
   }

  if (document.formreg.jelszo.value.length<1)
  
   {
     alert("Kérlek, adj meg egy jelszót!");
     return false;
   } 
   
  if (document.formreg.nev.value.length<1)
  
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

<form action="r_regisztracio_rogz.php" method="post" name="formreg" id="formreg" onsubmit="return Validate();">
<table border="0" cellpadding="2" cellspacing="2">
<tr>
<td>Felhasználói név (*):</td>
<td><input type="text" class="input" name="felh_nev" size="20" maxlength="20" /></td>
</tr>

<tr>
<td>Jelszó (*):</td>
<td><input type="password" class="input" name="jelszo" size="20" maxlength="20" /></td>
</tr>

<tr>
<td>Név (*):</td>
<td><input type="text" class="input" name="nev" size="40" maxlength="80" /></td>
</tr>

<tr>
<td>E-mail cím:</td>
<td><input type="text" class="input" name="email" size="40" maxlength="80" /></td>
</tr>

<tr>
<td>Város:</td>
<td><input type="text" class="input" name="varos" size="40" maxlength="40" /></td>
</tr>

<tr>
<td>Honlapod címe:</td>
<td><input type="text" class="input" name="honlap" size="40" maxlength="80" /></td>
</tr>

<tr>
<td colspan="2">Bemutatkozás:</td>
</tr>

<tr>
<td colspan="2"><textarea cols="85" rows="10" name="bemutatkozas" class="input"></textarea></td>
</tr>

<tr>
<td colspan="2"><br /><input type="submit" value="Regisztráció" class="button" /></td>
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
