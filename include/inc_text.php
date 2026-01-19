<?php
// A hozzaszolasok szoveget atalakito fuggveny

function Text_decode($text)
{
   $mit = array(
   "[h1]",
   "[/h1]",   
   "[h2]",
   "[/h2]",
   "[b]",
   "[/b]",
   "[i]",
   "[/i]",
   "[u]",
   "[/u]",
   "[q]",
   "[/q]",
   "[pre]",
   "[/pre]",
   "[big]",
   "[/big]",
   "[small]",
   "[/small]",
   "[tab]",
   "[/tab]",
   "[hr]",
   "[#link=",
   "#]",
   "[/link]",
   "[#image=",
   "[#bookimage=",
   "#/]",
   ":-)",
   ":)",
   ":D",
   ":-D",
   ":-(",
   ":(",
   ":-o",
   ":o",
   ":shock:",
   ":?",
   ":-?",
   "8-)",
   "8)",
   ":lol:",
   ":-x",
   ":x",
   ":-P",
   ":P",
   ":roll:",
   ";-)",
   ";)",
   ":-|",
   ":|",
   "&amp;#8217;",
   "&amp;#8222;",
   "&amp;#8221;",
   "&amp;#8211;",
   "&amp;#8230;",
   "\r\n",
   "\r",
   "\n");
   
   $mire = array(
   "<h1>",
   "</h1>",
   "<h2>",
   "</h2>",
   "<strong>",
   "</strong>",
   "<em>",
   "</em>",
   "<u>",
   "</u>",
   "<q>",
   "</q>",
   "<pre>",
   "</pre>",
   "<big>",
   "</big>",
   "<small>",
   "</small>",
   "<span style=\"padding-left: 20px\">",
   "</span>",
   "<hr />",
   "<a class=\"contentlink\" href=\"",
   "\" target=\"_blank\">",
   "</a>",
   "<img src=\"",
   "<img class=\"bookimage\" src=\"",
   "\" />",
   "<img src=\"felulet/smiley/icon_smile.gif\" alt=\":-)\" />",
   "<img src=\"felulet/smiley/icon_smile.gif\" alt=\":-)\" />",
   "<img src=\"felulet/smiley/icon_biggrin.gif\" alt=\":D\" />",
   "<img src=\"felulet/smiley/icon_biggrin.gif\" alt=\":-D\" />",
   "<img src=\"felulet/smiley/icon_sad.gif\" alt=\":-(\" />",
   "<img src=\"felulet/smiley/icon_sad.gif\" alt=\":(\" />",
   "<img src=\"felulet/smiley/icon_surprised.gif\" alt=\":-o\" />",
   "<img src=\"felulet/smiley/icon_surprised.gif\" alt=\":o\" />",
   "<img src=\"felulet/smiley/icon_eek.gif\" alt=\":shock:\" />",
   "<img src=\"felulet/smiley/icon_confused.gif\" alt=\":?\" />",
   "<img src=\"felulet/smiley/icon_confused.gif\" alt=\":-?\" />",
   "<img src=\"felulet/smiley/icon_cool.gif\" alt=\"8-)\" />",
   "<img src=\"felulet/smiley/icon_cool.gif\" alt=\"8)\" />",
   "<img src=\"felulet/smiley/icon_lol.gif\" alt=\":lol:\" />",
   "<img src=\"felulet/smiley/icon_mad.gif\" alt=\":-x\" />",
   "<img src=\"felulet/smiley/icon_mad.gif\" alt=\":x\" />",
   "<img src=\"felulet/smiley/icon_razz.gif\" alt=\":-P\" />",
   "<img src=\"felulet/smiley/icon_razz.gif\" alt=\":P\" />",
   "<img src=\"felulet/smiley/icon_rolleyes.gif\" alt=\":roll:\" />",
   "<img src=\"felulet/smiley/icon_wink.gif\" alt=\";-)\" />",
   "<img src=\"felulet/smiley/icon_wink.gif\" alt=\";)\" />",
   "<img src=\"felulet/smiley/icon_neutral.gif\" alt=\":-|\" />",
   "<img src=\"felulet/smiley/icon_neutral.gif\" alt=\":|\" />",
   "&acute;",
   "&quot;",
   "&quot;",
   "-",
   "...",
   "<br>",
   "<br>",
   "<br>");

   // A cseretömbbe be van építve az "nl2br" funkcionalitása is
   return str_replace($mit, $mire, $text);
}


function String_nagybetu($s)
{
  $mit = array(
  "Á",
  "É",
  "Í",
  "Ó",
  "Ö",
  "Ő",
  "Ú",
  "Ü",
  "Ű");
  
  $mire = array(
  "A",
  "E",
  "I",
  "O",
  "O",
  "O",
  "U",
  "U",
  "U");
  
  return str_replace($mit,$mire,strtoupper($s));
}


function Text_slashes($text)
{
   if (get_magic_quotes_gpc())
   {
      $str = htmlspecialchars($text);
   }
   else
   {
      $str = addslashes(htmlspecialchars($text));
   }

   return $str;
}
 
?>
