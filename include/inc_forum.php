<?php
include_once("include/inc_database.php");
include_once("include/inc_text.php");

class TForumok
{

function Lista()
{
   $kapcs = TDatabase::db_connect();
   
   $sqlf =
   "select fokat_id,
           fokat_nev
      from ".DB."_forum_fokat
     order by sorrend";
  
   $ef = mysql_query($sqlf,$kapcs);

   while ($stf = mysql_fetch_assoc($ef))
   {
      print("<table class=\"iemiatt\" border=\"0\" cellspacing=\"0\" cellpadding=\"5\">\n");
	  
      print("<tr>\n");
      print("<th width=\"60%\">".$stf["fokat_nev"]."</th>\n");
      print("<th width=\"10%\" style=\"text-align: center\">Hsz.db</th>\n");
      print("<th width=\"15%\" style=\"text-align: center\">Utolsó hsz.</th>\n");
      print("<th width=\"15%\" style=\"text-align: center\">Utolsó időpont</th>\n");
      print("</tr>\n");

      // Elo topicok

      $sql =
      "select k.kat_id,
              max(k.kat_nev) as kat_nev,
	      max(k.leiras) as leiras,
              max(date_format(v.datum,'%Y.%m.%d %H:%i')) as ut_datum,
	      max(v.bejegyz_id) as maxid,
	      count(v.bejegyz_id) as hszdb
         from ".DB."_forum_kat k,
              ".DB."_forum_bejegyzesek v
        where k.kat_id = v.kat_id
          and k.fokat_id = ".$stf["fokat_id"]."
          and k.lezarva = '0'
          and v.moderalt = '0'
        group by k.kat_id
        order by 4 desc, 1 desc";
		
      $e = mysql_query($sql,$kapcs);

      while ($st = mysql_fetch_assoc($e))
      {
         print("<tr onmouseover=\"this.style.backgroundColor='".COL_VEZETOSOR."'\" onmouseout=\"this.style.backgroundColor=''\">\n");

         print("<td>");
         print("<a href=\"forum_t.php?kat_id=".$st["kat_id"]."&amp;oldal=1\">".$st["kat_nev"]."</a>");
         print("<br />\n");
         print("<span class=\"leiras\">".Text_decode($st["leiras"])."</span>");
         print("</td>\n");

         print("<td class=\"hszadat\">".$st["hszdb"]."</td>\n");

	 $sql_felh =
	 "select v.felh_id,
		 f.felh_nev
            from ".DB."_forum_bejegyzesek v,
                 ".DB."_felhasznalok f
 	   where v.felh_id = f.felh_id
	     and v.bejegyz_id = ".$st["maxid"];
			 
	 $e_felh = mysql_query($sql_felh,$kapcs);
	 $st_felh = mysql_fetch_assoc($e_felh);
		 
         print("<td class=\"hszadat\"><a href=\"felhasznalo.php?felh_id=".$st_felh["felh_id"]."\">".$st_felh["felh_nev"]."</a></td>\n");
   
         print("<td class=\"hszadat\">[".$st["ut_datum"]."]</td>\n");
   
         print("</tr>\n");
      }
	  
      print("</table>\n");
	  
      if (Logged_in())
      {
         print("<p style=\"text-align: center\">\n");
         print("<a href=\"forum_rogz_t.php?fokat_id=".$stf["fokat_id"]."\">Új téma létrehozása</a>\n");
         print("</p>\n");
      }
	  
      print("<hr />\n");
   }
   
   
   // Lezart topicok
   
   
   
   TDatabase::db_close($kapcs);
}

}



class TForum
{

const BEJEGYZES_PER_OLDAL = 25;

public $kat_id;
public $kat_nev;
public $oldal;

function Kat_nev()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select kat_nev
      from ".DB."_forum_kat
	 where kat_id = ".$this->kat_id;
   
   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)==1)
   {
      $this->kat_nev = mysql_result($e,0,"kat_nev");
   }
   else
   {
      die("Hibás paraméter!");
   }
   
   TDatabase::db_close($kapcs);
}


function TForum($kat_id,$oldal)
{
   $this->kat_id = $kat_id;
   $this->oldal = $oldal;
   
   $this->Kat_nev();
}


function Lapozo()
{
   $kapcs = TDatabase::db_connect();

   $sql =
   "select count(*) as db
      from ".DB."_forum_bejegyzesek
     where kat_id = ".$this->kat_id;
	 
   if (!Is_moderator())
   {
      $sql.=" and moderalt = '0'";
   }
   
   $e = mysql_query($sql,$kapcs);
   $db = mysql_result($e,0,"db");
   
   print("<div class=\"lapozo\">\n");
         
   $max = (integer)($db/self::BEJEGYZES_PER_OLDAL) + 1;
   
   if ($this->oldal==1)
   {
      print("[Előző]  \n");
   }
   else
   {
      print("<a href=\"forum_t.php?kat_id=".$this->kat_id."&amp;oldal=".($this->oldal - 1)."\">[Előző] </a>\n");
   }
   
   for ($i=1;$i<=$max;$i++)
   {
      if ($i!=$this->oldal)
      {
         print("<a href=\"forum_t.php?kat_id=".$this->kat_id."&amp;oldal=".$i."\">[".$i."]</a>\n");
      }
      else
      {
         print("[".$i."]\n");
      }
   }

   if ($this->oldal==$max)
   {
      print(" [Következő]\n");
   }
   else
   {
      print("<a href=\"forum_t.php?kat_id=".$this->kat_id."&amp;oldal=".($this->oldal + 1)."\"> [Következő]</a>\n");
   }
   
   print("</div>\n");

   TDatabase::db_close($kapcs);
}


private function Hozzaszolas_db($kapcs, $felh_id)
{
    $sql =
    "select count(*) as db
       from ".DB."_forum_bejegyzesek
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
   print($this->Hozzaszolas_db($kapcs, $st["felh_id"])." hozzászólás\n");
   print("</div>\n");

   print("</div>\n");
}


function Megjelenites_oldal()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select v.bejegyz_id,
           date_format(v.datum,'%Y.%m.%d %H:%i') datum,
           v.felh_id,
	   f.felh_nev,
	   k.felh_kat_nev,
           v.bejegyzes,
	   v.moderalt
      from ".DB."_forum_bejegyzesek v,
	   ".DB."_felhasznalok f,
	   ".DB."_felh_kat k
     where v.felh_id = f.felh_id
	   and f.felh_kat_id = k.felh_kat_id
	   and v.kat_id = ".$this->kat_id;

   if (!Is_moderator())
   {
      $sql.=" and v.moderalt = '0'";
   }
   
   $sql.="
	 order by v.bejegyz_id desc
	 limit ".($this->oldal-1) * self::BEJEGYZES_PER_OLDAL.",".self::BEJEGYZES_PER_OLDAL;

   $e = mysql_query($sql,$kapcs);
   
   while ($st = mysql_fetch_assoc($e))
   {
      if (Is_moderator())
	  {
	     $this->Hozzaszolas_fejlec($kapcs, $st);

		 print("<div class=\"forummuvelet\">\n");		 
		 print("<a href=\"forum_t.php?kat_id=".$this->kat_id."&amp;oldal=".$this->oldal."&amp;bejegyz_id=".$st["bejegyz_id"]."&amp;muvelet=".($st["moderalt"]=="0"?"1":"0")."\">".($st["moderalt"]=="0"?"Tiltás":"Engedélyezés")."</a>\n");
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


function Megjelenites()
{
   if (Logged_in())
   {
      print("<a href=\"forum_rogz.php?kat_id=".$this->kat_id."\">Új bejegyzés létrehozása</a>\n");
   
      print("<hr />\n");
   }
   
   $this->Lapozo();

   $this->Megjelenites_oldal();   
   
   $this->Lapozo();
}


function Moderalas($bejegyz_id,$muvelet)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "update ".DB."_forum_bejegyzesek
       set moderalt = '".$muvelet."'
     where bejegyz_id = ".$bejegyz_id;
   
   mysql_query($sql,$kapcs);
   
   TDatabase::db_close($kapcs);
}


function Bejegyzes_rogzitese($bejegyzes)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "insert into ".DB."_forum_bejegyzesek
   (bejegyz_id,
    kat_id,
    datum,
    bejegyzes,
    moderalt,
    felh_id)
	
   values

   (null,
    ".$this->kat_id.",
    now(),
    '".Text_slashes($bejegyzes)."',
    '0',
    ".$_SESSION["vfelh_id"].")";
	
   mysql_query($sql,$kapcs);
   
   TDatabase::db_close($kapcs);
}


function Kategoria_es_bejegyzes_rogzitese($fokat_id,$kat_nev,$kat_leiras,$bejegyzes)
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "insert into ".DB."_forum_kat
   (kat_id,
    kat_nev,
    leiras,
    fokat_id,
    lezarva)
	
   values
   
   (null,
    '".Text_slashes($kat_nev)."',
    '".Text_slashes($kat_leiras)."',
    ".$fokat_id.",
    '0')";
	
   mysql_query($sql,$kapcs);
   
   $kat_id = mysql_insert_id($kapcs);
   
   TDatabase::db_close($kapcs);
   
   $this->kat_id = $kat_id;
   $this->oldal = 1;
   
   $this->Kat_nev();

   $this->Bejegyzes_rogzitese($bejegyzes);
}

}

?>
