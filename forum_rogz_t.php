<?php
session_start();

include_once("include/inc_convert.php");
include_once("include/inc_forum.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (!Logged_in())
{
   header("Location: r_muveletek.php");
   exit();
}

$fokat_id = Get_konvertalasa("fokat_id");

$page = new Page(__FILE__,"Fórum - új téma létrehozása");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<?php $page->Charset(); ?>
<link rel="stylesheet" href="felulet/main.css" type="text/css" />

<?php $page->Title(); ?>

<script language="javascript" type="text/javascript">
/* Form ellenorzese */
function Validate()

{
  if (document.formbejegyzes.kat_nev.value.length<1)
  
   {
     alert("Kérlek, ne hagyd üresen a téma nevét!");
     return false;
   } 

  if (document.formbejegyzes.kat_leiras.value.length<1)
  
   {
     alert("Kérlek, ne hagyd üresen a téma leírását!");
     return false;
   } 

  if (document.formbejegyzes.bejegyzes.value.length<1)
  
   {
     alert("Kérlek, ne hagyd üresen a bejegyzést!");
     return false;
   } 
   
  return true;
}

/* Smiley, stb. beirasa */
function addtext(text)

{
   document.formbejegyzes.bejegyzes.value+=text;
   document.formbejegyzes.bejegyzes.focus();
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

<form name="formbejegyzes" action="forum_t.php" method="post" onsubmit="return Validate();">
<table border="0" cellpadding="2" cellspacing="2">

<tr>
<td>Téma neve:</td>
<td><input type="text" class="input" name="kat_nev" maxlength="80" size="40" /></td>
</tr>

<tr>
<td>Téma leírása:</td>
<td><input type="text" class="input" name="kat_leiras" maxlength="80" size="80" /></td>
</tr>

<tr>
<td colspan="2">
<textarea name="bejegyzes" class="input" cols="85" rows="10"></textarea>
<input type="hidden" name="fokat_id" value="<?php print($fokat_id); ?>" />
</td>
</tr>

<tr>
<td height="30" style="text-align: center;" colspan="2">
<a href="javascript:addtext(':-)');"><img src="felulet/smiley/icon_smile.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-D');"><img src="felulet/smiley/icon_biggrin.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-(');"><img src="felulet/smiley/icon_sad.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-o');"><img src="felulet/smiley/icon_surprised.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':shock:');"><img src="felulet/smiley/icon_eek.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-?');"><img src="felulet/smiley/icon_confused.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext('8-)');"><img src="felulet/smiley/icon_cool.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':lol:');"><img src="felulet/smiley/icon_lol.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-x');"><img src="felulet/smiley/icon_mad.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-P');"><img src="felulet/smiley/icon_razz.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':roll:');"><img src="felulet/smiley/icon_rolleyes.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(';-)');"><img src="felulet/smiley/icon_wink.gif" border="0" hspace="5" /></a>
<a href="javascript:addtext(':-|');"><img src="felulet/smiley/icon_neutral.gif" border="0" hspace="5" /></a>
</td>
</tr>

<tr>
<td height="25" style="text-align: center" colspan="2">
<input type="button" class="button" value="Félkövér" onClick="addtext('[b][/b]');" />
<input type="button" class="button" value="Dőlt" onClick="addtext('[i][/i]');" />
<input type="button" class="button" value="Aláhúzott" onClick="addtext('[u][/u]');" />
</td>
</tr>

<tr>
<td height="25" style="text-align: center" colspan="2">
<input type="button" class="button" value="Nagy szöveg" onClick="addtext('[big][/big]');" />
<input type="button" class="button" value="Kicsi szöveg" onClick="addtext('[small][/small]');" />
</td>
</tr>

<tr>
<td height="25" style="text-align: center;" colspan="2"><input type="submit" class="button" value="Rendben" /></td>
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
