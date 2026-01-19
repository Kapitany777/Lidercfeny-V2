<?php
class TInfoBox
{
    private $title;
    private $class;
    
    private $rows;

    public function __construct($title, $class)
    {
        $this->title = $title;
        $this->class = $class;
        $this->rows = array();
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getClass()
    {
        return $this->class;
    }

    public function setClass($class)
    {
        $this->class = $class;
    }

    public function AddRow($text)
    {
        array_push($this->rows, $text);
    }

    public function Render()
    {
        print("<div".($this->getClass()==""?"":" class=\"".$this->getClass()."\"").">\n");

        if ($this->getTitle()!="")
        {
            print("<h2>".$this->getTitle()."</h2>\n");
        }

        print("<ul>\n");

        foreach ($this->rows as $row)
        {
            print("<li>".$row."</li>\n");
        }

        print("</ul>\n");

        print("</div>\n");
    }
}

?>
