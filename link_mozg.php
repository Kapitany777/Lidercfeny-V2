<?php
include_once("include/inc_convert.php");
include_once("include/inc_database.php");

$link_id = Get_konvertalasa("link_id");

$kapcs = TDatabase::db_connect();

$sql =
"update ".DB."_link_linkek
    set talalatszam = talalatszam + 1
  where link_id = ".$link_id;

mysql_query($sql,$kapcs);

$sql =
"select link_url
   from ".DB."_link_linkek
  where link_id = ".$link_id;
  
$e = mysql_query($sql,$kapcs);
$link_url = mysql_result($e,0,"link_url");

TDatabase::db_close($kapcs);

header("Location: ".$link_url);
?>
