<?php
session_start();

include_once("include/inc_database.php");
include_once("include/inc_text.php");

// Felh. nev, jelszo ellenorzese

$kapcs = TDatabase::db_connect();

$sql =
"select f.felh_id,
        f.felh_nev,
        f.email,
	f.nev,
	k.felh_kat_nev,
	k.moderator,
	k.cikk_elbiralas,
	k.hirek,
	k.link_elbiralas
   from ".DB."_felhasznalok f,
        ".DB."_felh_kat k
  where f.felh_kat_id = k.felh_kat_id
    and f.felh_nev = '".Text_slashes($_POST["felh_nev"])."'
    and f.jelszo ='".Text_slashes($_POST["jelszo"])."'";
	
$e = mysql_query($sql,$kapcs);

if (mysql_num_rows($e)==1)
{
   $_SESSION["vlog"] = "1";
   $_SESSION["vfelh_id"] = mysql_result($e,0,"felh_id");
   $_SESSION["vfelh_nev"] = mysql_result($e,0,"felh_nev");
   $_SESSION["vemail"] = mysql_result($e,0,"email");
   $_SESSION["vnev"] = mysql_result($e,0,"nev");
   $_SESSION["felh_kat_nev"] = mysql_result($e,0,"felh_kat_nev");
   $_SESSION["moderator"] = mysql_result($e,0,"moderator");
   $_SESSION["cikk_elbiralas"] = mysql_result($e,0,"cikk_elbiralas");
   $_SESSION["hirek"] = mysql_result($e,0,"hirek");
   $_SESSION["link_elbiralas"] = mysql_result($e,0,"link_elbiralas");

   // Belepes naplozasa
      
   $sql =
   "insert into ".DB."_logins
   (bejel_azon,
    datum,
    felh_nev)
	
    values
   (null,
    now(),
    '".$_SESSION["vfelh_nev"]."')";
	
   mysql_query($sql,$kapcs);
   
   // Utolso_bejel modositasa
   
   $sql =
   "update ".DB."_felhasznalok
       set utolso_bejel = now()
     where felh_id = ".$_SESSION["vfelh_id"];
	 
   mysql_query($sql,$kapcs);
}
else
{
   $_SESSION["vlog"] = "0";
}

TDatabase::db_close($kapcs);

if ($_SESSION["vlog"]=="0")
{
   header("Location: r_bejelentkezes_hiba.php");
   exit();
} 
else
{
   header("Location: r_muveletek.php");
   exit();
} 
?>
