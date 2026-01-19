<?php
session_start();

include_once("include/inc_page.php");

$page = new Page(__FILE__,"Történetünk");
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

<p>
Ha meg szeretnénk ismertetni a Lidércfény oldal történetét olvasóinkkal, akkor vissza kell menni néhány évvel
a múltba. Kezdjük talán 1991 környékén. Ekkor találkoztak először azok az emberek egy helyi számítástechnikai klubban,
akik később létrehoztak néhány olyan dolgot, melyek a Lidércfény őseinek tekinthetők.
</p>

<p>
A klub eredetileg a nyolcvanas évek közepén indult, de ekkor még Commodore mikrogépekkel volt felszerelve. A kilencvenes
évek elején megjelentek az első PC-k (néhány XT és egy 12MHz-es AT), és a szakkört átvette a helyi Pollák Antal Műszaki
Szakközépiskola. Tartottak itt klubfoglalkozásokat, amire érdemes is volt bejárni, mivel a számtech tanárok rendszeresen tartottak
órákat gépkezelésből (DOS, Norton) és programozásból (Pascal, QBasic), valamint itt meg lehetett beszélni az egyéb számteches
problémákat is, meg vitadélutánokat tartani különböző témákról. Ekkor még bejártak felsőbbévesek és már végzett diákok, akik
vagy tanultak valami egyetemen vagy főiskolán, vagy dolgoztak valahol, s tőlük is sokat lehetett tanulni és hallani. Ebben az
időszakban jött össze egy baráti társaság, akiket főleg a számítástechnika és a programozás iránti érdeklődés kötött össze.
Ez a társaság nagyjából a következőkből állt (néhányukkal a Lidércfényen is találkozhatsz): Jimmy, Kapitány, Áron (alias Patkány),
Elmerik, Igi, Titusz.
</p>

<p>
Azután valami oknál fogva a tanárok elmaradoztak, a többiek is egyre ritkábban jöttek, a két legaktívabb tag, azaz Áron és Jimmy
szinte minden délutánt és hétvégét ott töltötték. Akkor lett az egésznek vége, mikor harmadikban úgy október körül ők is
otthagyták a klubot. Akkor a Pollák lemondott a klubról, s az IH még megtartotta valameddig a gépeket. Mielőtt eladták volna a
gépparkot, még volt egy próbálkozás néhány ember részéről, akik behordták a saját gépeiket is a meglévők mellé, de egy-két
hónap múlva már ők sem jártak oda. Mint kiderült, ezek a személyek a következők voltak: Bozó Balázs, Prievara Zsolt, akik híres
Amigások, s még könyvet is írtak, valamint Misku István.
</p>

<p>
Persze a szakkör megszűnte után sem hullott szét a társaság. 1995 elején Igi felvetette, hogy csinálni kellene egy saját
lemezújságot. A gondolatot tett követte, és Igi létrehozta a Nyúsz című újság programját. 1995. február elsején jelent meg
az első szám a Salamon Soft kiadásában, melyben még csak néhány cikk volt olvasható, de a lelkesedés ekkor még töretlen volt.
Ezután még négy szám jelent meg, majd - ki tudja, miért - abbahagytuk az újság készítését. Az utolsó kiadás (a hatos)
1996 júniusában jött ki.
</p>

<p>
Azután egy ideig semmi nem történt, mígnem 1997 januárjában Áron felvetette egy lemezújság ötletét. Bele is kezdtünk a
megvalósításába, majd február környékén felmerült az ötlet, hogy kellene egy klubot is csinálni, mert egyrészt hiányzik a
társaság, másrészt meg fel kellene itt pezsdíteni egy kicsit a számtecheseket. Csináltunk is két &quot;illegális&quot;
összejövetelt az IH-ban egy-egy diszkó alkalmával, de mivel úgy gondoltuk, hogy ez rontaná a későbbi &quot;legális&quot;
klub megalapítását, nem játszottuk meg többször. Némi hezitálás után április elején megkerestük az illetékes hölgyet a
témával kapcsolatban, s mivel már megbeszéltük és megterveztük, hogy hogyan is képzeljük ezt az egészet, előterjesztettük
az ötletünket. Kissé meglepődtünk, amikor szinte azonnal jóváhagyta a dolgot, hogy saját gépeinkkel, tagkártyás rendszerrel,
meg miegyébbel megy majd a dolog. Néhány kérdése volt csak, s már meg is beszéltük az első gyűlés időpontját, mely április 19.,
szombat lett.
</p>

<p>
Az alakuló gyűlésen összesen heten voltunk (Jimmy, Kapitány, Piteqsz, Áron, Totya, DrBubo, kojak), s megvitattuk, hogy tényleg
jó lesz-e, ahogy terveztük. Mindenki egyetértett abban, hogy egy jó dolog vette kezdetét. Következő lépésként
elgondolkodtunk azon, hogy mit is fogunk csinálni a klubon belül, magyarul mivel foglalkozunk majd. A lemezújság adott volt,
ezen kívül terveztünk programozásoktatást, angol oktatást, s még jó néhány dolgot. Mindezek után némi vita keretében kiötlöttük,
hogy mi legyen a klub neve. Ahhoz képest elég értelmes nevet sikerült kitalálni, hogy a javaslatok között ilyen is szerepelt,
mint &quot;Buszmegállórobbantgatók&quot;, meg egyéb ilyen nyalánkságok. Végülis a &quot;Ne0Primitive$ Számítástechnikai és
Programozói Klub&quot; mellett döntöttünk.
</p>
    
<p>
Az alakulógyűlés után volt még négy vagy öt gyűlés az IH-ban, de mivel meglehetős gondjaink voltak (nem nyitották ki az IH-t
szombatonként, és Piteqsz sem volt hajlandó beengedni), úgy döntöttünk, más megoldást keresünk, s Kapitányéknál gyűltünk
össze, minden szombat délután.
</p>

<p>
A rendszeres szentesi találkozókon kívül elmentünk néhány egyéb rendezvényre is, például megnéztük a
Computer Karácsonyt.
</p>
    
<div style="text-align: center;">
    <img src="images/tortenetunk/ck.jpg" alt="Találkozó 2004" width="633" height="446">
</div>

<p>
A Ne0Primitive$ klub fő tevékenysége a Ne0Lógia nevű lemezújság készítése volt. Ebből 8+1 számot adtunk ki kb. 3 év alatt.
Ezen lemezújság, akárcsak ez az Online Magazin is, leginkább irodalmi jellegű volt. Időközben kialakult egyfajta sajátos
világszemléletünk, mely leginkább a Ne0Primitív és a Kevésbé Értelmes Dolgok rovatokban nyilvánult meg. Másodrangú
tevékenységünk az elmélkedés, vitadélutánok / esték tartása volt. Beszélgettünk vallásról, történelemről, jövőről és mindenről,
ami épp érdekelt minket. Harmadik tevékenységi körünk a szerepjátszás volt. Ez még most is dívik időnként, már ha éppen ráérünk.
Negyedik, s egyben talán legsikeresebb tevékenységünk a zenélés volt. A Kg.S.T. nevű zenekar mindhárom koncertje nagy sikert
aratott. A klub tagjai nem feltétlenül számítástechnikával foglalkozó emberek voltak, hisz az úgy nem lett volna érdekes.
Volt köztünk, aki a keleti tudományokkal foglalkozott, volt, aki történésznek volt mondható, volt inkább irodalmár, s egyszerű
hétköznapi ember is.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/neologia2.png" alt="Neologia" width="640" height="480">
</div>
    
<p>
A klub története során voltak nagyon aktív és kevésbé aktív időszakok. Persze minden jónak vége szakad egyszer, és 2000
januárjában úgy döntöttünk, hogy - különböző okokból kifolyólag: időhiány, tagok elköltözése Szentesről stb. - nem folytatjuk
a klubtevékenységet, és nem adjuk ki többé a Neologiát. Talán érdekes lehet felsorolni, kik is fordultak meg az évek során
a klubban (néhányukkal itt, a Lidércfényen is találkozhatsz): Igi, Titusz, Feri, Natan (WhiteRaven), Jimmy, DrBubo, Patkány,
Csizma, kojak, Gergő, Rudy (Anonymus Chynewa), gBird, AnDroc, Ferenc, Dezső, Piteqsz, Sipi, Enci, Samuraj, Totya (Feri),
Ida, Elmerik, Mesterem, Kapitány, András, CJ, Janee, Tai, Éva, Misku Marci, Nagypál &quot;Gitár&quot; Róbert, Bozó Balázs,
Marietta.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/neoprimitives.png" alt="Neoprimitives" width="640" height="480">
</div>
    
<h2>Lidércfény - a kezdetek</h2>

<p>
Azért a Szentesen maradt tagok továbbra is találkozgattak. Szinte már a klub megszűnése pillanatában felvetődött, hogy
kár lenne veszni hagyni az évek során összegyűlt írásokat, s - haladva a korral - meg kellene ezeket jelentetni az
Interneten. Volt néhány próbálkozásunk statikus HTML oldalakkal, de egyik sem volt az igazi, így évekig nem történt
semmi érdemleges. Mígnem 2003-ban fel nem fedeztük a PHP+MySQL párosban rejlő lehetőségeket, amely megadta a technikai alapokat
az oldal létrehozásához. Nekiálltunk a kódolásnak, rajzolásnak és a cikkek javítgatásának, és így néhány nap alatt elkészült
a Lidércfény első, alfa verziója.
</p>

    <p>
        Az oldal legelső verzióját az Ultraweben helyeztük el, 2003 novemberében. Itt működött is egy ideig, de még inkább csak mi
        nézegettük és javítgattuk az oldalt (novemberben és decemberben összesen 495 találat volt, melynek nagy része a tesztelésből
        adódott). 2003 december elsején kaptunk egy e-mailt Tímár Ferenctől, aki a Szentesi Mozaikon meghirdetett, az UW-n működő
        Lidércfény technikai problémáiba ütközött. Abban az időszakban sajnos hol ment, hol nem ment az UW szervere. Ezért, s régi
        ismeretségünkre alapozva felajánlotta, hogy a Szentesinfo szerverén kaphatunk tárhelyet. Ezután úgy 2 hét múlva összeültünk,
        és megegyeztünk abban, hogy ha a technikai lehetőségeket meg tudjuk teremteni, átköltözhetünk. Ezzel kapcsolatban felvettük
        a kapcsolatot Papp Tiborral, a szerver rendszergazdájával, s az ő hathatós segítségével december végére tulajdonképpen gond
        nélkül sikerült áttelepíteni a Lidércfényt jelenlegi helyére. Így különösebb korlátok nélkül és reklámmentes felületen
        jelentethetjük meg írásainkat. Később, amikor már elérhető áron lehetett tárhelyet bérelni, áthelyeztük az oldal új,
        jelenleg is olvasható verzióját a <a href="https://hu.dotroll.com/" target="_blank">Dotroll</a> szerverére. A Szentesinfo
        oldalán ma már nem érhető el a régi oldal, technikai (biztonsági) okok miatt el kellett azt távolítani.
    </p>

    <h2>Lidércfény - a történet</h2>

    <p>
        A Lidércfény életével kapcsolatos hírek, beszámolók a <a href="alkotasok.php?kat_tet_id=32" target="_blank">Külvilág / Lidércfény</a> rovatban találhatók.
    </p>

<h3>2003</h3>

<p>
Az oldal cikkanyaga eredetileg a Neologiában megjelent írásokból eredt, de 2003 novembere óta jelentős fejlődésen mentünk
keresztül. Sok új, számunkra ismeretlen író jelentkezett. Felvettük a kapcsolatot az Amatőr Művészek Fórumával, ahonnan
Vox_humana és Jeep C.King gyakran küldtek részünkre írásokat. Megemlíteném még Celebornt és -senki-t, akik rendszeres
hozzászólásaikkal tették érdekesebbé az oldalt.
</p>

<h3>2004</h3>

<p>
Történetünk egyik kellemes eseménye volt a 2004. július 31-én Szentesen megtartott I. Lidércfény találkozó.
A helyi Ifjúsági és Művelődési Házban gyűltünk össze kilencen, és töltöttünk el együtt egy szórakoztató napot.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/talalkozo_2004.jpg" alt="Találkozó 2004" width="640" height="480">
</div>

<p>
2004 szeptemberében új tag csatlakozott hozzánk, mégpedig Vidoq. Az ő közreműködésével hoztuk létre a Lidércfény
chat-szobáját, melyet az irc.sote.hu címen lehetett egy ideig elérni, de sajnos ez a lehetőség most már nem működik.
</p>

<h3>2005</h3>

<p>
2005 áprilisának végén végre elkészült - részben legalábbis - a regisztráció lehetősége.
</p>

<p>
2005.07.23-án tartottuk meg Szentesen a II. Lidércfény találkozót.
A megjelentek listája a történeti hűség kedvéért:
tar_, András, Anonymus Chynewa, Jimmy Cartwright, Feri, WhiteRaven, Elmerik, Mithrillion, Kapitány, Samuraj, Livi és Ida.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/talalkozo_2005.jpg" alt="Találkozó 2005" width="500" height="364">
</div>

<p>
2005.08.15-én egy új fejlesztés indult útjára, mégpedig az Össznépi blog. Ez egy olyan lehetőség, amelybe
regisztrált felhasználóink írhatják le mindennapjaik történetét egy webnapló keretein belül. Ez a funkció ma már nem működik.
</p>

<p>
2005-ben hirdettük meg első pályázatunkat <em>Az én városom</em> címmel.
</p>

<h3>2006</h3>

<p>
2006.07.29-én tartottuk meg Szentesen a lassan már hagyománnyá váló III. Lidércfény találkozót.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/talalkozo_2006.jpg" alt="Találkozó 2005" width="500" height="375">
</div>

<h3>2007</h3>

<p>
Létrehoztuk a <a href="https://liderckek.lidercfeny.hu/" target="_blank">Lidérckék oldalát</a>, melyben egy
lidérces mocsárban élő lidércek élettörténetét meséljük el.
</p>

<p>
A 2007-es év talán legfontosabb eseménye az volt, amikor elkezdtük a Lidércfény AKF című újság készítését.
2007 januárja óta havonta jelenünk meg, az újság hónapról hónapra ingyenesen letölthető oldalunkról.
</p>

<p>
2007 június elején írtuk ki második pályázatunkat, melynek legfőbb kritériuma az volt, hogy a zombi, robot, traktor és béka
közül legalább az egyik szerepeljen benne. Vers és próza kategóriákban vártuk a műveket, azokon belül is komoly és humoros alkotásokat.
</p>


    <h3>2008</h3>

    <p>
        2008 novemberében 5 éves lett a Lidércfény Online Kulturális Magazin.
    </p>

<h3>2010</h3>

<p>
2010.04.06-án elkészült az új domainnevünk, így az oldalt ezentúl a www.lidercfeny.hu címen lehet elérni.
</p>

<p>
2010.08.13-án elkészült az új oldalunk, melyen lehetővé vált a művek feltöltése.
</p>

<p>
2010 végén hozzákezdtünk - külső írók bevonásával - egy novelláskötet összeállításának, mely
a <a href="https://www.zombiapokalipszis.hu/" target="_blank">Zombi-apokalipszis Simagöröngyösön</a> címet kapta.
</p>

<h3>2011</h3>

<p>
2011 februárjában ünnepi megemlékezést tartottunk Szentesen annak örömére, hogy megjelent a Lidércfény AKF ötvenedik száma.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/akf_50.jpg" alt="AKF megemlékezés" width="439" height="339">
</div>

<p>
2011.06.11-én éjszaka Szentesen részt vettünk a Fiatalok Éjszakája című programon, ahol a Lidércfényt
népszerűsítettük a helyiek körében.
</p>

<p>
2011-ben hirdettük meg hatodik pályázatunkat, mely a <em>Barlangi medvék, sámánok és hideg sör</em> címet kapta.
A pályázat eredményeit <a href="https://www.lidercfeny.hu/alkotas_megjelenitese.php?cikk_id=1296" target="_blank">ebben a cikkben</a>
olvashatod.
</p>

<h3>2012</h3>

<p>
    2012.02.12-én megjelent első elektronikus formátumú novelláskötetünk, a Zombi Apokalipszis; A kezdet: Simagöröngyös. A könyvről
    bővebb infót a következő címen találhatsz: <a href="https://www.zombiapokalipszis.hu/" target="_blank">www.zombiapokalipszis.hu</a>
</p>

<p style="text-align: center;">
    <img src="images/tortenetunk/zombi_borito_1.jpg" alt="Zombi Apokalipszis" width="225" height="320">
</p>

<p>
    2012.02.29-én elindítottuk a <a href="https://www.fantasybooks.hu/" target="_blank">Fantasy Books</a>
    oldalt, amelyen fantasy, sci-fi és horror könyvajánlókat teszünk közzé.
</p>

<p>
    2012.03.26-án könyvbemutatót tartottunk a szentesi könyvtárban Poszler György segítségével, melynek témája a Zombi apokalipszis volt.
</p>

<div style="text-align: center;">
    <img src="images/tortenetunk/zombi_konyvbemutato.jpg" alt="Könyvbemutató" width="500" height="375">
</div>


<p>
    2012.06.19-től a Zombi apokalipszis oldala elérhető a <a href="https://www.zombiapokalipszis.hu/" target="_blank">https://www.zombiapokalipszis.hu/</a> címen is.
</p>


<p>
    2012.06.19-én meghirdettük a <em>VII. Lidércfény pályázat, avagy 2012 – Posztapokalipszis most</em> című pályázatunkat. A pályázat eredményeit az
    <a href="alkotas_megjelenitese.php?cikk_id=2078" target="_blank">Eredményhirdetés: VII. Lidércfény pályázat, avagy 2012 – Posztapokalipszis most</a> című cikkben olvashatod,
    míg a nyertes pályaművekből készült Lidércfény AKF-et a <a href="alkotas_megjelenitese.php?cikk_id=2109" target="_blank">Megjelent az AKF Pályázati különszáma!</a> című cikkben
    találhatod meg.
</p>

<p>
    2012.12.21-én nem jött el a világvége...
</p>


<h3>2013</h3>

<p>
    2013.03.18-án meghirdettük a <em>VIII. Lidércfény pályázat, avagy Orkok és Coltok</em> című pályázatunkat. A pályázat eredményeit a
    <a href="alkotas_megjelenitese.php?cikk_id=2586" target="_blank">Eredményhirdetés: VIII. Lidércfény pályázat, avagy Orkok és Coltok</a> című cikkben olvashatod,
    míg a nyertes pályaművekből készült Lidércfény AKF-et a <a href="alkotas_megjelenitese.php?cikk_id=2628" target="_blank">Orkok és Coltok - AKF pályázati különszám</a> című cikkben
    találhatod meg.
</p>

    <p>
        2013 novemberében 10 éves lett a Lidércfény Online Kulturális Magazin.
    </p>

    <p style="text-align: center;">
        <img src="images/tortenetunk/cake_10.png" alt="10 éves a Lidércfény">
    </p>

    <h3>2018</h3>

    <p>
        2018 novemberében 15 éves lett a Lidércfény Online Kulturális Magazin.
    </p>

    <p style="text-align: center;">
        <img src="images/tortenetunk/cake_15.png" alt="15 éves a Lidércfény">
    </p>

</div>

</div>

<?php
$page->Footer();
?>

</div>

</body>

</html>
