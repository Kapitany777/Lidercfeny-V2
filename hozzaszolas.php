<?php
session_start();

include_once("include/inc_alkotas.php");
include_once("include/inc_convert.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (!Logged_in())
{
   header("Location: r_muveletek.php");
   exit();
}

$cikk_id = Get_konvertalasa("cikk_id");
   
$a = new Alkotas($cikk_id);
   
if ($a->cikk_id==0)
{
   die("Hibás paraméter!");
}   

$page = new Page(__FILE__,"Vélemények");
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
<h1><?php print($a->cikk_cim); ?> - Új vélemény</h1>

<form name="formbejegyzes" action="hozzaszolasok.php" method="post" onsubmit="return Validate();">
<table>
<tr>
<td>
<textarea name="bejegyzes" class="input" cols="85" rows="10"></textarea>
<input type="hidden" name="cikk_id" value="<?php print($cikk_id); ?>" />
</td>
</tr>

<tr>
<td height="30" style="text-align: center;">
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
<td height="25" style="text-align: center">
<input type="button" class="button" value="Félkövér" onclick="addtext('[b][/b]');" />
<input type="button" class="button" value="Dőlt" onclick="addtext('[i][/i]');" />
<input type="button" class="button" value="Aláhúzott" onclick="addtext('[u][/u]');" />
</td>
</tr>

<tr>
<td height="25" style="text-align: center">
<input type="button" class="button" value="Nagy szöveg" onclick="addtext('[big][/big]');" />
<input type="button" class="button" value="Kicsi szöveg" onclick="addtext('[small][/small]');" />
</td>
</tr>

<tr>
<td height="25" style="text-align: center;"><input type="submit" class="buttonlarge" value="Hozzászólás elküldése" /></td>
</tr>

</table>
</form>

<hr />

<?php
$a->Hozzaszolasok_megjelenitese();
?>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
