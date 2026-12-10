{{--
    Demo Onepager: Café Lindenblüte (NID-85).

    Eine Seite, alles darauf: wer, was, wann, wo. Die Navigation springt nur
    zu Abschnitten derselben Seite – genau das ist der Unterschied zum
    Standard-Paket.
--}}

<x-layouts.demo titel="Café Lindenblüte" thema="demo-cafe" :leistung="$leistung"
    beschreibung="Demo-Onepager von Nils-Digital: ein erfundenes Café mit Karte, Öffnungszeiten und Anfahrt auf einer Seite.">

    <header class="kopf">
        <div class="breite kopf__innen">
            <a href="#inhalt" class="kopf__marke">Café Lindenblüte</a>
            <nav class="kopf__nav" aria-label="Abschnitte">
                <ul>
                    <li><a href="#karte">Karte</a></li>
                    <li><a href="#ueber-uns">Über uns</a></li>
                    <li><a href="#besuch">Besuch</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="inhalt">
        <section class="cafe-held">
            <img src="/medien/demo/cafe-innen.jpg" alt="Gastraum des Cafés mit Holztischen, Pflanzen und Kuchentheke im Morgenlicht" width="1600" height="900">
            <div class="breite cafe-held__text">
                <h1>Kaffee, Kuchen &amp; Zeit</h1>
                <p>Das kleine Café am Marktplatz von Musterstadt. Jeden Morgen frisch gebacken, jeden Tag mit Zeit für ein zweites Stück.</p>
                <a href="#besuch" class="knopf">Öffnungszeiten &amp; Anfahrt</a>
            </div>
        </section>

        <section id="karte" class="abschnitt">
            <div class="breite zweispaltig">
                <div>
                    <h2>Unsere Karte</h2>
                    <p class="leise">Eine kleine Auswahl – alles Weitere steht an der Tafel.</p>

                    <h3>Kaffee</h3>
                    <ul class="karte-speisen">
                        <li><span>Espresso</span><span>2,40 €</span></li>
                        <li><span>Cappuccino</span><span>3,40 €</span></li>
                        <li><span>Milchkaffee</span><span>3,80 €</span></li>
                        <li><span>Hausgemachte Limonade</span><span>3,90 €</span></li>
                    </ul>

                    <h3 style="margin-top: 1.5rem">Kuchen &amp; Frühstück</h3>
                    <ul class="karte-speisen">
                        <li><span>Pflaumenkuchen mit Sahne</span><span>3,90 €</span></li>
                        <li><span>Käsekuchen nach Omas Rezept</span><span>3,90 €</span></li>
                        <li><span>Frühstück „Lindenblüte“</span><span>11,50 €</span></li>
                    </ul>

                    <p style="margin-top: 1.5rem">
                        <a href="#karte" class="knopf knopf--hell" aria-disabled="true">Online vorbestellen</a>
                        <x-demo.extra />
                    </p>
                </div>
                <img src="/medien/demo/cafe-kuchen.jpg" alt="Cappuccino mit Milchschaum-Blatt neben einem Stück Pflaumenkuchen" width="1600" height="1067" loading="lazy" class="karte">
            </div>
        </section>

        <section id="ueber-uns" class="abschnitt abschnitt--abgesetzt">
            <div class="breite zweispaltig">
                <img src="/medien/demo/cafe-terrasse.jpg" alt="Terrasse des Cafés mit Bistrostühlen und Blumen auf dem Marktplatz" width="1600" height="1067" loading="lazy" class="karte">
                <div>
                    <h2>Seit 2009 am Markt</h2>
                    <p>Was als Kaffeebar mit drei Tischen anfing, ist heute ein Treffpunkt für die halbe Stadt. Die Kuchen backen wir selbst, die Bohnen kommen von einer kleinen Rösterei aus der Region.</p>
                    <p>Bei Sonne stehen die Stühle draußen auf dem Platz – und wer sich mit einem Buch in die Ecke setzt, darf das auch den ganzen Nachmittag.</p>
                </div>
            </div>
        </section>

        <section id="besuch" class="abschnitt">
            <div class="breite raster">
                <div>
                    <h2>Öffnungszeiten</h2>
                    <dl class="zeiten">
                        <dt>Di – Fr</dt><dd>8 – 18 Uhr</dd>
                        <dt>Sa</dt><dd>8 – 17 Uhr</dd>
                        <dt>So</dt><dd>10 – 17 Uhr</dd>
                        <dt>Mo</dt><dd>Ruhetag</dd>
                    </dl>
                </div>
                <div>
                    <h2>So findet ihr uns</h2>
                    <p>Café Lindenblüte<br>Marktplatz 3<br>12345 Musterstadt</p>
                    <p>Telefon 01234 567890</p>
                    <p class="leise">Auf einer echten Seite stünde hier eine Karte – ohne Cookies erst auf Klick geladen.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="fuss">
        <div class="breite">
            <p>Café Lindenblüte · Marktplatz 3 · 12345 Musterstadt</p>
            <p class="leise" style="color: inherit; opacity: .7">Impressum · Datenschutz – auf einer echten Seite verlinkt, hier ausgelassen.</p>
        </div>
    </footer>
</x-layouts.demo>
