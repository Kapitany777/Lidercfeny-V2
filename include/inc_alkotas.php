<?php

include_once("include/inc_regisztracio.php");
include_once("include/inc_text.php");

class Alkotas
{
   public $cikk_id;
   public $cikk_cim;
   public $bekuld_nev;
   public $kat_tet_nev;
   
   private $kat_tet_id;

function __construct($cikk_id)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select c.cikk_id,
           c.cikk_cim,
	       k.bekuld_nev,
           t.kat_tet_nev,
           t.kat_tet_id
      from ".DB."_cikkek c,
           ".DB."_kategoriak k,
           ".DB."_kategoriak_tet t
     where c.kat_tet_id = t.kat_tet_id
       and t.kat_id = k.kat_id
       and c.cikk_id = ".$cikk_id."
       and c.eletjel = '1'";
   
   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)==1)
   {
      $this->cikk_id = $cikk_id;
      $this->cikk_cim = mysql_result($e, 0, "cikk_cim");
      $this->bekuld_nev = mysql_result($e, 0, "bekuld_nev");
      $this->kat_tet_nev = mysql_result($e, 0, "kat_tet_nev");
      $this->kat_tet_id = mysql_result($e, 0, "kat_tet_id");
   }
   
   else
   {
      $this->cikk_id = 0;
      $this->cikk_cim = "";
      $this->bekuld_nev = "";
      $this->kat_tet_nev = "";
      $this->kat_tet_id = 0;
   }
   
   TDatabase::db_close($kapcs);
}


function Hozzaszolasok_szama()
{
   $kapcs = TDatabase::db_connect();

   $sql =
   "select count(*) as tdb
      from ".DB."_hozzaszolasok
     where cikk_id = ".$this->cikk_id."
       and moderalt = '0'";
	   
   $e = mysql_query($sql,$kapcs);
   $talalat = mysql_result($e,0,"tdb");

   TDatabase::db_close($kapcs);

   return $talalat;
}


function Cikkszamlalo_novelese()
{
   $kapcs = TDatabase::db_connect();

   $sql =
   "update ".DB."_cikkek
       set talalatszam = talalatszam + 1,
	       ut_lat_dat = now()
     where cikk_id = ".$this->cikk_id;

   mysql_query($sql,$kapcs);

   TDatabase::db_close($kapcs);
}


function Felhasznalo_naplozasa()
{
   if (!Logged_in())
       return;
    
   $kapcs = TDatabase::db_connect();

   $sql =
   "insert into ".DB."_cikkek_felh
   (olvasas_id,
    cikk_id,
    felh_id,
    olvasas_dat)
           
   values
           
   (null,
    ".$this->cikk_id.",
    ".$_SESSION["vfelh_id"].",
    now())";

   mysql_query($sql,$kapcs);

   TDatabase::db_close($kapcs);
}

function Alkotas_megjelenitese()
{
   $hsz_db = $this->Hozzaszolasok_szama();

   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select c.cikk_cim,
           c.felh_id,
           f.felh_nev,
           date_format(c.megjelent,'%Y.%m.%d.') datum,
           c.cikk_szoveg,
	       c.talalatszam,
           c.lf_akf_ev,
           c.lf_akf_ho,
           c.youtube_code
      from ".DB."_cikkek c,
   	       ".DB."_felhasznalok f
     where c.felh_id = f.felh_id
       and c.cikk_id = " . $this->cikk_id;
   
   $e = mysql_query($sql,$kapcs);
   $st = mysql_fetch_assoc($e);
   
   print("<h1>".$st["cikk_cim"]."</h1>\n");
      
   print("<table style=\"width: 100%; margin-bottom: 15px;\">\n");   
   print("<tr>\n");
   
   print("<td>\n");
   print("<em>".$this->bekuld_nev." / ");
   print("<a href=\"alkotasok.php?kat_tet_id=".$this->kat_tet_id."\">".$this->kat_tet_nev."</a>");
   print(" (".$st["talalatszam"]." katt)</em>\n");
   print("</td>\n");
   
   print("<td style=\"text-align: right;\">\n");
   print("<a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" title=\"".$st["felh_nev"]." bemutatkozása\">".$st["felh_nev"]."</a>\n");
   print("</td>\n");
   
   print("</tr>\n");
   
   
   print("<tr>\n");
   print("<td>&nbsp;</td>\n");
   print("<td style=\"text-align: right;\">" . $st["datum"] . "</td>\n");
   print("</tr>\n");
   print("</table>\n");
   
   if ($st["lf_akf_ev"]!="")
   {
       print("<p>\n");
       print("A mű megjelent a <a href=\"".LF_AKF_LINK."\" target=\"blank\">Lidércfény Amatőr Kulturális Folyóirat</a> ".$st["lf_akf_ev"]."/".$st["lf_akf_ho"]." számában.\n");
       print("</p>\n");
   }

   if (Logged_in() && Is_cikk_elbiralo())
   {
       print("<p>\n");
       print("<a href=\"alkotas_szerkesztese.php?cikk_id=".$this->cikk_id."\"><img src=\"felulet/pencil.png\" alt=\"Szerkesztés\" hspace=\"10\" align=\"middle\" />Cikk szerkesztése</a><br />\n");
       print("</p>\n");
   }
   
   print("<p>\n");
   
   print(Text_decode($st["cikk_szoveg"]));
   
   print("</p>\n");
   
   // Cikk lablece
   print("<table class=\"iemiatt\" border=\"0\">\n");
   print("<tr>\n");
   print("<td><a href=\"javascript:history.back();\">Előző oldal</a></td>\n");
   print("<td style=\"text-align: right;\"><a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" title=\"".$st["felh_nev"]." bemutatkozása\">".$st["felh_nev"]."</a></td>\n");
   print("</tr>\n");
   
   if ($hsz_db==0)
   {
      if (Logged_in())
      {
         print("<tr>\n");
         print("<td style=\"text-align: center;\" colspan=\"2\">");
         print("<a href=\"hozzaszolas.php?cikk_id=".$this->cikk_id."\">");
	     print("Új vélemény a művel kapcsolatban");
         print("</a>");
         print("</td>\n");  
         print("</tr>\n");
      }
   }
   
   else
   {
      print("<tr>\n");
      print("<td style=\"text-align: center;\" colspan=\"2\">");
      print("<a href=\"hozzaszolasok.php?cikk_id=".$this->cikk_id."\" title=\"A hozzászólások megtekintése\">Vélemények a műről");
      print(" (eddig ".$hsz_db." db)");
      print("</a>");
      print("</td>\n");
      print("</tr>\n");
   }
      
   print("</table>\n");
   
   if ($st["youtube_code"] != "")
   {
       print("<hr />\n");
       
       print("<div class=\"youtube\">\n");
       print($st["youtube_code"]."\n");
       print("</div>\n");
   }
   
   if (Logged_in() && Is_cikk_elbiralo())
   {
      print("<hr />\n");
	  
      print("<p>\n");
      print("<a href=\"alkotas_szerkesztese.php?cikk_id=".$this->cikk_id."\"><img src=\"felulet/pencil.png\" alt=\"Szerkesztés\" hspace=\"10\" align=\"middle\" />Cikk szerkesztése</a><br />\n");
      print("</p>\n");
   }
   
   TDatabase::db_close($kapcs);
}


function Hozzaszolas_rogzitese($cikk_id,$bejegyzes)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "insert into ".DB."_hozzaszolasok
   (bejegyz_id,
    cikk_id,
    datum,
    bejegyzes,
    moderalt,
    felh_id)
	
   values
   
   (null,
    ".$cikk_id.",
    now(),
    '".Text_slashes($bejegyzes)."',
    '0',
    ".$_SESSION["vfelh_id"].")";
	
   mysql_query($sql,$kapcs);
   
   TDatabase::db_close($kapcs);
}


private function Hozzaszolas_db($kapcs, $felh_id)
{
    $sql =
    "select count(*) as db
       from ".DB."_hozzaszolasok
      where felh_id = ".$felh_id."
        and moderalt = '0'";

    $e = mysql_query($sql, $kapcs);
    $db = mysql_result($e, 0, "db");

    return $db;
}


function Hozzaszolas_fejlec($kapcs, $st)
{
   print("<div class=\"forumfejlec\">\n");	  

   print("<div style=\"float: left;\">\n");
   print("<a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" title=\"".$st["felh_nev"]." bemutatkozása\">".$st["felh_nev"]."</a>\n");
   print("<br />\n");
   print($st["felh_kat_nev"]."\n");
   print("</div>\n");

   print("<div style=\"float: right; text-align: right;\">\n");
   print($st["datum"]."\n");
   print("<br />\n");
   print($this->Hozzaszolas_db($kapcs, $st["felh_id"])." vélemény\n");
   print("</div>\n");

   print("</div>\n");
}

function Hozzaszolasok_megjelenitese()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select h.bejegyz_id,
           h.felh_id,
           f.felh_nev,
           date_format(datum,'%Y.%m.%d %H:%i') datum,           
           h.bejegyzes,
	   h.moderalt,
	   k.felh_kat_nev
      from ".DB."_hozzaszolasok h,
	   ".DB."_felhasznalok f,
	   ".DB."_felh_kat k
     where h.felh_id = f.felh_id
       and f.felh_kat_id = k.felh_kat_id
       and h.cikk_id = ".$this->cikk_id."
     order by bejegyz_id desc";
   
   $e = mysql_query($sql,$kapcs);
   
   while ($st = mysql_fetch_assoc($e))
   {
      if (Is_moderator())
      {
         $this->Hozzaszolas_fejlec($kapcs, $st);
		 
	 print("<div class=\"forummuvelet\">\n");		 
	 print("<a href=\"hozzaszolasok.php?cikk_id=".$this->cikk_id."&amp;bejegyz_id=".$st["bejegyz_id"]."&amp;muvelet=".($st["moderalt"]=="0"?"1":"0")."\">".($st["moderalt"]=="0"?"Tiltás":"Engedélyezés")."</a>\n");
	 print("</div>\n");	  		 
		 
	 if ($st["moderalt"]=="1")
	 {
  	    print("<div class=\"forummoderalt\">\n");
            print("<strong>MODERÁLT BEJEGYZÉS!</strong>\n");
	    print("<br /><br />\n");
   	    print(Text_decode($st["bejegyzes"])."\n");
	    print("</div>\n");
         }
	 else
	 {
  	    print("<div class=\"forumbejegyzes\">\n");
   	    print(Text_decode($st["bejegyzes"])."\n");
	    print("</div>\n");
         }
      }
	  
      elseif ($st["moderalt"]=="0")
      {
  	 $this->Hozzaszolas_fejlec($kapcs, $st);
		 
         print("<div class=\"forumbejegyzes\">\n");
   	 print(Text_decode($st["bejegyzes"])."\n");
	 print("</div>\n");
      }
   }
   
   TDatabase::db_close($kapcs);
}


function Moderalas($cikk_id,$bejegyz_id,$muvelet)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "update ".DB."_hozzaszolasok
       set moderalt = '".$muvelet."'
     where cikk_id = ".$cikk_id."
       and bejegyz_id = ".$bejegyz_id;
   
   mysql_query($sql,$kapcs);
   
   TDatabase::db_close($kapcs);
}


function Alkotas_modositasa($kat_tet_id, $cikk_cim, $cikk_szoveg, $lf_akf_ev, $lf_akf_ho, $eletjel)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "update ".DB."_cikkek
       set kat_tet_id = ".$kat_tet_id.",
           cikk_cim = '".Text_slashes($cikk_cim)."',
           lf_akf_ev = ".($lf_akf_ev==0?"null":$lf_akf_ev).",
           lf_akf_ho = ".($lf_akf_ho==0?"null":$lf_akf_ho).",
	   cikk_szoveg = '".Text_slashes($cikk_szoveg)."',
	   eletjel = '".$eletjel."',
	   elbiralta = ".$_SESSION["vfelh_id"].",
	   megjelent = coalesce(megjelent,now())
     where cikk_id = ".$this->cikk_id;
   
   mysql_query($sql,$kapcs);
   
   if (mysql_error($kapcs) || mysql_affected_rows($kapcs)>1)   // Szandekosan ">1" van irva, egyebkent nem mukodott...
   {
      die("Hibás művelet!");
   }
      
   TDatabase::db_close($kapcs);
   
   return true;
}

}
?>
