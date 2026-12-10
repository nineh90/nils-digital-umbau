<x-demo.tischlerei titel="Kontakt" seite="kontakt" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Kontaktseite einer erfundenen Tischlerei.">

    <section class="abschnitt">
        <div class="breite zweispaltig" style="align-items: start">
            <div>
                <h1>Kontakt</h1>
                <p>Erzählt uns kurz, was ihr vorhabt. Wir melden uns innerhalb von zwei Werktagen und vereinbaren einen Termin zum Aufmaß.</p>
                <p><strong>Tischlerei Eichholz</strong><br>Werkstraße 12<br>12345 Musterstadt</p>
                <p>Telefon 01234 567890<br>Mo – Fr 7 – 16 Uhr</p>
            </div>

            <form class="formular" aria-describedby="demo-formular">
                <label>Name <input type="text" name="name" autocomplete="off"></label>
                <label>E-Mail <input type="email" name="email" autocomplete="off"></label>
                <label>Worum geht es?
                    <select name="thema">
                        <option>Küche</option>
                        <option>Treppe oder Einbau</option>
                        <option>Reparatur</option>
                        <option>Etwas anderes</option>
                    </select>
                </label>
                <label>Nachricht <textarea name="nachricht" rows="5"></textarea></label>
                <button type="submit" class="knopf" disabled>Anfrage senden</button>
                <p id="demo-formular" class="leise">In der Demo wird nichts verschickt. Auf einer echten Seite kommt die Anfrage per E-Mail bei euch an.</p>
            </form>
        </div>
    </section>
</x-demo.tischlerei>
