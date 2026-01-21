<?php
include_once "include/inc_database.php";
include_once "include/inc_text.php";

include_once "pdo/Database.php";

class TCounter
{
    // Log a new visitor
    static function NewVisitor()
    {
        $db = new Database();

        $sql =
            "update lf_talalatok
                set talalatszam = talalatszam + 1,
    	            m_dat = now()
              where honap = date_format(current_date, '%Y.%m')";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        if ($stmt->rowCount() == 0)
        {
            $sql =
                "insert into lf_talalatok
                (honap,
                 talalatszam,
                 m_dat)
             
                values
             
                (date_format(current_date, '%Y.%m'),
                 1,
                 now())";

            $stmt = $db->prepare($sql);
            $stmt->execute();
        }
    }


// Latogato adatainak naplozasa

    static function LogVisitor()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
            "insert into " . DB . "_latogatok
   (datum,
    bongeszo,
    ip_cim,
    ip_nev)
   
    values
   
    (now(),
     '" . Text_slashes($_SERVER["HTTP_USER_AGENT"]) . "',
     '" . Text_slashes($_SERVER["REMOTE_ADDR"]) . "',
     '" . gethostbyaddr($_SERVER["REMOTE_ADDR"]) . "')";

        mysql_query($sql, $kapcs);

        TDatabase::db_close($kapcs);
    }


// Oldalletoltes naplozasa

    static function PageLoad($page_name)
    {
        $kapcs = TDatabase::db_connect();

        $sql =
            "update " . DB . "_oldalletoltes
       set letoltes = letoltes + 1,
	   m_dat = now()
     where oldal_nev = '" . $page_name . "'";

        mysql_query($sql, $kapcs);

        if (mysql_affected_rows($kapcs) == 0)
        {
            $sql =
                "insert into " . DB . "_oldalletoltes
      (oldal_nev,
       letoltes,
       m_dat)
	   
      values
	  
      ('" . $page_name . "',
       1,
       now())";

            mysql_query($sql, $kapcs);
        }

        TDatabase::db_close($kapcs);
    }


// Latogatok szamanak meghatarozasa
    static function GetVisitors()
    {
        $kapcs = TDatabase::db_connect();

        $sql =
            "select sum(talalatszam) as talalatszam
      from " . DB . "_talalatok";

        $e = mysql_query($sql, $kapcs);

        $talalatszam = mysql_result($e, 0, "talalatszam");

        TDatabase::db_close($kapcs);

        return $talalatszam;
    }


}

?>
