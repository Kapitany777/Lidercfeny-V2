<?php
session_start();

include_once("include/inc_links.php");
include_once("include/inc_page.php");
include_once("include/inc_regisztracio.php");

$page = new Page(__FILE__, "Linktár");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Kapitány">

    <link rel="stylesheet" href="felulet/main.css" type="text/css">

    <?php $page->Title(); ?>

<script language="javascript" type="text/javascript">
function Validate()

{
  if (document.formlink.link_nev.value.length<1)
  
   {
     alert("Kérlek, töltsd ki az oldal nevét!");
     return false;
   }

  if (document.formlink.link_url.value.length<1)
  
   {
     alert("Kérlek, add meg a linket!");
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
$links = new TLinks();

$links->Render();

print("&nbsp;\n");
print("<hr />\n");

if (Logged_in())
{   
   $links->Link_form();
   print("<hr />\n");
}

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
