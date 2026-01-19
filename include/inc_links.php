<?php

include_once("include/inc_database.php");
include_once("include/inc_regisztracio.php");

class TLinks
{

    function Render()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select max(link_id) as maxlink
                   from " . DB . "_link_linkek
                  where eletjel = '1'";

        $e = mysql_query($sql, $kapcs);

        $maxlink = mysql_result($e, 0, "maxlink");

        $sql =
                "select k.link_kat_id,
                        k.link_kat_nev,
                        k.sorrend,
                        l.link_id,
                        l.link_nev,
                        l.link_url,
                        l.talalatszam
                   from " . DB . "_link_linkek l,
                        " . DB . "_link_kat k
                  where l.link_kat_id = k.link_kat_id
                    and l.eletjel = '1'
                  order by k.sorrend,
                        l.link_nev";

        $e = mysql_query($sql, $kapcs);

        $e_link_kat_id = "";
        $elso = true;

        while ($st = mysql_fetch_assoc($e))
        {
            if ($e_link_kat_id != $st["link_kat_id"])
            {
                if (!$elso)
                {
                    print("</div>\n");

                    $elso = false;
                }

                print("<div>\n");
                print("<h2 class=\"fejlec\">" . $st["link_kat_nev"] . "</h2>\n");

                $e_link_kat_id = $st["link_kat_id"];
                $elso = false;
            }

            print("<a href=\"link_mozg.php?link_id=" . $st["link_id"] . "\" class=\"link\" target=\"_blank\" title=\"" . $st["link_url"] . "\">");
            print($st["link_nev"] . " (" . $st["talalatszam"] . " katt)</a>");

            if ($st["link_id"] > ($maxlink - 5))
            {
                print("<img src=\"felulet/star.png\" alt=\"Új link\" title=\"Új link!\" border=\"0\" hspace=\"10\" vspace=\"2\" style=\"vertical-align: middle;\" />\n");
            }

            print("<br />\n");
        }

        if (!$elso)
        {
            print("</div>\n");
        }

        TDatabase::db_close($kapcs);
    }

    function Link_categories()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select link_kat_id,
                        link_kat_nev
                   from " . DB . "_link_kat
                  order by link_kat_nev";

        $e = mysql_query($sql, $kapcs);

        print("<select name=\"link_kat_id\" class=\"input\">\n");

        while ($st = mysql_fetch_assoc($e))
        {
            print("<option value=\"" . $st["link_kat_id"] . "\">" . $st["link_kat_nev"] . "</option>\n");
        }

        print("</select>\n");

        TDatabase::db_close($kapcs);
    }

    function Link_form()
    {
        print("<h2>Link ajánlása</h2>\n");

        print("<form action=\"link_rogz.php\" method=\"post\" name=\"formlink\" id=\"formlink\" onsubmit=\"return Validate();\">\n");

        print("<table border=\"0\" cellspacing=\"2\" cellpadding=\"2\">\n");

        print("<tr>\n");
        print("<td>Kategória:</td>\n");
        print("<td>\n");
        $this->Link_categories();
        print("</td>\n");
        print("</tr>\n");

        print("<tr>\n");
        print("<td>Az oldal neve:</td>\n");
        print("<td><input type=\"text\" name=\"link_nev\" class=\"input\" maxlength=\"80\" size=\"80\" /></td>\n");
        print("</tr>\n");

        print("<tr>\n");
        print("<td>Link:</td>\n");
        print("<td><input type=\"text\" name=\"link_url\" class=\"input\" maxlength=\"200\" size=\"80\" /></td>\n");
        print("</tr>\n");

        print("<tr>\n");
        print("<td colspan=\"2\"><br /><input type=\"submit\" value=\"Beküldés\" class=\"button\" /></td>\n");
        print("</tr>\n");

        print("</table>\n");

        print("</form>\n");
    }

    function Link_insert($link_kat_id, $link_nev, $link_url)
    {
        $eletjel = (Is_link_elbiralo() ? "1" : "0");
        
        $kapcs = TDatabase::db_connect();
        
        $sql =
                "insert into " . DB . "_link_linkek
                (link_id,
                 link_kat_id,
                 link_nev,
                 link_url,
                 talalatszam,
                 eletjel,
                 felh_id,
                 datum)

                values
                (null,
                 " . $link_kat_id . ",
                 '" . $link_nev . "',
                 '" . $link_url . "',
                 0,
                 '" . $eletjel . "',
                 " . $_SESSION["vfelh_id"] . ",
                 now())";

        mysql_query($sql, $kapcs);

        TDatabase::db_close($kapcs);
    }

    function New_links()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select count(*) as linkdb
                   from " . DB . "_link_linkek
                  where eletjel = '0'";

        $e = mysql_query($sql, $kapcs);

        $linkdb = mysql_result($e, 0, "linkdb");

        TDatabase::db_close($kapcs);

        return $linkdb;
    }

}

?>
