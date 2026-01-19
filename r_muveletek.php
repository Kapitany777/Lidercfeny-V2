<?php
session_start();

include_once("include/inc_alkotasok.php");
include_once("include/inc_links.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");
include_once("include/inc_user.php");

$page = new Page(__FILE__,"Bejelentkezés");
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
if (!Logged_in())

{
  print("<h1>Regisztráció</h1>\n");

  print("<p><a href=\"r_regisztracio.php\"><img src=\"felulet/reg_regisztracio.gif\" alt=\"Regisztráció\" width=\"24\" height=\"24\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Regisztráció</a></p>\n");
}

else

{
  print("<h1>Műveletek</h1>\n");

  print("<p style=\"margin-top: 30px;\"><a href=\"r_kijelentkezes.php\"><img src=\"felulet/reg_kijelentkezes.png\" alt=\"Kijelentkezés\" width=\"32\" height=\"32\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Kijelentkezés</a></p>\n");
  print("<p><a href=\"r_regisztracio_beall.php\"><img src=\"felulet/reg_modosit.png\" alt=\"Módosítás\" width=\"24\" height=\"24\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Regisztrációs adatok módosítása</a></p>\n");
  print("<p><a href=\"alkotas_feltoltese.php\"><img src=\"felulet/reg_muvek.png\" alt=\"Beküldés\" width=\"24\" height=\"24\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Alkotás beküldése</a></p>\n");
//  print("<p><a href=\"kedvencek_listaja.php\"><img src=\"felulet/reg_kedvencek.gif\" alt=\"Kedvencek\" width=\"24\" height=\"24\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Kedvenc alkotások</a></p>\n");
  
  if (Is_cikk_elbiralo() || Is_hirszerkeszto() || Is_link_elbiralo())
  {
     print("<hr />\n");
	 
     print("<h2>Adminisztrációs műveletek</h2>\n");
	 
     if (Is_cikk_elbiralo())
     {
        print("<p><a href=\"alkotasok_elbiralasa.php\"><img src=\"felulet/reg_elbiral.png\" alt=\"Módosítás\" width=\"24\" height=\"24\" border=\"0\" hspace=\"20\" vspace=\"0\" align=\"middle\" />Alkotások elbírálása</a></p>\n");
		
	$a = new Alkotasok(0);
		
	$cikkdb = $a->Uj_alkotasok_szama();
		
	if ($cikkdb>0)
	{
	   print("<p><em>A legutóbbi elbírálás óta ".$cikkdb." új alkotást küldtek be.</em></p>\n");
	}
     }
	 
/*     if (Is_hirszerkeszto())
     {
        print("<p><a href=\"hirek_szerkesztese.php\">Hírek szerkesztése</a></p>\n");
     }*/
	 
     if (Is_link_elbiralo())
     {
        // print("<p><a href=\"linkek_elbiralasa.php\">Ajánlott linkek elbírálása</a></p>\n");
		
	$l = new TLinks;
		
	$linkdb = $l->New_links();
		
	if ($linkdb>0)
	{
	   print("<p><em>A legutóbbi elbírálás óta ".$linkdb." új linket küldtek be.</em></p>\n");
	}
     }
  }
}
?>

<hr />

<p>
A regisztráció és a bejelentkezés után elérhető lehetőségek:
</p>

<ul>
<li>Alkotás beküldése</li>
<li>Művek véleményezése</li>
<li>Fórum használata</li>
<li>Linkek ajánlása a linktárban</li>
</ul>

<hr />

<?php
if (Logged_in())
{
    $u = new TUser($_SESSION["vfelh_id"]);

    $u->Last_articles();
}
?>

<?php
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
