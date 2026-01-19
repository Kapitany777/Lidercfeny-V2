<?php
include_once("config/config.php");

include_once("include/inc_infobox.php");

class TBlogList extends TInfoBox
{
    public function __construct($title, $class)
    {
        parent::__construct($title, $class);
        
        $kapcs = TDatabase::db_connect();

        $sql =
        "select blog_nev,
                szerzo,
                post_cim,
                post_link
           from ".DB."_blogok
		  where eletjel = '1'
          order by idopont desc,
                blog_id";

        $e = mysql_query($sql,$kapcs);        

        while ($st = mysql_fetch_assoc($e))
        {
            $row = "<span class=\"blog_nev\">".$st["blog_nev"].":</span>";
            $row.= "<a href=\"".$st["post_link"]."\" target=\"_blank\" title=\"".$st["szerzo"]." blogja\"> ".$st["post_cim"]."</a>";
            
            $this->AddRow($row);
        }

        TDatabase::db_close($kapcs);
    }
}

?>
