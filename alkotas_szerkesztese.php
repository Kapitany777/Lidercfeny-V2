<?php
session_start();

include_once("include/inc_alkotas.php");
include_once("include/inc_categories.php");
include_once("include/inc_convert.php");
include_once("include/inc_database.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

if (!Logged_in() || !Is_cikk_elbiralo())
{
   header("Location: r_muveletek.php");
   exit();
}

if (isset($_SESSION["vfelh_id"]) &&
    isset($_POST["cikk_id"]) &&
    isset($_POST["kat_tet_id"]) &&
    isset($_POST["cikk_cim"]) &&
    isset($_POST["lf_akf_ev"]) &&
    isset($_POST["lf_akf_ho"]) &&
    isset($_POST["cikk_szoveg"]) &&
    isset($_POST["eletjel"]) &&
    strlen($_POST["cikk_cim"])>=1 &&
    strlen($_POST["cikk_szoveg"])>=1)
{
   $cikk_id = (integer)$_POST["cikk_id"];
   
   $a = new Alkotas($cikk_id);
   $a->cikk_id = $cikk_id;
   
   $success = $a->Alkotas_modositasa(
                (integer)$_POST["kat_tet_id"],
                $_POST["cikk_cim"],
                $_POST["cikk_szoveg"],
                (integer)$_POST["lf_akf_ev"],
                (integer)$_POST["lf_akf_ho"],
                (integer)$_POST["eletjel"]);
}

else
{
   $cikk_id = Get_konvertalasa("cikk_id");
}

$page = new Page(__FILE__,"Cikk szerkesztése");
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

<?php
$kapcs = TDatabase::db_connect();

$sql =
"select c.kat_tet_id,
        c.cikk_cim,
	c.cikk_szoveg,
        c.felh_id,
	f.felh_nev,
	c.eletjel,
        c.lf_akf_ev,
        c.lf_akf_ho
   from ".DB."_cikkek c,
        ".DB."_felhasznalok f
  where c.felh_id = f.felh_id
    and c.cikk_id = ".$cikk_id;

$e = mysql_query($sql,$kapcs);
$st = mysql_fetch_assoc($e);
  
TDatabase::db_close($kapcs);

print("<p>\n");

print("<a href=\"alkotasok_elbiralasa.php\">Alkotások elbírálása</a><br />\n");

if ($st["eletjel"]=="1")
{
   print("<a href=\"alkotas_megjelenitese.php?cikk_id=".$cikk_id."\">Ugrás a cikkre</a><br />\n");
}

if (isset($success) && $success)
{
   print("<em>A módosítás sikeresen megtörtént!</em><br />\n");
}

print("</p>\n");
?>

<p>
<em>Figyelem! A szerver hajlamos arra, hogy hosszabb tétlenség esetén kiléptessen, így nem lehet menteni a módosításokat.
Ezért célszerű valamilyen szövegszerkesztőben javítani a hosszabb cikkeket, majd visszamásolni ide, és azután rögzíteni.</em>
</p>

<form action="alkotas_szerkesztese.php" method="post" name="formalkotas" id="formalkotas" onsubmit="return Validate();">
<table border="0" cellpadding="2" cellspacing="2">

<tr>
<td>Beküldő:</td>
<td><?php print("<a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" target=\"_blank\">".$st["felh_nev"]."</a>"); ?></td>
</tr>

<tr>
<td>Kategória:</td>
<td>
<?php
    $k = new Categories($st["kat_tet_id"]);
    $k->Render();
?>

<span class="warning">Ellenőrizd, hogy jó-e a besorolás!</span>
</td>
</tr>

<tr>
<td>Az alkotás címe:</td>
<td>
<input type="text" name="cikk_cim" class="input" maxlength="80" size="60" value="<?php print($st["cikk_cim"]); ?>" />
<input type="hidden" name="cikk_id" value="<?php print($cikk_id); ?>" />
</td>
</tr>

<tr>
<td>Lidércfény AKF (év / hónap):</td>
<td>
<input type="text" name="lf_akf_ev" class="input" maxlength="4" size="4" value="<?php print($st["lf_akf_ev"]); ?>" />
<input type="text" name="lf_akf_ho" class="input" maxlength="2" size="2" value="<?php print($st["lf_akf_ho"]); ?>" />
</td>
</tr>

    <tr>
        <td>Életjel:</td>
        <td>
            <select name="eletjel" class="input">
                <option value="0"<?php print($st["eletjel"]=="0"?" selected=\"selected\"":"") ?>>Még nincs elbírálva</option>
                <option value="1"<?php print($st["eletjel"]=="1"?" selected=\"selected\"":"") ?>>Aktív cikk</option>
                <option value="2"<?php print($st["eletjel"]=="2"?" selected=\"selected\"":"") ?>>Ezzel már nem akarunk foglalkozni</option>
            </select>

            <span class="warning">Állítsd át, ha szükséges!</span>
        </td>
    </tr>

<tr>
<td colspan="2">
Az alkotás szövege (a címet ide már nem kell beírni):
</td>
</tr>

<tr>
<td colspan="2">
<textarea cols="85" rows="20" name="cikk_szoveg" class="input"><?php print($st["cikk_szoveg"]); ?></textarea>
</td>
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
