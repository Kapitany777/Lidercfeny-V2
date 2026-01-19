<?php

/**
 * A $_GET változók ellenőrzése és konvertálása
 *
 * @param string $name A GET változó neve
 * @return int|void A konvertált érték
 */
function Get_konvertalasa($name)
{
   if (!isset($_GET[$name]))
   {
      die("Hiányzó paraméter!");
   }
   else
   {
      return (integer)$_GET[$name];
   }
}

?>
