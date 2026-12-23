# Opdracht: afleiders van keuzevragen gelijkwaardig maken

Bij veel keuzevragen is het goede antwoord steeds het langste en daardoor te raden. Je herschrijft foute
alternatieven (afleiders), zodat lengte en stijl niets meer verraden. Lees alleen deze brief en de uitvoer van het script.

## Werkwijze

1. `python scripts/choice_balance.py list <domein> NN` toont per module de vragen waarbij het goede antwoord het langst is.
2. Schrijf een vervangbestand in je scratchmap: `{ "09-T01": { "oude foute tekst (exact)": "nieuwe foute tekst" } }`.
3. `python scripts/choice_balance.py apply <domein> <bestand>` past het toe. De feedback bij een fout alternatief verhuist mee.
4. `python scripts/choice_balance.py report <domein>`: in elke module is het goede antwoord bij hooguit 40% van de keuzevragen het langst; mik op 25–35%.

Wijzig de JSON-bestanden nooit rechtstreeks en verander nooit het goede antwoord, de vraag of een id.

## Eisen aan een afleider

- **Ondubbelzinnig fout** bij deze vraag, ook na de uitbreiding. Voeg nooit iets toe waardoor hij verdedigbaar of half waar wordt.
- **Geloofwaardig:** een echte misvatting of verwisseling, even concreet en in dezelfde zinsbouw als het goede antwoord.
- Verleng met inhoud (een foute reden, oorzaak, datering of gevolg), niet met vulwoorden. Vermijd weggevers als
  "altijd", "nooit", "uitsluitend" en "volstrekt", en grapjes.
- Pas per vraag meestal één of twee afleiders aan. Minstens één wordt ongeveer even lang als of iets langer dan het goede
  antwoord. Maak niet telkens dezelfde positie de langste.
- Behoud de misvatting van de oorspronkelijke afleider: de bestaande feedback erbij moet blijven kloppen.
- Verzin geen feiten die een lezer als waar kan onthouden, zoals nieuwe jaartallen, citaten of cijfers. Een fout alternatief mag een
  bekend feit wel verkeerd toepassen.
- Korte antwoorden (een naam, jaartal of begrip) laat je staan. Goed Nederlands, je-vorm, geen dubbele spaties.
