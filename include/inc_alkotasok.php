<?php
include_once("config/config.php");
include_once("include/inc_database.php");

class Alkotasok
{  
  const ALKOTAS_PER_OLDAL = 25;   // Ennyi mu jelenik meg oldalankent

  public $kat_tet_id;

function __construct($kat_tet_id)
{
   $this->kat_tet_id = $kat_tet_id;
}


function Kategoria_neve()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select k.kat_nev,
           t.kat_tet_nev
      from ".DB."_kategoriak k,
           ".DB."_kategoriak_tet t
     where k.kat_id = t.kat_id
       and t.kat_tet_id = ".$this->kat_tet_id;
   
   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)==1)
   {
      $kat_nev = mysql_result($e,0,"kat_nev");
      $kat_tet_nev = mysql_result($e,0,"kat_tet_nev");
   }
   else
   {
      $kat_nev = "";
      $kat_tet_nev = "";
   }
   
   TDatabase::db_close($kapcs);

   return $kat_nev." / ".$kat_tet_nev;
}


function Lapozo($oldal)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select count(*) as cikkdb
      from ".DB."_cikkek
     where kat_tet_id = ".$this->kat_tet_id."
       and eletjel = '1'";
   
   $e = mysql_query($sql,$kapcs);
   $cikkdb = mysql_result($e,0,"cikkdb");
   
   print("<div class=\"lapozo\">\n");
   
   $max = (integer)($cikkdb/self::ALKOTAS_PER_OLDAL) + 1;
   
   if ($oldal==1)
   {
      print("[Előző]  \n");
   }
   else
   {
      print("<a href=\"alkotasok.php?kat_tet_id=".$this->kat_tet_id."&amp;oldal=".($oldal - 1)."\">[Előző] </a>\n");
   }
   
   for ($i=1;$i<=$max;$i++)
   {
      if ($i!=$oldal)
      {
         print("<a href=\"alkotasok.php?kat_tet_id=".$this->kat_tet_id."&amp;oldal=".$i."\">[".$i."]</a>\n");
      }
      else
      {
         print("[".$i."]\n");
      }
   }

   if ($oldal==$max)
   {
      print("[Következő]  \n");
   }
   else
   {
      print("<a href=\"alkotasok.php?kat_tet_id=".$this->kat_tet_id."&amp;oldal=".($oldal + 1)."\">[Következő] </a>\n");
   }
   
   print("</div>\n");
   
   TDatabase::db_close($kapcs);
}


function Alkotasok_megjelenitese($oldal)
{
   $this->Lapozo($oldal);
   
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select c.cikk_id,
           c.cikk_cim,
	   c.felh_id,
	   f.felh_nev,
           date_format(c.megjelent,'%Y.%m.%d') datum,
	   c.talalatszam
      from ".DB."_cikkek c,
           ".DB."_felhasznalok f
     where c.felh_id = f.felh_id
       and c.eletjel = '1'
       and c.kat_tet_id = ".$this->kat_tet_id."
     order by c.megjelent desc,
           c.cikk_id
      limit ".($oldal-1) * self::ALKOTAS_PER_OLDAL.",".self::ALKOTAS_PER_OLDAL;
   
   $e = mysql_query($sql,$kapcs);
   
   print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");

   print("<tr>\n");
   print("<th width=\"60%\">Cím</th>\n");
   print("<th width=\"25%\">Alkotó</th>\n");
   print("<th width=\"10%\">Dátum</th>\n");
   print("<th width=\"5%\">&nbsp;</th>\n");
   print("</tr>\n");
   
   while ($st = mysql_fetch_assoc($e))
   {
      print("<tr onmouseover=\"this.style.backgroundColor='".COL_VEZETOSOR."'\" onmouseout=\"this.style.backgroundColor=''\">\n");
	  
      print("<td><a href=\"alkotas_megjelenitese.php?cikk_id=".$st["cikk_id"]."\" title=\"".$st["cikk_cim"].": ".$st["talalatszam"]." katt\">".$st["cikk_cim"]."</a></td>\n");
      print("<td><a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" title=\"".$st["felh_nev"]." bemutatkozása\">".$st["felh_nev"]."</a></td>\n");
      print("<td>".$st["datum"]."</td>\n");

      $hszsql =
      "select count(*) as tdb
         from ".DB."_hozzaszolasok
   	where cikk_id = ".$st["cikk_id"]."
	  and moderalt = '0'";

      $hszeredmeny = mysql_query($hszsql,$kapcs);
      $hszdb = mysql_result($hszeredmeny,0,"tdb");
      
      if ($hszdb==0)
      {
         print("<td></td>\n");
      }
      else 
      {
         print("<td style=\"text-align: center;\">");
	 print("<a href=\"hozzaszolasok.php?cikk_id=".$st["cikk_id"]."\">");
         print("<img src=\"felulet/hsz.gif\" border=\"0\" width=\"10\" height=\"10\" alt=\"H\" title=\"".$hszdb." hozzászólás\" />");
	 print("</a>");
	 print("</td>\n");
      }
	  
      print("</tr>\n");
   }
   
   print("</table>\n");
   
   TDatabase::db_close($kapcs);
   
   print("<hr />\n");
   
   $this->Lapozo($oldal);
}


function Bekuldott_alkotasok_megjelenitese()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select c.cikk_id,
           c.cikk_cim,
	   c.felh_id,
	   f.felh_nev,
           date_format(c.datum,'%Y.%m.%d') datum
      from ".DB."_cikkek c,
           ".DB."_felhasznalok f
     where c.felh_id = f.felh_id
       and c.eletjel = '0'
     order by c.datum desc,
           c.cikk_id";
   
   $e = mysql_query($sql,$kapcs);
   
   print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");
   
   print("<tr>\n");
   print("<th width=\"60%\">Cím</th>\n");
   print("<th width=\"25%\">Alkotó</th>\n");
   print("<th width=\"10%\">Dátum</th>\n");
   print("</tr>\n");
   
   while ($st = mysql_fetch_assoc($e))
   {
      print("<tr onmouseover=\"this.style.backgroundColor='".COL_VEZETOSOR."'\" onmouseout=\"this.style.backgroundColor=''\">\n");
	  
      print("<td><a href=\"alkotas_szerkesztese.php?cikk_id=".$st["cikk_id"]."\">".$st["cikk_cim"]."</a></td>\n");
      print("<td><a href=\"felhasznalo.php?felh_id=".$st["felh_id"]."\" title=\"".$st["felh_nev"]." bemutatkozása\">".$st["felh_nev"]."</a></td>\n");
      print("<td>".$st["datum"]."</td>\n");
	  
      print("</tr>\n");
   }
   
   print("</table>\n");
   
   TDatabase::db_close($kapcs);
}


function Uj_alkotasok_szama()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select count(*) as cikkdb
      from ".DB."_cikkek
     where eletjel = '0'";
	 
   $e = mysql_query($sql,$kapcs);
   
   $cikkdb = mysql_result($e,0,"cikkdb");
   
   TDatabase::db_close($kapcs);
   
   return $cikkdb;
}

}
?>
