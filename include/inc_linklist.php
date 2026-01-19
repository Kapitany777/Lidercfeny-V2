<?php
include_once("config/config.php");

include_once("include/inc_infobox.php");

class TLinkList extends TInfoBox
{
    public function __construct($title, $class)
    {
        parent::__construct($title, $class);
        
        $kapcs = TDatabase::db_connect();

        $sql =
        "select l.link_id,
                l.link_nev,
                l.link_url,
                l.talalatszam
           from ".DB."_link_linkek l
          where l.eletjel = '1'
          order by l.link_id desc
          limit 7";

        $e = mysql_query($sql,$kapcs);        

        while ($st = mysql_fetch_assoc($e))
        {
            $row = "<a href=\"link_mozg.php?link_id=".$st["link_id"]."\" target=\"_blank\" title=\"".$st["link_url"].": ".$st["talalatszam"]." katt \"> ".$st["link_nev"]."</a>";
            
            $this->AddRow($row);
        }

        TDatabase::db_close($kapcs);
    }
}

?>
