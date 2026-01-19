<?php
include_once("config/config.php");

class TDatabase
{

    static function db_connect()
    {
        $kapcs = @mysql_connect(HOSTNEV, FELHASZNALO, JELSZO);

        if (!$kapcs)
        {
            die(mysql_error());
        }

        if (!mysql_select_db(ADATBAZIS, $kapcs))
        {
            die(mysql_error());
        }

        mysql_query("set names utf8");
        
        return $kapcs;
    }

    static function db_close($kapcs)
    {
        mysql_close($kapcs);
    }

}

?>
