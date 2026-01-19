<?php

class Menu
{
    private $id;
    private $menus;
    private $links;

    function __construct($id)
    {
        $this->id = $id;
        $this->menus = array();
        $this->links = array();
    }

    function Add($menu, $link)
    {
        array_push($this->menus, $menu);
        array_push($this->links, $link);
    }

    function Render()
    {
        print("<div id=\"" . $this->id . "\">\n");

        print("<ul>\n");

        for ($i = 0; $i < count($this->menus) && $i < count($this->links); $i++)
        {
            print("<li><a href=\"" . $this->links[$i] . "\">" . $this->menus[$i] . "</a></li>\n");
        }

        print("</ul>\n");

        print("</div>\n");
    }
}

?>
