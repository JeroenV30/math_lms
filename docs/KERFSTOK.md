# Uitvoering van het designplan

Fase 1 en 2 zijn uitgewerkt op `ontwerp-kerfstok` vanaf `f618b18`. De schetsen in `designrapport/ontwerp` zijn het visuele uitgangspunt.

## Fase 1

- [x] Koppel de vakken aan families en controleer de tekens en het contrast in beide thema’s.
- [x] Bouw de lokale lettertypen, het huismerk en de twee navigatieregels. Controleer toetsenbord, verborgen cursussen en alle vaknamen bij 320 t/m 1536 px.
- [x] Draai de build, PHP-tests, contentvalidatie, KaTeX en Chromium.

## Fase 2

- [x] Bereken de kaart uit de gezamenlijke tijdlijn en personen. Test periodegrenzen, lege vakken en links naar gebeurtenissen.
- [x] Bouw het vakoverzicht met de vier modulestanden. Controleer één en 42 modules en de telling bij oude bezoeken.
- [x] Bouw de lessenlijst, inhoudsopgave, oefeningen en feedback. Test navigatie op telefoonformaat en een antwoord met toetsenbord.
- [x] Herhaal de controles en vergelijk kaart, vak en les met de schetsen, ook voor Geschiedenis, WBSO en Kleur & kleding.

Na fase 2 volgt beoordeling in de app. De overige pagina’s en figuren wachten op die beoordeling.

## Controle op 31 december 2026

De build, 216 PHP-tests, 113 JavaScript-tests, 17 Python-tests, contentvalidatie en 42.030 formules zijn geslaagd. De Chromium-suite bevat 14 vaste tests. Een extra lokale controle legde 24 beelden vast voor vergelijking met het ontwerp. De controle gebruikte een aparte SQLite-database en nagebootste schermformaten.

Bekijk achtereenvolgens de kaart, Wiskunde en de les Hoeveelheid en tellen. Probeer ook de vakwisselaar, Naslag en het thema onder Meer. Vergelijk met Geschiedenis voor een vak zonder portretten, WBSO voor een toepassing en Kleur & kleding voor de route met één module.
