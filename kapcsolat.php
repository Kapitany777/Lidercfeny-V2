<?php
session_start();

include_once("include/inc_page.php");

$page = new Page(__FILE__,"Kapcsolat");
?>

<!DOCTYPE html>

<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Kapitány">

    <link rel="stylesheet" href="felulet/main.css" type="text/css">

    <?php $page->Title(); ?>
</head>

<body>

<div id="container">

<?php
$page->Heading();
$page->Menu();
?>

<div id="things">

<div id="operation">

<?php
$page->Operations();
?>

</div>

<div id="othercontent">

<?php
$page->OtherContents();
?>

</div>

<div id="content">
<?php $page->Header1(); ?>

    <h2>E-mail</h2>

    <p>
        Ha e-mailen keresztül szeretnéd felvenni velünk a kapcsolatot, akkor ezt a következő címen teheted meg: <a href="mailto:info@lidercfeny.hu">info@lidercfeny.hu</a>
    </p>

    <hr>

    <h2>Alkotások beküldése</h2>

    <p>
        Ha műveket szeretnél nekünk küldeni, akkor először regisztrálni kell. Ha a regisztráció megtörtént, be kell jelentkezni, majd a
        Műveletek pont alatt az Alkotás beküldése linkre kell kattintani. Ezen a felületen tudsz alkotásokat küldeni. Ha a művelet sikeres volt,
        akkor az oldal egyik adminisztrátora átnézi az írást, majd - ha a mű beleillik az oldal stílusába - engedélyezi a megjelenést.
        Erről külön értesítést nem fogsz kapni. A mű az engedélyezés után megjelenik a főoldalon és a megadott kategóriában is.
    </p>

    <hr>

    <h2>Facebook oldalunk</h2>

    <p>
        A Lidércfény Online Facebook csoportjának célja, hogy a Lidércfény szerkesztői
        tájékoztassák az érdeklődőket, tagokat a Lidércfénnyel kapcsolatos hírekről,
        eseményekről, napi frissítésekről.
        A csoport tagjai nyugodtan beküldhetnek a Lidércfény témájával kapcsolatos
        híreket, érdekességeket, pályázatokat, linkeket, stb.
        Örömmel fogadunk továbbá saját megjelenésről beküldött anyagokat, mint pl.:
        szereplés novellás-, verseskötetben; saját novelláskötet, verseskötet, regény megjelenése;
        saját könyvbemutató, dedikálás promótálása; saját festménykiállítás, fotókiállítás
        megnyitójára invitálás.
        Verseket, novellákat, esszéket, könyvismertetőket, filmajánlókat, egyéb irodalmi
        alkotásokat kizárólag a weboldalunkon (www.lidercfeny.hu), illetve a
        folyóiratunkban jelentetünk meg.
    </p>

    <p>
        A Lidércfény Facebook oldala: <a href="https://www.facebook.com/groups/118532728185994/" target="_blank">Lidércfény Online | Facebook</a>
    </p>

    <hr>

    <h2>Youtube csatornánk</h2>

    <p>
        A Lidércfény HQ Youtube csatornáját a következő címen éred el: <a href="https://www.youtube.com/user/LidercfenyHQ" target="_blank">https://www.youtube.com/user/LidercfenyHQ</a>
    </p>

    <hr>

    <h2>Discord szerverünk</h2>

    <p>
        Ha személyesen szeretnétek velünk vagy más alkotókkal társalogni, ajánljuk
        a Discord szerverünket.
        Beszélgessünk egy jót a ki nem hunyó tábortüzünk fényénél és melegénél irodalomról,
        filmekről meg bármi másról, ami épp az eszünkbe jut.
        Ha barátnak jelölitek egymást, akkor még privát beszélgetéseket is folytathattok!
        Hát nem fantasztikus? :-)
    </p>

    <p>
        Ezzel a le nem járó meghívóval tudtok belépni: <a href="https://discord.gg/FtGHMGp-G8c" target="_blank">https://discord.gg/FtGHMGp-G8c</a>
    </p>

    <hr>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>
</html>
