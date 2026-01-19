<?php
include_once("include/inc_counter.php");

/**
 * Absztrakt osztály a Page osztályhoz
 */
abstract class AbstractPage
{
    // Tulajdonságok
    protected $page_name;
    protected $page_title;

    // Absztrakt függvények
    abstract function Title();
    abstract function Heading();
    abstract function Menu();
    abstract function Header1();
    abstract function Footer();

    // Megvalósított függványek

    // Konstruktor
    function __construct($page_name, $page_title)
    {
        TCounter::PageLoad($page_name);

        $this->page_name = $page_name;
        $this->page_title = $page_title;
    }


    // "Előző oldal" link
    function previousPage()
    {
        print("<p>\n");
        print("<a href=\"javascript:history.back();\">Előző oldal</a>");
        print("</p>\n");
    }
}

?>
