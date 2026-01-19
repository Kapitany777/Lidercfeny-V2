<?php
class Categories
{
    private $kat_tet_id;
    
    public function __construct($kat_tet_id = 0)
    {
        $this->kat_tet_id = $kat_tet_id;
    }
    
    function Render()
    {
       $kapcs = TDatabase::db_connect();

       $sql =
       "select t.kat_tet_id,
               k.bekuld_nev,
               t.kat_tet_nev
          from ".DB."_kategoriak k,
               ".DB."_kategoriak_tet t
         where k.kat_id = t.kat_id
         order by k.sorrend,
               t.sorrend";
       
       $e = mysql_query($sql, $kapcs);

       print("<select name=\"kat_tet_id\" class=\"input\">\n");

       while ($st = mysql_fetch_assoc($e))
       {
          print("<option value=\"" . $st["kat_tet_id"] . "\"" . ($st["kat_tet_id"] == $this->kat_tet_id ? " selected=\"selected\"" : "") . ">" . $st["bekuld_nev"] . " / " . $st["kat_tet_nev"] . "</option>\n");
       }

       print("</select>\n");

       TDatabase::db_close($kapcs);
    }
}
?>
