## Een signaal draagt een afspraak

De postzegel uit 1944 toont draden tussen palen. De demonstratie die hij herdenkt biedt een manier om een communicatiesysteem te ontleden. Iemand kiest de inhoud, een zender kiest een passend signaal, het kanaal draagt het signaal over en de ontvanger probeert de bedoelde tekens te herkennen. De afspraken over grenzen, volgorde en reacties vormen samen met het gegevensformaat een protocol. Er kan alleen van overeenkomst sprake zijn wanneer twee deelnemers aan een waarneembaar signaal dezelfde betekenis geven en in vooraf beschreven gevallen een passende reactie kiezen.

Bij een technisch probleem helpt het om eerst te zeggen wie een fout kan waarnemen en waarop die waarneming berust. Een ontvanger ziet bijvoorbeeld een controle die afwijkt, terwijl de zender alleen merkt dat een antwoord niet binnen de verwachte tijd komt. Een verzender die al antwoord kreeg voor een bepaald nummer mag de uitkomst van een tweede nummer daar niet uit afleiden. Die redenering geldt ook buiten een netwerk. De afgifte van een pakbon, het in ontvangst nemen van het pakket en de inschrijving in een register zijn verschillende gebeurtenissen, vaak op verschillende plaatsen.

## Waar gaan de bytes en seconden heen?

Splits een berekening eerst in afzonderlijke bijdragen. De verzendtijd is de tijd die de zender nodig heeft om alle bits op de verbinding te zetten. De looptijd is de reistijd van het signaal van de ene kant naar de andere. Bij een aanvraag met antwoord passeren beide signalen ieder een afstand en worden beide reeksen bits uitgezonden. Voeg verwerking en wachtrijtijd toe voor zover ze in de casus gegeven zijn. Vermeld bij het vergelijken van ontwerpen welk beginpunt, eindpunt en verkeersaanbod je hebt aangenomen.

| Vraag | Model | Aannames |
|---|---|---|
| Hoeveel bits worden uitgezonden? | Acht bits per byte | Lengte bevat ook de meegestuurde velden. |
| Hoe lang duurt het uitzenden? | $t_{\text{v}}=L/R$ | $L$ in bit en $R$ in bit/s. |
| Hoe lang reist het signaal? | $t_{\text{l}}=d/v$ | $d$ in m en $v$ in m/s. |
| Hoeveel pakketten zijn nodig? | $M/P$ naar boven afronden | $P$ is de maximale lading per pakket. |
| Hoeveel bytes gaan mee? | $B=M+nH$ | $n$ pakketten met telkens $H$ byte header, zonder opvulling. |
| Welk deel is nuttig voor de inhoud? | $M/B$ | Vermenigvuldig de breuk met 100% voor rapportage in procenten. |

Verschuift een uitkomst onverwacht, kijk dan of er in het ontwerp iets is dat op vaste grootte wordt betaald of sprongsgewijs verandert. Een extra byte inhoud kan bijvoorbeeld een nieuw pakket vereisen, en daarmee dezelfde header toevoegen die ook een vol pakket gebruikt. Bij nog een pakket in een wachtrij stijgt de tijd bij de uitgang met de beurt die eraan voorafgaat. Eenheden geven je een eerste controle. Een voorraad van bits gedeeld door een stroom van bits per seconde geeft seconden, terwijl een verhouding van twee vergelijkbare lengtes een dimensieloos aandeel geeft.

## Van etappe naar bestemming

Pakketschakeling verdeelt berichten in delen die beurtelings een verbinding kunnen gebruiken. Een tussenstation kijkt naar beslisinformatie en kiest een uitgang volgens zijn afspraken. Het benodigde adres hangt af van de taak: een adres van een buur bepaalt de volgende afgifte, een netwerkadres duidt de bestemming aan en een dienstnummer helpt de bestemming bij de verdere verdeling. Inkapseling houdt de informatie voor die taken bij elkaar zonder dat elke deelnemer alle velden hoeft te lezen. Volgnummers en berichtkenmerken helpen de ontvanger stukken in de juiste volgorde te brengen of een herhaling te herkennen.

De historische voorbeelden maken zichtbaar welke verschillen een ontwerper aan de randen van het systeem opvangt. Een Chinees telegraafcodeboek maakte eigen tekst overdraagbaar via een lijn die cijfers kon vervoeren. Shannons model gaf de bron, de omzetting en de ruis elk een eigen plaats. Bij Baran en Davies kwam het beheer van een gedeeld netwerk op de voorgrond, met verschillende vragen over uitval en reactiesnelheid. Als je een ontwerp beoordeelt, hoort de vraag welke dienst mensen nodig hebben bij je analyse van signalen, capaciteit en herstel.

## Een ontwerp uitleggen en testen

Je kunt een situatie nu op papier spelen. Schrijf eerst op wat voor de gebruiker vaststaat als de dienst aan zijn eisen voldoet. Noteer vervolgens de afzonderlijke gebeurtenissen bij zender, ontvanger en tussenstation. Laat in verschillende proeven één gegeven weg, geef berichten in een andere volgorde af of vertraag de bevestiging. Voorspel per proef de geregistreerde toestand en de mededeling aan de gebruiker. Door een voorspelling met de proef te vergelijken, ontdek je welke informatie in een ontwerp ontbreekt, bijvoorbeeld een nummer bij een bevestiging of een grens aan het aantal herhalingen.

Ook voor een ontwerp dat je goed kunt uitleggen, is het zinvol om een onverwacht geval uit te tekenen. Een geldige ontvangstbevestiging die later komt dan verwacht kan tijdens een tweede poging arriveren. De balie kan haar eigen log bijwerken en het reeds verzonden tweede verzoek intussen niet meer van de lijn halen. De voorraadkamer heeft dan nog steeds een regel voor duplicaten nodig. Een protocol is pas precies genoeg voor een collega om het te implementeren als vaststaat welke berichten iedere deelnemer in die situatie leest en welke geregistreerde handeling daarop volgt.

## Hoofdstuktoets

In de toets bereken je de kosten van een overdracht en redeneer je over fictieve netwerken. Lees welke vertragingen en afmetingen de vraag meetelt. Kies bij een ontwerpopgave welke informatie nodig is op de plaats waar de beslissing wordt genomen. Neem bij een foutscenario de twee gezichtspunten van zender en ontvanger apart, zodat duidelijk wordt wanneer een antwoord uit die proef kan volgen.

{{ quiz }}
