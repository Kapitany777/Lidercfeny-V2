<?php

include_once("config/config.php");

include_once("include/inc_abstractpage.php");
include_once("include/inc_alkotasok.php");
include_once("include/inc_bloglist.php");
include_once("include/inc_counter.php");
include_once("include/inc_linklist.php");
include_once("include/inc_menu.php");
include_once("include/inc_regisztracio.php");

class Page extends AbstractPage
{
    const UJ_ALKOTASOK_SZAMA = 25;     // Ennyi új mű jelenik meg a főoldalon
    const UJ_FORUMBEJEGYZESEK_SZAMA = 8;
    const UJ_VELEMENYEK_SZAMA = 15;

    // Konstruktor
    function __construct($page_name, $page_title)
    {
        parent::__construct($page_name, $page_title);
    }

    // Az oldal karakterkódolása
    function Charset()
    {
        print("<meta http-equiv=\"Content-Type\" content=\"text/html; charset=" . CHARSET . "\" />\n");
    }

    // Az oldal címe (<title>)
    function Title()
    {
        $title = "<title>" . PAGE_TITLE . " - " . $this->page_title . "</title>";

        print($title . "\n");
    }

    // Az oldal fo cimsora (<h1>)
    function Header1()
    {
        $h1 = "<h1>" . $this->page_title . "</h1>";

        print($h1 . "\n");
    }

    // Fejlec letrehozasa
    function Heading()
    {
        print("<div id=\"heading\">\n");
        print("</div>\n");
    }

    // A kategoriakat tartalmazo menu letrehozasa
    function Menu_categories(&$menu)
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select kat_id,
                        kat_nev
                   from " . DB . "_kategoriak
                  order by sorrend";

        $e = mysql_query($sql, $kapcs);

        while ($st = mysql_fetch_assoc($e))
        {
            $sql_tet =
                    "select kat_tet_id
                       from " . DB . "_kategoriak_tet
                      where kat_id = " . $st["kat_id"] . "
                      order by sorrend
                      limit 1";

            $e_tet = mysql_query($sql_tet, $kapcs);
            $st_tet = mysql_fetch_assoc($e_tet);

            $menu->Add($st["kat_nev"], "alkotasok.php?kat_tet_id=" . $st_tet["kat_tet_id"]);
        }

        TDatabase::db_close($kapcs);
    }

    // Az alkategoriakat tartalmazo menu letrehozasa
    function Menu_subcategories(&$menu, $kat_tet_id)
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select kat_id
                   from " . DB . "_kategoriak_tet
                  where kat_tet_id = " . $kat_tet_id;

        $e = mysql_query($sql, $kapcs);
        $st = mysql_fetch_assoc($e);
        $kat_id = $st["kat_id"];

        $sql =
                "select kat_tet_id,
                        kat_tet_nev
                   from " . DB . "_kategoriak_tet
                  where kat_id = " . $kat_id . "
                  order by sorrend";

        $e = mysql_query($sql, $kapcs);

        while ($st = mysql_fetch_assoc($e))
        {
            $menu->Add($st["kat_tet_nev"], "alkotasok.php?kat_tet_id=" . $st["kat_tet_id"]);
        }

        TDatabase::db_close($kapcs);
    }

    // Menu letrehozasa
    function Menu()
    {
        $menu = new Menu("menu");

        $menu->Add("Főoldal", "start.php");
        $menu->Add("Alkotóink", "alkotoink.php");
        // $menu->Add("Kapcsolat","kapcsolat.php");

        $this->Menu_categories($menu);

        $menu->Add("Linktár", "linktar.php");
        $menu->Add("Fórum", "forum.php");

        if (!Logged_in())
        {
            $menu->Add("Regisztráció", "r_muveletek.php");
        }
        else
        {
            $menu->Add("Műveletek", "r_muveletek.php");
        }

        $menu->Render();
    }

    // Almenu letrehozasa
    function Submenu($kat_tet_id)
    {
        $menu = new Menu("submenu");

        $this->Menu_subcategories($menu, $kat_tet_id);

        $menu->Render();
    }

    // Bejelentkezo ablak, egyeb muveletek
    function Operations()
    {
        print("<div id=\"login\">\n");
        Bejelentkezo_form();
        print("</div>\n");

        if (Logged_in())
        {
            print("<div class=\"op\">\n");
            print("<h2>Műveletek</h2>\n");
            $this->Op_menu();
            print("</div>\n");
        }

        $this->Info_menu();
        $this->New_comments_op();
        $this->New_forums_op();
        $this->Subpages();
        $this->Link_list();

        $this->Friends();

        $this->Ammerunia();
    }

    // Egyeb tartalmak
    function OtherContents()
    {
        print("<div class=\"op\">\n");
        print("<h2>Kapcsolatok</h2>\n");
        $this->Contacts();
        print("</div>\n");

        print("<div class=\"op\">\n");
        print("<h2>AKF</h2>\n");
        $this->AKF();
        print("</div>\n");

        // $this->Blogs();
    }

    // Lablec letrehozasa
    function Footer()
    {
        print("<div id=\"footer\">\n");
        print("&copy; 2001-2025 <a href=\"https://braincluster.eu/\" target=\"_blank\">Brain Cluster Inc.</a>\n");
        print("<span style=\"margin: 0px 8px 0px 8px;\"> | </span>\n");
        print("<a href=\"impresszum.php\">Impresszum</a>\n");
        print("<span style=\"margin: 0px 8px 0px 8px;\"> | </span>\n");
        print("<a href=\"kapcsolat.php\">Kapcsolat</a>\n");
        print("</div>\n");
    }

    // Link_list
    function Link_list()
    {
        $l = new TLinkList("Új linkek", "op");
        $l->Render();

        print("<p>\n");
        print("<a href=\"linktar.php\">Linktár</a>\n");
        print("</p>\n");
    }

    // Contacts
    function Contacts()
    {
        print("<a href=\"https://www.facebook.com/groups/118532728185994/\" target=\"_blank\"><img src=\"felulet/logo/facebook.png\" alt=\"Facebook\" title=\"A Lidércfény Facebook-oldala\" /></a>\n");
        print("<br />\n");

        print("<a href=\"https://www.youtube.com/user/LidercfenyHQ\" target=\"_blank\"><img src=\"felulet/logo/youtube.png\" alt=\"Youtube\" title=\"A Lidércfény Youtube-oldala\" width=\"100\" /></a>\n");
        print("<br />\n");

        print("<a href=\"https://www.zombiapokalipszis.hu/\" title=\"Zombi-apokalipszis Simagöröngyösön\" target=\"_blank\">");
        print("<img src=\"images/zombi_borito_1.jpg\" alt=\"Zombi\" width=\"100\" />");
        print("</a>\n");
        print("<br />\n");
    }

    // AKF
    function AKF()
    {
        print("<a href=\"download/akf/2025/lidercfeny_akf_202512.pdf\" target=\"_blank\">");
        print("<img src=\"images/akf/lidercfeny_akf_202512.png\" alt=\"Lidércfény AKF\" title=\"Lidércfény AKF\" />");
        print("</a>\n");

	    print("<p>\n");
        print("<a href=\"http://flip.lidercfeny.hu/\" target=\"_blank\">Lidércfény FLIP</a>\n");
        print("</p>\n");

        print("<a href=\"https://epa.oszk.hu/html/vgi/kardexlap.phtml?id=04705\" target=\"_blank\">");
        print("<img src=\"felulet/logo/archivum.png\" alt=\"Lidércfény AKF Archívum\" title=\"Lidércfény AKF Archívum\" />");
        print("</a>\n");

        print("<p>\n");
        print("<a href=\"https://epa.oszk.hu/html/vgi/kardexlap.phtml?id=04705\" target=\"_blank\">Lidércfény Archívum</a>\n");
        print("</p>\n");

        print("<a href=\"download/Lidercfeny_utmutato.pdf\" target=\"_blank\">");
        print("<img src=\"felulet/logo/lidercfeny_utmutato.png\" alt=\"Lidércfény Útmutató\" title=\"Lidércfény Útmutató\" />");
        print("</a>\n");

        print("<p>\n");
        print("<a href=\"download/Lidercfeny_utmutato.pdf\" target=\"_blank\">Lidércfény Útmutató</a>\n");
        print("</p>\n");
        
        print("<a href=\"download/lidercfeny_akf_2012palyazat.pdf\" target=\"_blank\">");
        print("<img src=\"images/akf/viilfpakf.png\" alt=\"Pályázat 2012\" title=\"Pályázat 2012\" />");
        print("</a>\n");

        print("<p>\n");
        print("<a href=\"alkotas_megjelenitese.php?cikk_id=2078\">Pályázat 2012</a>\n");
        print("</p>\n");
		
		print("<a href=\"download/lidercfeny_akf_2013palyazat.pdf\" target=\"_blank\">");
        print("<img src=\"images/akf/viiilfpakf.png\" alt=\"Pályázat 2013\" title=\"Pályázat 2013\" />");
        print("</a>\n");

        print("<p>\n");
        print("<a href=\"alkotas_megjelenitese.php?cikk_id=2628\">Pályázat 2013</a>\n");
        print("</p>\n");
		
		print("<a href=\"download/lidercfeny_akf_mesterem.pdf\" target=\"_blank\">");
        print("<img src=\"images/akf/lidercfeny_akf_mesterem.png\" alt=\"Mesterem emlékszám\" title=\"Mesterem emlékszám\" />");
        print("</a>\n");
		
		print("<p>\n");
        print("<a href=\"alkotas_megjelenitese.php?cikk_id=2509\">Mesterem emlékszám</a>\n");
        print("</p>\n");
		
		print("<a href=\"download/lidercfeny_akf_rastith.pdf\" target=\"_blank\">");
        print("<img src=\"images/akf/rastith.png\" alt=\"Rastith különszám\" title=\"Rastith különszám\" />");
        print("</a>\n");

        print("<p>\n");
        print("<a href=\"alkotas_megjelenitese.php?cikk_id=2734\">Rastith különszám</a>\n");
        print("</p>\n");
    }

    // Blogs
    function Blogs()
    {
        $b = new TBlogList("Blogszemle", "op");
        $b->Render();

        print("<p>\n");
        print("<a href=\"forum_t.php?kat_id=18&amp;oldal=1\">Blogok fórum</a>\n");
        print("</p>\n");
    }

    // Subpages
    function Subpages()
    {
        $info = new TInfoBox("Aloldalak", "op");

        $info->AddRow("<a href=\"https://konyvek.lidercfeny.hu/\" target=\"_blank\">Lidércfény Könyvek</a>");
        $info->AddRow("<a href=\"https://liderckek.lidercfeny.hu/\" target=\"_blank\">Lidérckék</a>");
        $info->AddRow("<a href=\"https://www.fantasybooks.hu/\" target=\"_blank\">Fantasy Books</a>");

        $info->Render();

        print("<div style=\"margin-top: 20px; margin-bottom: 20px;\">\n");
        print("<a href=\"https://www.fantasybooks.hu/\" title=\"Fantasy Books\" target=\"_blank\">");
        print("<img src=\"images/fantasybooks.png\" alt=\"Fantasy Books\" width=\"80\" height=\"80\" />");
        print("</a>\n");
        print("</div>\n");
    }

    // Friends
    function Friends()
    {
        $info = new TInfoBox("Barátaink", "op");
        
        $info->AddRow("<a href=\"http://www.karcolat.hu/\" target=\"_blank\">Karcolat</a>");
        $info->AddRow("<a href=\"http://fantasycentrum.hu/\" target=\"_blank\">Fantasy Centrum</a>");
        $info->AddRow("<a href=\"http://www.pieris.hu/\" target=\"_blank\">Pieris.hu - interaktív művészeti portál</a>");
        $info->AddRow("<a href=\"http://nyakonontottprobagoblinszolgaltatohaz.blogspot.hu/\" target=\"_blank\">Nyakonöntött Próbagoblin Szolgáltatóház</a>");

        $info->Render();
    }

    // Ammerunia
    function Ammerunia()
    {
        $info = new TInfoBox("Ammerúnia", "op");

        $info->AddRow("<a href=\"alkotas_megjelenitese.php?cikk_id=155\">Elf vérrel, holdezüsttel</a>");
        $info->AddRow("<a href=\"alkotas_megjelenitese.php?cikk_id=863\">Sötételf - Vérkövek</a>");
        $info->AddRow("<a href=\"alkotas_megjelenitese.php?cikk_id=928\">Sötételf - Vérkövek</a>");

        $info->Render();
        
        print("<img src=\"images/ammerunia_sotetelf.jpg\" alt=\"Sötételf Vérkövek\" title=\"Sötételf Vérkövek\" />");
        
        print("<a href=\"download/lidercfeny_akf_200905.pdf\" target=\"_blank\">");
        print("<img src=\"images/lf29.png\" alt=\"Lidércfény AKF Ammerúnia\" title=\"Lidércfény AKF Ammerúnia\" />");
        print("</a>\n");
    }

    // New_articles
    function New_articles($db)
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select c.cikk_id,
                        c.cikk_cim,
                        c.felh_id,
                        f.felh_nev,
                        date_format(c.megjelent,'%Y.%m.%d') datum,
                        k.kat_nev,
                        t.kat_tet_nev,
                        c.talalatszam,
                        c.cikk_szoveg
                   from " . DB . "_cikkek c,
                        " . DB . "_felhasznalok f,
                        " . DB . "_kategoriak k,
                        " . DB . "_kategoriak_tet t
                  where c.felh_id = f.felh_id
                    and c.kat_tet_id = t.kat_tet_id
                    and t.kat_id = k.kat_id
                    and c.eletjel = '1'
                  order by megjelent desc,
                        cikk_id desc
                  limit 0," . $db;

        $e = mysql_query($sql, $kapcs);
        // print("<p>" . mysql_error($kapcs) . "</p>");

        print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");

        while ($st = mysql_fetch_assoc($e))
        {
            print("<tr onmouseover=\"this.style.backgroundColor='" . COL_VEZETOSOR . "'\" onmouseout=\"this.style.backgroundColor=''\">\n");

            print("<td style=\"width: 440px;\"><a href=\"alkotas_megjelenitese.php?cikk_id=" . $st["cikk_id"] . "\" title=\"[" . $st["kat_nev"] . "/" . $st["kat_tet_nev"] . "] " . $st["cikk_cim"] . ": " . $st["talalatszam"] . " katt\">" . $st["cikk_cim"] . "</a></td>\n");
            print("<td style=\"width: 160px;\"><a href=\"felhasznalo.php?felh_id=" . $st["felh_id"] . "\" title=\"" . $st["felh_nev"] . " bemutatkozása\">" . $st["felh_nev"] . "</a></td>\n");
            print("<td style=\"width: 60px;\">" . $st["datum"] . "</td>\n");

            $hszsql =
                    "select count(*) as tdb
                       from " . DB . "_hozzaszolasok
                      where cikk_id = " . $st["cikk_id"] . "
                        and moderalt = '0'";

            $hszeredmeny = mysql_query($hszsql, $kapcs);
            $hszdb = mysql_result($hszeredmeny, 0, "tdb");

            if ($hszdb == 0)
            {
                print("<td width=\"5%\"></td>\n");
            }
            else
            {
                print("<td style=\"text-align: center;\">");
                print("<a href=\"hozzaszolasok.php?cikk_id=" . $st["cikk_id"] . "\">");
                print("<img src=\"felulet/hsz.gif\" border=\"0\" width=\"10\" height=\"10\" alt=\"H\" title=\"" . $hszdb . " hozzászólás\" />");
                print("</a>");
                print("</td>\n");
            }

            print("</tr>\n");
        }

        print("</table>\n");

        TDatabase::db_close($kapcs);
    }

    // New_comments
    function New_comments()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select h.cikk_id,
                        max(c.cikk_cim) as cikk_cim,
                        max(c.felh_id) as felh_id,
                        max(f.felh_nev) as felh_nev,
                        max(date_format(h.datum,'%Y.%m.%d %H:%i')) as datum,
                        max(c.talalatszam) as talalatszam,
                        max(k.kat_nev) as kat_nev,
                        max(t.kat_tet_nev) as kat_tet_nev
                   from " . DB . "_hozzaszolasok h,
                        " . DB . "_cikkek c,
                        " . DB . "_felhasznalok f,
                        " . DB . "_kategoriak k,
                        " . DB . "_kategoriak_tet t
                  where h.cikk_id = c.cikk_id
                    and h.moderalt = '0'
                    and c.eletjel = '1'
                    and c.felh_id = f.felh_id
                    and c.kat_tet_id = t.kat_tet_id
                    and t.kat_id = k.kat_id
                  group by h.cikk_id
                  order by datum desc,
                        cikk_cim
                  limit 0," . self::UJ_VELEMENYEK_SZAMA;

        $e = mysql_query($sql, $kapcs);

        print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");

        while ($st = mysql_fetch_assoc($e))
        {
            print("<tr onmouseover=\"this.style.backgroundColor='" . COL_VEZETOSOR . "'\" onmouseout=\"this.style.backgroundColor=''\">\n");

            print("<td style=\"width: 390px;\"><a href=\"alkotas_megjelenitese.php?cikk_id=" . $st["cikk_id"] . "\" title=\"[" . $st["kat_nev"] . "/" . $st["kat_tet_nev"] . "] " . $st["cikk_cim"] . ": " . $st["talalatszam"] . " katt\">" . $st["cikk_cim"] . "</a></td>\n");
            print("<td style=\"width: 130px;\"><a href=\"felhasznalo.php?felh_id=" . $st["felh_id"] . "\" title=\"" . $st["felh_nev"] . " bemutatkozása\">" . $st["felh_nev"] . "</a></td>\n");
            print("<td style=\"width: 140px;\"><a href=\"hozzaszolasok.php?cikk_id=" . $st["cikk_id"] . "\" title=\"Hozzászólások megtekintése\">" . $st["datum"] . "</a></td>\n");

            print("</tr>\n");
        }

        print("</table>\n");

        TDatabase::db_close($kapcs);
    }

    // New_comments_op
    function New_comments_op()
    {
        $info = new TInfoBox("Hozzászólások", "op");

        $kapcs = TDatabase::db_connect();

        $sql =
                "select h.cikk_id,
                        max(c.cikk_cim) as cikk_cim,
                        max(c.felh_id) as felh_id,
                        max(f.felh_nev) as felh_nev,
                        max(date_format(h.datum,'%Y.%m.%d %H:%i')) as datum,
                        max(c.talalatszam) as talalatszam,
                        max(k.kat_nev) as kat_nev,
                        max(t.kat_tet_nev) as kat_tet_nev
                   from " . DB . "_hozzaszolasok h,
                        " . DB . "_cikkek c,
                        " . DB . "_felhasznalok f,
                        " . DB . "_kategoriak k,
                        " . DB . "_kategoriak_tet t
                  where h.cikk_id = c.cikk_id
                    and h.moderalt = '0'
                    and c.eletjel = '1'
                    and c.felh_id = f.felh_id
                    and c.kat_tet_id = t.kat_tet_id
                    and t.kat_id = k.kat_id
                  group by h.cikk_id
                  order by datum desc,
                        cikk_cim
                  limit 0," . self::UJ_VELEMENYEK_SZAMA;

        $e = mysql_query($sql, $kapcs);

        while ($st = mysql_fetch_assoc($e))
        {
            $info->AddRow("<a href=\"hozzaszolasok.php?cikk_id=" . $st["cikk_id"] . "\" title=\"[" . $st["kat_nev"] . "/" . $st["kat_tet_nev"] . "] " . $st["cikk_cim"] . ": " . $st["talalatszam"] . " katt\">" . $st["cikk_cim"] . "</a>");
        }

        TDatabase::db_close($kapcs);

        $info->Render();
    }

    // New_forums
    function New_forums()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
                "select k.kat_id,
                        max(k.kat_nev) as kat_nev,
                        max(k.leiras) as leiras,
                        max(date_format(v.datum,'%Y.%m.%d %H:%i')) as datum,
                        max(v.bejegyz_id) as maxid,
                        count(v.bejegyz_id) as hszdb
                   from " . DB . "_forum_kat k,
                        " . DB . "_forum_bejegyzesek v
                  where k.kat_id = v.kat_id
                    and k.lezarva = '0'
                    and v.moderalt = '0'
                  group by k.kat_id
                  order by 4 desc, 2
                  limit 0," . self::UJ_FORUMBEJEGYZESEK_SZAMA;

        $e = mysql_query($sql, $kapcs);

        print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");

        while ($st = mysql_fetch_assoc($e))
        {
            print("<tr onmouseover=\"this.style.backgroundColor='" . COL_VEZETOSOR . "'\" onmouseout=\"this.style.backgroundColor=''\">\n");

            $sql =
                    "select v.felh_id,
                            f.felh_nev
                       from " . DB . "_forum_bejegyzesek v,
                            " . DB . "_felhasznalok f
                      where v.felh_id = f.felh_id
                        and v.bejegyz_id = " . $st["maxid"];

            $e2 = mysql_query($sql, $kapcs);
            $st2 = mysql_fetch_assoc($e2);

            print("<td style=\"width: 390px;\"><a href=\"forum_t.php?kat_id=" . $st["kat_id"] . "&amp;oldal=1\" title=\"" . $st["leiras"] . "\">" . $st["kat_nev"] . "</a></td>\n");
            print("<td style=\"width: 130px;\"><a href=\"felhasznalo.php?felh_id=" . $st2["felh_id"] . "\" title=\"" . $st2["felh_nev"] . " bemutatkozása\">" . $st2["felh_nev"] . "</a></td>\n");
            print("<td style=\"width: 140px;\">" . $st["datum"] . "</td>\n");

            print("</tr>\n");
        }

        print("</table>\n");

        TDatabase::db_close($kapcs);
    }

    // New_forums_op
    function New_forums_op()
    {
        $info = new TInfoBox("Fórum", "op");

        $kapcs = TDatabase::db_connect();

        $sql =
                "select k.kat_id,
                        max(k.kat_nev) as kat_nev,
                        max(k.leiras) as leiras,
                        max(date_format(v.datum,'%Y.%m.%d %H:%i')) as datum,
                        max(v.bejegyz_id) as maxid,
                        count(v.bejegyz_id) as hszdb
                   from " . DB . "_forum_kat k,
                        " . DB . "_forum_bejegyzesek v
                  where k.kat_id = v.kat_id
                    and k.lezarva = '0'
                    and v.moderalt = '0'
                  group by k.kat_id
                  order by 4 desc, 2
                  limit 0," . self::UJ_FORUMBEJEGYZESEK_SZAMA;

        $e = mysql_query($sql, $kapcs);

        while ($st = mysql_fetch_assoc($e))
        {
            $info->AddRow("<a href=\"forum_t.php?kat_id=" . $st["kat_id"] . "&amp;oldal=1\" title=\"" . $st["leiras"] . "\">" . $st["kat_nev"] . "</a>");
        }

        TDatabase::db_close($kapcs);

        $info->Render();
    }

    // Info_menu
    function Info_menu()
    {
        $info = new TInfoBox("Információk", "op");

        $info->AddRow("<a href=\"tortenetunk.php\">Történetünk</a>");
        $info->AddRow("<a href=\"kapcsolat.php\">Kapcsolat</a>");
        $info->AddRow("<a href=\"impresszum.php\">Impresszum</a>");

        $info->Render();
    }

    // Op_menu
    function Op_menu()
    {
        print("<ul>\n");

        print("<li><a href=\"alkotas_feltoltese.php\">Alkotás beküldése</a></li>\n");

        if (Is_cikk_elbiralo())
        {
            print("<li><a href=\"alkotasok_elbiralasa.php\">Alkotások elbírálása</a></li>\n");
        }

        print("<li><a href=\"r_regisztracio_beall.php\">Adatmódosítás</a></li>\n");

        print("</ul>\n");
    }
	
	// Easter
    function Easter()
    {
        print("<div style=\"height: 360px;\">\n");
        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<img src=\"images/easter.jpg\" alt=\"Húsvét\" width=\"256\" height=\"256\" />\n");
        print("</p>\n");

        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<span style=\"color: Yellow;\">Kellemes húsvéti ünnepeket kívánunk</span>\n");
        print("<br />\n");
        print("<span style=\"color: Yellow;\">minden kedves Olvasónknak!</span>\n");
        print("</p>\n");
        print("</div>\n");

        print("<hr />\n");
    }

    // Christmas
    function Christmas()
    {
        print("<div style=\"height: 140px;\">\n");
        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<img src=\"images/karacsony_fa.png\" alt=\"Fenyő\" width=\"128\" height=\"128\" style=\"float: left;\" />\n");
        print("<img src=\"images/karacsony_zsak.png\" alt=\"Zsák\" width=\"128\" height=\"128\" style=\"float: right;\" />\n");
        print("</p>\n");

        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<span style=\"color: Yellow;\">Kellemes karácsonyi ünnepeket és</span>\n");
        print("<br />\n");
        print("<span style=\"color: Yellow;\">boldog új évet kívánunk</span>\n");
        print("<br />\n");
        print("<span style=\"color: Yellow;\">minden kedves Olvasónknak!</span>\n");
        print("</p>\n");
        print("</div>\n");

        print("<hr />\n");
    }

    // Santa Claus
    function SantaClaus()
    {
        print("<div style=\"height: 280px;\">\n");
        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<img src=\"images/santa_claus256.png\" alt=\"Mikulás\" width=\"256\" height=\"256\" style=\"float: left;\" />\n");
        print("</p>\n");

        print("<p style=\"text-align: center; font-size: 14pt;\">\n");
        print("<span style=\"color: Yellow;\">Kellemes ünnepeket és</span>\n");
        print("<br />\n");
        print("<span style=\"color: Yellow;\">sok finom csokit kívánunk</span>\n");
        print("<br />\n");
        print("<span style=\"color: Yellow;\">minden kedves Olvasónknak :-)</span>\n");
        print("</p>\n");
        print("</div>\n");

        print("<hr />\n");
    }

}

?>
