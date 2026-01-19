<?php
include_once("config/config.php");
include_once("include/inc_database.php");
include_once("include/inc_text.php");

class TUser
{
   public $felh_id;
   public $felh_nev;

function __construct($felh_id)
{
   $this->felh_id = (integer)$felh_id;
   
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select felh_nev
      from ".DB."_felhasznalok
     where felh_id = ".$this->felh_id;
	 
   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)==1)
   {
      $this->felh_nev = mysql_result($e,0,"felh_nev");
   }
   
   TDatabase::db_close($kapcs);
}


function Informations()
{
   $kapcs = TDatabase::db_connect();
   
   $sql =
   "select f.felh_nev,
           k.felh_kat_nev,
           f.email,
	   f.nev,
	   f.varos,
	   f.honlap,
	   f.bemutatkozas,
	   date_format(f.regisztralt,'%Y.%m.%d') regisztralt,
	   date_format(f.utolso_bejel,'%Y.%m.%d') utolso_bejel
      from ".DB."_felhasznalok f,
           ".DB."_felh_kat k
     where f.felh_kat_id = k.felh_kat_id
       and f.felh_id = ".$this->felh_id;
   
   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)==1)
   {
      $st = mysql_fetch_assoc($e);
	  
      print("<h1>".$st["felh_nev"]." bemutatkozása</h1>\n");
	  
      // Általános adatok
      print("<table width=\"80%\" border=\"0\">\n");

      print("<tr>\n");
      print("<td>Név:</td> <td>".$st["nev"]."</td>\n");
      print("</tr>\n");

      print("<tr>\n");
      print("<td>Rang:</td> <td>".$st["felh_kat_nev"]."</td>\n");
      print("</tr>\n");

      print("<tr>\n");
      print("<td>Város:</td>");
      print("<td>".(strlen($st["varos"])>0?$st["varos"]:"-")."</td>\n");
      print("</tr>\n");
	  
      print("<tr>\n");
      print("<td>E-mail cím:</td>");
      print("<td>".(strlen($st["email"])>0?"<a href=\"mailto:".$st["email"]."\">".$st["email"]."</a>":"-")."</td>\n");      
      print("</tr>\n");

      print("<tr>\n");
      print("<td>Honlap:</td>");
      print("<td>".(strlen($st["honlap"])>0?"<a href=\"".$st["honlap"]."\" target=\"_blank\">".$st["honlap"]."</a>":"-")."</td>\n");
      print("</tr>\n");

      print("<tr>\n");
      print("<td>Regisztrált:</td>");
      print("<td>".(strlen($st["regisztralt"])>0?$st["regisztralt"]:"?")."</td>\n");
      print("</tr>\n");

      print("<tr>\n");
      print("<td>Utoljára itt járt:</td>");
      print("<td>".(strlen($st["utolso_bejel"])>0?$st["utolso_bejel"]:"-")."</td>\n");
      print("</tr>\n");
	  
      print("</table>\n");
	  
      // A művekkel kapcsolatos statisztikák
      $sql =
      "select count(*) as db,
              sum(talalatszam) as olvasott
         from ".DB."_cikkek
        where felh_id = ".$this->felh_id."
          and eletjel = '1'";
	
      $e = mysql_query($sql,$kapcs);
   
      if (mysql_result($e,0,"db") > 0)
      {
         print("<p>\n");
         print("<a href=\"felhasznalo_lk.php?felh_id=".$this->felh_id."\">".$st["felh_nev"]." eddigi alkotásainak listája kategóriánként</a><br />\n");
         // print("<a href=\"felhasznalo_lh.php?felh_id=".$this->felh_id."\">".$st["felh_nev"]." eddigi alkotásainak listája a hozzászólások sorrendjében</a><br />\n");
         print("</p>\n");
	  
         print("<hr />\n");
      }

      print("<p>\n");
      
      if (mysql_result($e,0,"db") > 0)
      {
         print($st["felh_nev"] . " eddig " . mysql_result($e,0,"db")." művet alkotott,");
         print(" melyet összesen ".mysql_result($e,0,"olvasott")." alkalommal néztek meg a látogatók. ");

         // Az alkotásaira kapott hozzászólások száma
         $sql =
         "select count(*) as hszdb
            from ".DB."_hozzaszolasok h,
                 ".DB."_cikkek c
           where h.cikk_id = c.cikk_id
             and c.felh_id = ".$this->felh_id."
             and c.eletjel = '1'
             and h.moderalt = '0'";
	
         $e = mysql_query($sql,$kapcs);
         $hszdb = mysql_result($e,0,"hszdb");
	  
         print(($hszdb == 0 ? "Alkotásait sajnos még nem véleményezték." : "Alkotásaira összesen " . $hszdb . " hozzászólást kapott.") . "<br>\n");
      }


      // Az általa írt hozzászólások száma
      $sql =
      "select count(*) as hszdb
         from ".DB."_hozzaszolasok
	where felh_id = ".$this->felh_id."
	  and moderalt = '0'";
	  
      $e = mysql_query($sql,$kapcs);
      $hszdb = mysql_result($e,0,"hszdb");
	  
      if ($hszdb>0)
      {
         print("Eddig ".$hszdb." alkalommal véleményezte mások műveit.<br />\n");
      }
	  
	  
      // Fórumhozzászólások száma
      $sql =
      "select count(*) as hszdb
	 from ".DB."_forum_bejegyzesek
	where felh_id = ".$this->felh_id."
	  and moderalt = '0'";
	  
      $e = mysql_query($sql,$kapcs);
      $hszdb = mysql_result($e,0,"hszdb");
	  
      if ($hszdb > 0)
      {
	     print("Eddig ".$hszdb." alkalommal írt a <a href=\"forum.php\">fórumba</a>.<br />\n");
      }
	  
      print("</p>\n");
	  
      print("<hr />\n");
	  
      print("<p>\n");
      print(Text_decode($st["bemutatkozas"]."\n"));
      print("</p>\n");
   }
   
   TDatabase::db_close($kapcs);
}


function Articles_cat()
{
   $kapcs = TDatabase::db_connect();

   print("<h1>".$this->felh_nev." eddigi alkotásai kategóriánként</h1>\n");

   $sql =
   "select k.kat_id,
           k.kat_nev,
           c.cikk_id,
           c.cikk_cim,
           date_format(c.megjelent,'%Y.%m.%d') datum,
           c.talalatszam
      from ".DB."_cikkek c,
           ".DB."_kategoriak k,
           ".DB."_kategoriak_tet t
     where c.felh_id = ".$this->felh_id."
       and c.kat_tet_id = t.kat_tet_id
       and t.kat_id = k.kat_id
       and c.eletjel = '1'
     order by k.kat_nev,
           c.cikk_cim";

   $e = mysql_query($sql,$kapcs);

   $e_kat_id = "";
   $elso = true;

   while ($st = mysql_fetch_assoc($e))
   {
      if ($e_kat_id!=$st["kat_id"])
      {
         if (!$elso)	 
 	 {
	     print("</table>\n");
	     $elso = false;
	 }
	 
	 print("<h2 class=\"katfejlec\">".$st["kat_nev"]."</h2>\n");	 
         print("<table width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n");
	 
	 $e_kat_id = $st["kat_id"];
	 $elso = false; 	 
      }

      print("<tr onmouseover=\"this.style.backgroundColor='".COL_VEZETOSOR."'\" onmouseout=\"this.style.backgroundColor=''\">\n");

      $clink ="<td width=\"70%\">";
      $clink.="<a href=\"alkotas_megjelenitese.php?cikk_id=".$st["cikk_id"]."\"";
      $clink.=" title=\"".$st["cikk_cim"].": ".$st["talalatszam"]." katt\">";
      $clink.=$st["cikk_cim"]."</a>";

      $clink.="</td>";
	   
      print($clink."\n");   

      print("<td width=\"10%\">".$st["datum"]."</td>\n");

      $sqlh =
      "select count(*) as hszdb
         from ".DB."_hozzaszolasok
	where cikk_id = ".$st["cikk_id"]."
	  and moderalt = '0'";
	  
      $eh = mysql_query($sqlh,$kapcs);
      $hszdb = mysql_result($eh,0,"hszdb");
      
      if ($hszdb==0)
      {
         print("<td></td>\n");
      }
      else 
      {
         print("<td style=\"text-align: center\">");
	 print("<a href=\"hozzaszolasok.php?cikk_id=".$st["cikk_id"]."\">");
         print("<img src=\"felulet/hsz.gif\" border=\"0\" width=\"10\" height=\"10\" alt=\"H\" title=\"".$hszdb." hozzászólás\" />");
	 print("</a>");
	 print("</td>\n");
      }
   
      print("</tr>\n");
   }

   print("</table>");

   mysql_close($kapcs);
}


function Last_articles()
{
    
    if (!Logged_in())
       return;
    
    print("<h2>Utoljára olvasott művek</h2>\n");
    
    $kapcs = TDatabase::db_connect();
    
    $sql =
    "select distinct l.cikk_id,
            l.felh_id,
            l.felh_nev,
            l.cikk_cim,
            l.datum,
            l.talalatszam
       from
     (
     select f.cikk_id,
            c.felh_id,
            u.felh_nev,
            c.cikk_cim,
            date_format(c.megjelent,'%Y.%m.%d') datum,
	    c.talalatszam
      from ".DB."_cikkek_felh f,
           ".DB."_cikkek c,
           ".DB."_felhasznalok u
     where f.cikk_id = c.cikk_id
       and c.felh_id = u.felh_id
       and f.felh_id = ".$_SESSION["vfelh_id"]."
     order by olvasas_id desc) l
     limit 0,8";
    
    $e = mysql_query($sql);
    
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
    
    mysql_close($kapcs);
}

}

?>
