# Uitvoering van het designplan

De vier fasen zijn uitgewerkt op `ontwerp-kerfstok` vanaf `f618b18`. De schetsen in `designrapport/ontwerp` zijn het visuele uitgangspunt.

## Fase 1

- [x] Koppel de vakken aan families en controleer de tekens en het contrast in beide thema’s.
- [x] Bouw de lokale lettertypen, het huismerk en de twee navigatieregels. Controleer toetsenbord, verborgen cursussen en alle vaknamen bij 320 t/m 1536 px.
- [x] Draai de build, PHP-tests, contentvalidatie, KaTeX en Chromium.

## Fase 2

- [x] Bereken de kaart uit de gezamenlijke tijdlijn en personen. Test periodegrenzen, lege vakken en links naar gebeurtenissen.
- [x] Bouw het vakoverzicht met de vier modulestanden. Controleer één en 42 modules en de telling bij oude bezoeken.
- [x] Bouw de lessenlijst, inhoudsopgave, oefeningen en feedback. Test navigatie op telefoonformaat en een antwoord met toetsenbord.
- [x] Herhaal de controles en vergelijk kaart, vak en les met de schetsen, ook voor Geschiedenis, WBSO en Kleur & kleding.

## Fase 3

- [x] Richt Start, Toepassingen, Cursus, Module en de overige taakpagina’s in met dezelfde typografie en navigatie.
- [x] Gebruik dezelfde vraag en context bij de toets en de uitslag. Geef bij een onvoldoende voorrang aan openstaande fouten uit de module en anders aan de herkansing.
- [x] Groepeer oefenonderwerpen per cursusdeel en toon beheersing met tekst en een balk.
- [x] Maak begrippen, formules, personen, tijdlijnen en oefenonderwerpen doorzoekbaar. Laat de gezamenlijke tijdlijn één domein of een eigen selectie tonen.
- [x] Controleer de Nederlandse bediening, aanraakvlakken en filters op kleine schermen.

## Fase 4

- [x] Zet de basiskleuren van de SVG’s om met `python scripts/figure_palette.py --write`. Zonder argumenten valideert het script alle bestanden en rapporteert het eventuele resterende omzettingen.
- [x] Behoud betekenisvol blauw, bijvoorbeeld bij water, kleuraanduidingen of een legenda. Controleer de accentkleuren van widgets en werk de contentbrief en de contentgids bij.
- [x] Geef diagrammen in smalle kolommen een eigen schuifbaar vlak van minimaal 544 px. Houd de bijschriften op paginabreedte en behoud de vergroting. Laat in het donkere thema de extra rand weg.

## Controle na fase 1 en 2 op 31 december 2026

De build, 216 PHP-tests, 113 JavaScript-tests, 17 Python-tests, contentvalidatie en 42.030 formules zijn geslaagd. De Chromium-suite bevat 14 vaste tests. Een extra lokale controle legde 24 beelden vast voor vergelijking met het ontwerp. De controle gebruikte een aparte SQLite-database en nagebootste schermformaten.

Bekijk achtereenvolgens de kaart, Wiskunde en de les Hoeveelheid en tellen. Probeer ook de vakwisselaar, Naslag en het thema onder Meer. Vergelijk met Geschiedenis voor een vak zonder portretten, WBSO voor een toepassing en Kleur & kleding voor de route met één module.

## Controle na fase 3 en 4

De vergelijking met de oorspronkelijke 619 SVG’s toont uitsluitend vervangingen van de drie basiskleuren in 615 bestanden.
Chromium heeft alle 619 figuren geladen. De visuele steekproef omvatte 151 figuren, tien per vak en alle figuren van de kortere cursussen met minder dan tien tekeningen.
De vaste tests controleren nu ook de toetscontext, het opnieuw oefenen van fouten, de naslagfilters en het schuiven en vergroten van een figuur op een nagebootst aanraakscherm van 320 px.
