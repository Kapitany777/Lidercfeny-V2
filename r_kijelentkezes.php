<?php
session_start();

if (isset($_SESSION["vlog"]))

{
   unset($_SESSION["vlog"]);
   
   if (isset($_SESSION["vfelh_id"])) unset($_SESSION["vfelh_id"]);
   if (isset($_SESSION["vfelh_nev"])) unset($_SESSION["vfelh_nev"]);
   if (isset($_SESSION["vemail"])) unset($_SESSION["vemail"]);
   if (isset($_SESSION["vnev"])) unset($_SESSION["vnev"]);
   if (isset($_SESSION["felh_kat_nev"])) unset($_SESSION["felh_kat_nev"]);
   if (isset($_SESSION["moderator"])) unset($_SESSION["moderator"]);
   if (isset($_SESSION["cikk_elbiralas"])) unset($_SESSION["cikk_elbiralas"]);
   if (isset($_SESSION["hirek"])) unset($_SESSION["hirek"]);
   if (isset($_SESSION["link_elbiralas"])) unset($_SESSION["link_elbiralas"]);
}
 
header("Location: r_muveletek.php");
?>
