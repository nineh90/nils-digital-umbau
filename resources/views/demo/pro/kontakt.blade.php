<x-demo.praxis titel="Kontakt" seite="kontakt" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Kontaktseite einer erfundenen Hausarztpraxis.">

    <section class="abschnitt">
        <div class="breite zweispaltig" style="align-items: start">
            <div>
                <h1>Kontakt &amp; Anfahrt</h1>
                <p><strong>Hausarztpraxis am Stadtpark</strong><br>Parkallee 7<br>12345 Musterstadt</p>
                <p>Telefon 01234 567890</p>
                <p class="praxis-hinweis">Bitte keine Gesundheitsdaten über das Formular schicken. Für alles Medizinische rufen Sie uns an.</p>
                <p><a href="#" class="knopf" aria-disabled="true">Termin online buchen</a> <x-demo.extra /></p>
            </div>

            <form class="formular" aria-describedby="demo-formular">
                <label>Name <input type="text" name="name" autocomplete="off"></label>
                <label>E-Mail <input type="email" name="email" autocomplete="off"></label>
                <label>Anliegen
                    <select name="anliegen">
                        <option>Allgemeine Frage</option>
                        <option>Neue Patientin / neuer Patient</option>
                        <option>Bescheinigung</option>
                    </select>
                </label>
                <label>Nachricht <textarea name="nachricht" rows="5"></textarea></label>
                <button type="submit" class="knopf" disabled>Nachricht senden</button>
                <p id="demo-formular" class="leise">In der Demo wird nichts verschickt.</p>
            </form>
        </div>
    </section>
</x-demo.praxis>
