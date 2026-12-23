## Begrens de dienst

De fictieve bibliotheek De Linde wil eenvoudige vragen beantwoorden over de zaal, aanvangstijd en toegankelijkheid van eigen activiteiten. Het actuele activiteitenregister is de aangewezen bron. Vragen over deelname aan besloten activiteiten gaan naar de medewerkers. De bibliotheek kiest bewust voor bezoekersvragen in een vrije formulering en houdt een route naar het toegankelijke, doorzoekbare register open. Voor de ontwerpproef gebruik je verzonnen activiteiten en berichten. Je kunt de hele proef op papier doen.

Maak eerst een projectblad met een invoer, een uitvoer en een beoogd effect. Invoer is een vraag en eventueel een keuze van vestiging of datum. Uitvoer is een feitelijk antwoord met informatie uit het register, of een heldere verwijzing. Het beoogde effect is dat meer bezoekers op tijd op de juiste plek komen. Houd dat onderscheid vast. Hoeveel teksten het systeem opstelt is een technische maat, terwijl het effect voor bezoekers ook afhangt van hoeveel antwoorden kloppen en of een verwijzing bruikbaar is.

De opdrachtgever stelt voor de oefening drie eisen. Niemand mag automatisch een begintijd krijgen wanneer twee actieve regels over dezelfde activiteit elkaar tegenspreken. In elk kanaal mag hoogstens 10 % van de geteste verzoeken een verkeerde afhandeling krijgen. En ieder zelfstandig gegeven antwoord over een activiteit moet terug te voeren zijn op een aanwijsbare regel in het register. Een verkeerde afhandeling kan een fout antwoord zijn, maar ook een verwijzing naar een medewerker die de vraag niet kan behandelen. Als er geen bron beschikbaar is, beoordeel je de doorverwijzing met de vooraf geschreven dienstafspraken.

## Drie werkingsprincipes

**Variant A** laat bezoekers via datum en vestiging de tabel doorzoeken. Zodra één rij past, toont het systeem de vastgelegde tijd en zaal. Bij twee mogelijke resultaten legt het de keuze aan de bezoeker voor als zij verschillende activiteiten betreffen. Bij een echt conflict zwijgt het over de tijd en geeft het een verwijzing. Het systeem heeft weinig vrije invoer nodig. Bezoekers moeten wel bedenken onder welke datum of locatie ze moeten zoeken.

**Variant B** gebruikt een taalmodel om uit een korte vraag een vermoedelijke datum en activiteit te halen. Het antwoordscherm haalt tijd en zaal rechtstreeks uit de gevonden rij. Bij onvoldoende informatie vraagt het scherm één verduidelijking. Een medewerker behandelt de gevallen waarin geen eenduidige rij past. Woorden die bij meer activiteiten horen kunnen een verkeerd zoekresultaat geven. Dat risico kun je gericht meten, ook als het antwoord zelf uit de tabel komt.

**Variant C** stelt een vrij concept op met een of meer gevonden regels als context. Een medewerker ziet de concepttekst met bronverwijzingen en beslist wat wordt verstuurd. De medewerker kan een samengestelde vraag over twee bezoeken beter beantwoorden dan een interface met één datumveld. De variant vraagt capaciteit om ieder antwoord tijdig te lezen. Probeer ook te meten hoeveel fouten de controleur opmerkt als hij meerdere soortgelijke concepten na elkaar beoordeelt.

## Doe een eerste proef

Maak twee groepen van twintig fictieve verzoeken. De eerste groep stelt vragen met woorden uit het register. De tweede omschrijft vergelijkbare activiteiten in eigen woorden. Geef ieder verzoek vooraf een juiste reactie of een acceptabele doorverwijzing. Voeg een invoer met een dubbelzinnige naam toe, een activiteit waar geen tijd bij staat en een conflict met twee verschillende tijden. Ken ieder geval maar één keer toe aan de steekproef. Noteer afzonderlijk of de reactie feitelijk klopt en of de afhandeling volgens afspraak verliep.

Je kunt de varianten met een collega naspelen. De collega ontvangt per ronde alleen de informatie die volgens het ontwerp beschikbaar is. Laat een andere lezer de antwoorden vergelijken met je vooraf vastgelegde referentie. Voor werkelijke antwoorden van een toepassing meet je later ook de duur van het proces. Voor de papieren proef kun je realistische tijdschattingen voor medewerkers overschrijven uit de casus en vermelden dat je een simulatie hebt uitgevoerd.

:::example Vergelijk systemen na het toetsen van eisen
Stel dat A nul fouten maakt op twintig vragen in het eerste kanaal en vier fouten op twintig in het tweede. B maakt er twee in beide kanalen. C maakt één fout in elk kanaal. B en C slagen in deze proef ook voor de conflicteisen en broncontrole.

In A is het foutaandeel in het tweede kanaal 4 / 20 = 20 %. Die variant valt af als de kanaaleis voor deze proef geldt. Voor B is 2 / 20 = 10 %, precies op de grens. Voor C is 1 / 20 = 5 %. B is sneller voor de bezoekers uit de proef. C wordt hoger beoordeeld voor begeleiding bij samengestelde vragen.

Verdeel vijf gewichtspunten over snelheid en begeleiding. Geef snelheid een gewicht van 3 en begeleiding een gewicht van 2. B krijgt respectievelijk scores 4 en 2 op een schaal van 1 tot 5. C krijgt 2 en 5. Dat geeft 3 × 4 + 2 × 2 = 16 punten voor B en 3 × 2 + 2 × 5 = 16 punten voor C. De gelijke stand maakt duidelijk welke belangentegenstelling de cijfers alleen niet oplossen. De zwakke marge bij B vormt een concrete reden om meer eigen formuleringen te testen. Een extra fout in een groep van twintig zou de uitslag al naar 15 % verschuiven.
:::

{{ exercises: 18-030, 18-031, 18-032 }}

## Probeer een wijziging te weerleggen

Verander in jouw proef bij één activiteit alleen de datum. Als het systeem toch het oude antwoord geeft, kun je onderzoeken of de bron nog verkeerd is of dat een eerdere versie is opgehaald. Controleer ook een query waarvan de woorden sterk op een niet-verwante activiteit lijken. Bedenk vooraf welk resultaat het systeem mag tonen en wie een afwijking in ontvangst neemt. Herhaal de proef wanneer de bron, routering of modelinstelling verandert.

:::challenge De tijd verschuift
Direct voor een activiteit wordt één registerregel bijgewerkt. Een andere versie van het programma blijft voorlopig online. De uiterste aanvaardbare foutkans per kanaal blijft die uit je ontwerp. Maak een testblad met minstens vier voorbeelden waarin je verwachtingen over datum, bronconflict of taalgebruik één voor één beproeft. Beschrijf welke bronregel voorrang heeft, wie over het conflict beslist en hoe je bezoekers tot die beslissing helpt. Simuleer ook een drukke middag waarin een medewerker geen vrije controletijd meer heeft.

Kies daarna één ontwerp en noteer op je projectblad een meetbare voorwaarde waaronder je het beperkt uitrolt. Schrijf erbij op welk resultaat je het besluit herziet. Een werkbaar antwoord legt een verband tussen de test, de last voor bezoekers en de bevoegdheid van de medewerker.
:::

{{ exercises: 18-033, 18-034, 18-035 }}
