<?php
session_start();

include_once("config/config.php");
include_once("include/inc_database.php");
include_once("include/inc_page.php");
include_once("include/inc_text.php");

$page = new Page(__FILE__,"Alkotóink");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Kapitány">

    <link rel="stylesheet" href="felulet/main.css" type="text/css">

    <?php $page->Title(); ?>

<?php
function Iroink_lapozo($kapcs)
{
    $sql =
        "select distinct left(f.felh_nev, 1) as felh_kezd
           from " . DB . "_felhasznalok f
           join " . DB . "_cikkek c on f.felh_id = c.felh_id
          where c.eletjel = '1'
          order by felh_kezd";

    $e = mysql_query($sql, $kapcs);

    $karakter = "*";

    print("<div class=\"lapozo\">\n");

    while ($st = mysql_fetch_assoc($e))
    {
        if (String_nagybetu($st["felh_kezd"][0]) != $karakter)
        {
            $karakter = strtoupper($st["felh_kezd"][0]);

            print("<a href=\"#link" . $karakter . "\">[" . $karakter . "]</a> ");
        }
    }

    print("</div>\n");
}

function Iroink_listaja()
{
    $kapcs = TDatabase::db_connect();

    Iroink_lapozo($kapcs);

    $sql =
        "select f.felh_id,
                max(f.felh_nev) as felh_nev,
                max(f.nev) as nev,
                count(c.cikk_id) as cikkszam
           from " . DB . "_felhasznalok f
           join " . DB . "_cikkek c on f.felh_id = c.felh_id
          where c.eletjel = '1'
          group by f.felh_id
          order by f.felh_nev";

    $e = mysql_query($sql, $kapcs);

    $elso = true;
    $karakter = "*";

    while ($st = mysql_fetch_assoc($e))
    {
        if (String_nagybetu($st["felh_nev"][0]) != $karakter)
        {
            $karakter = strtoupper($st["felh_nev"][0]);

            if ($elso)
            {
                print("<a id=\"link" . $karakter . "\" class=\"fejlec\"></a>\n");

                print("<h2 class=\"fejlec\">" . $karakter . "</h2>\n");
                print("<table width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");

                $elso = false;
            }
            else
            {
                print("</table>\n");

                print("<a id=\"link" . $karakter . "\" class=\"fejlec\"></a>\n");

                print("<h2 class=\"fejlec\">" . $karakter . "</h2>\n");
                print("<table width=\"90%\" border=\"0\" cellspacing=\"0\">\n");
            }
        }

        print("<tr onmouseover=\"this.style.backgroundColor='" . COL_VEZETOSOR . "'\" onmouseout=\"this.style.backgroundColor=''\">\n");
        print("<td width=\"40%\" style=\"padding-left: 4px; padding-right: 8px;\"><a href=\"felhasznalo.php?felh_id=" . $st["felh_id"] . "\" title=\"" . $st["felh_nev"] . " bemutatkozása\">" . $st["felh_nev"] . "</a></td>");
        print("<td width=\"40%\">" . $st["nev"] . "</td>\n");
        print("<td style=\"text-align: left\"><a href=\"felhasznalo_lk.php?felh_id=" . $st["felh_id"] . "\" title=\"" . $st["felh_nev"] . " eddigi alkotásainak listája\">" . $st["cikkszam"] . " mű</a></td>\n");
        print("</tr>\n");
    }

    print("</table>\n");

    print("&nbsp;\n");

    Iroink_lapozo($kapcs);

    TDatabase::db_close($kapcs);
}
?>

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

Iroink_listaja();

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
