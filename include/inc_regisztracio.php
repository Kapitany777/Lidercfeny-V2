<?php
include_once("include/inc_database.php");
include_once("include/inc_text.php");

// Be van-e mar jelentkezve az adott felhasznalo
function Logged_in()
{
   return isset($_SESSION["vlog"]) && $_SESSION["vlog"]=="1";
}


// Moderator-e az adott felhasznalo
function Is_moderator()
{
   return isset($_SESSION["moderator"]) && $_SESSION["moderator"]=="1";
}


// Elbiralhat-e cikket
function Is_cikk_elbiralo()
{
   return isset($_SESSION["cikk_elbiralas"]) && $_SESSION["cikk_elbiralas"]=="1";
}


// Irhat-e uj hireket
function Is_hirszerkeszto()
{
   return isset($_SESSION["hirek"]) && $_SESSION["hirek"]=="1";
}


// Elbiralhat-e linkeket
function Is_link_elbiralo()
{
   return isset($_SESSION["link_elbiralas"]) && $_SESSION["link_elbiralas"]=="1";
}


function Regisztracio_ellenorzese()
{
   if (!isset($_POST["felh_nev"]) ||
       !isset($_POST["jelszo"]) ||
       !isset($_POST["email"]) ||
       !isset($_POST["nev"]) ||
       !isset($_POST["varos"]) ||
       !isset($_POST["honlap"]) ||
       strlen($_POST["felh_nev"]) < 1 ||
       strlen($_POST["jelszo"]) < 1 ||
       strlen($_POST["nev"]) < 1)
   {
      die("<p>Kérlek, töltsd ki a Felhasználói név, a Név és a Jelszó mezőket!</p>");
   }
}


function Regisztracio_rogzitese()
{
   $kapcs = TDatabase::db_connect();

   $sql =
   "select felh_nev
      from ".DB."_felhasznalok
     where felh_nev = '".Text_slashes($_POST["felh_nev"])."'";

   $e = mysql_query($sql,$kapcs);
   
   if (mysql_num_rows($e)!=0)

   {
      die("<p>Az adott felhasználói név már létezik!</p>");
   }

   if (strlen($_POST["honlap"])>0)
   {
      $honlap = $_POST["honlap"];
   
      if (substr($honlap,0,7)!="http://")
	  {
	     $honlap = "http://".$honlap;
	  }
   }
   else
   {
      $honlap = "";
   }
   
   $sql =
   "insert into ".DB."_felhasznalok
   (felh_id,
    felh_nev,
    jelszo,
    email,
    nev,
    varos,
    honlap,
    bemutatkozas,
    felh_kat_id,
    regisztralt,
    utolso_bejel)
 
   values

   (null,
    '".Text_slashes($_POST["felh_nev"])."',
    '".Text_slashes($_POST["jelszo"])."',
    '".Text_slashes($_POST["email"])."',
    '".Text_slashes($_POST["nev"])."',
    '".Text_slashes($_POST["varos"])."',
    '".Text_slashes($honlap)."',
    '".Text_slashes($_POST["bemutatkozas"])."',
    '1',
    now(),
    now())";

   if (mysql_query($sql,$kapcs))

    {
       print("<p>A regisztráció sikeresen befejeződött!</p>\n");
    }
 
   else

    {
       print("<p>A regisztráció során hiba történt!</p>\n");
    }

   TDatabase::db_close($kapcs);
}


function Regisztracio_modositasa()
{
   $kapcs = TDatabase::db_connect();

   $sql =
   "select felh_nev
      from ".DB."_felhasznalok
     where felh_id = ".$_SESSION["vfelh_id"]."
       and felh_nev = '".$_POST["felh_nev"]."'";

   $e = mysql_query($sql,$kapcs);

   if (mysql_num_rows($e)!=1)

   {
      print("<p>Az adott felhasználói név nem létezik!</p>\n");
   }

   else

   {
      if (strlen($_POST["honlap"])>0)
      {
         $honlap = $_POST["honlap"];
   
         if (substr($honlap,0,7)!="http://")
	 {
	    $honlap = "http://".$honlap;
	 }
      }
      else
      {
         $honlap = "";
      }

      $sql =
      "update ".DB."_felhasznalok
          set email = '".Text_slashes($_POST["email"])."',
              nev = '".Text_slashes($_POST["nev"])."',
              varos = '".Text_slashes($_POST["varos"])."',
              honlap = '".Text_slashes($honlap)."',
              bemutatkozas = '".Text_slashes($_POST["bemutatkozas"])."'";
		   
	  if (isset($_POST["jelszo"]) && strlen($_POST["jelszo"])>0)
	
 	  {
	     $sql.= ", jelszo = '".$_POST["jelszo"]."'";
	  }
	 
	  $sql.= "	   
       where felh_id = '".$_SESSION["vfelh_id"]."'";

      if (mysql_query($sql,$kapcs))

      {
         print("<p>A módosítás sikeresen befejeződött!</p>\n");
      }
 
      else

      {
         print("<p>A módosítás során hiba történt!</p>\n");
      }
   }
 
   TDatabase::db_close($kapcs);
}


function Bejelentkezo_form()
{
   if (Logged_in())

   {
      print("<div class=\"op\">\n");
      
      print("<h2>Kijelentkezés</h2>\n");
      
      print("<form action=\"r_kijelentkezes.php\" method=\"post\" id=\"formkijelentkezes\">\n");

      print("<input type=\"submit\" value=\"Kijelentkezés\" class=\"button\" />\n");

      print("</form>\n");
      
      print("</div>\n");
   }

   else

   {
      print("<div class=\"op\">\n");
      
      print("<h2>Bejelentkezés</h2>\n");
      
      print("<form action=\"r_bejelentkezes_ell.php\" method=\"post\" name=\"formbejelentkezes\" id=\"formbejelentkezes\" onsubmit=\"return Validate();\">\n");
            
      print("<span class=\"felirat\">Felhasználói név:</span><br />\n");
      print("<input type=\"text\" class=\"input\" name=\"felh_nev\" size=\"20\" maxlength=\"20\" /><br />\n");
      
      print("<span class=\"felirat\">Jelszó:</span><br />\n");
      print("<input type=\"password\" class=\"input\" name=\"jelszo\" size=\"20\" maxlength=\"20\" /><br />\n");
            
      print("<input type=\"submit\" value=\"Bejelentkezés\" class=\"button\" />\n");

      print("</form>\n");
      
      print("</div>\n");
      
      
      print("<div class=\"op\">\n");
      
      print("<h2>Regisztráció</h2>\n");
            
      print("<a href=\"r_regisztracio.php\">Regisztráció</a>\n");
      print("</div>\n");
   }
}


?>
