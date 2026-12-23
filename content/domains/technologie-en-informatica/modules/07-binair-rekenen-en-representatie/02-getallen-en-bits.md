## De waarde van een plaats

Tien flessen kun je met één krat voorstellen zodra iedereen weet dat die krat er tien bevat. Met groepen van twee krijg je een andere schaal. Je vormt eerst paren, bundelt twee paren tot vier en maakt uit twee viertallen een groep van acht. De rij plaatsgewichten is dan 1, 2, 4, 8 en zo verder. Een binair cijfer vertelt of je de groep op die plaats meeneemt. Voor het getal dertien neem je een achttal, een viertal en één losse eenheid. Dat geeft $1101_2$, met een nul op de plaats van het tweetal.

:::question Een plaats naar links
Wat gebeurt er met de waarde van $101_2$ wanneer je rechts een nul toevoegt? Bedenk wat er met de afzonderlijke groepen gebeurt voordat je het nieuwe getal uitrekent.
:::

De enen van $101_2$ liggen op de plaatsen 4 en 1. Bij $1010_2$ krijgen ze beide een plaats met dubbel gewicht, namelijk 8 en 2. Het nieuwe getal is dus 10, het dubbele van 5. Bij links toevoegen gebeurt iets anders. De oude posities liggen nog even ver van rechts en houden hun gewicht. Een voorloopnul verandert de waarde dus niet. Bij een reeks van vaste lengte kan die nul wel informatie geven over waar een byte begint, net zoals een voorgeschreven nummer van vier cijfers met 0007 begint.

:::example Van een rij bits naar een telling
Een teller stuurt de acht bits 00110110, met het grootste gewicht links. Zet er in gedachten 128, 64, 32, 16, 8, 4, 2 en 1 bij. Er staan enen op de posities van 32, 16, 4 en 2. Hun som is 54 tellingen. Controleer aan de lege eerste twee plaatsen dat het getal onder 64 ligt. De laatste nul betekent bovendien dat de som even is.
:::

{{ exercises: 07-001, 07-002 }}

## Acht schakelaars

De widget begint bij 65. Links naar rechts hebben de acht bits gewichten 128, 64, 32, 16, 8, 4, 2 en 1. Het patroon 01000001 heeft dus enen bij 64 en 1. De hexadecimale weergave is 41. In ASCII stelt die byte de letter A voor.

{{ widget: byte-view }}

Schakel gewicht 32 in. Voorspel eerst het decimale resultaat en kijk vervolgens naar de tekenweergave. Je krijgt 01100001, dus $65+32=97$, hexadecimaal 61. De ASCII-tabel leest dat patroon als a. Schakel daarna gewicht 128 in en laat de andere standen staan. Nu zie je 11100001, dus 225 en hexadecimaal E1. De byte valt buiten ASCII omdat de hoogste bit op 1 staat. Er zijn acht werkende schakelaars en voor elke stand is er een getalswaarde. De afspraak ASCII kent slechts 128 codes, die passen in zeven bits met eventueel een extra voorloopnul.

Schakel gewicht 128 weer uit en probeer gewicht 1 uit te zetten. De som daalt precies met één, ongeacht de andere standen. Zo kun je met één bit een verschil van één of van 128 maken. Het verschil volgt uit de plaats van het gewijzigde bit. Welke letter, kleur of meetwaarde door dat verschil verandert, blijft een kwestie van de verdere representatie.

{{ exercises: 07-003, 07-004 }}

## Tellen, optellen en overloop

Als je één bij een getal optelt, begin je op de plaats met gewicht 1. Staat er al een 1, dan wissel je die groep en de toegevoegde eenheid in voor één tweetal. Het laagste cijfer wordt nul en je neemt één mee naar links. Ook daar kun je twee gelijke groepen tegen één dubbele groep ruilen. Bij $0111_2 + 1_2$ loopt het onthouden drie plaatsen door. Je houdt $1000_2$ over, één groep van acht. Bij het optellen van twee binaire getallen doe je per kolom hetzelfde. Als beide cijfers en het onthouden geheugenbit samen drie opleveren, schrijf je 1 en neem je 1 mee.

Een vaste breedte legt een grens op. Met acht bits en zonder teken kun je alle hele waarden van 0 tot en met 255 schrijven. Er zijn $2^8=256$ patronen omdat je op elk van de acht posities twee keuzes hebt. Ga je boven 255 uit, dan heeft de exacte som een negende bit nodig. Een systeem mag die situatie melden, een ruimere opslag kiezen of volgens een overeengekomen regel alleen de laagste acht bits bewaren. In dat laatste geval volgt na 255 weer 0. Deze module gebruikt voor getallen met een vaste breedte uitsluitend waarden zonder teken, tenzij een voorbeeld een andere afspraak uitdrukkelijk definieert.

:::example Een teller die omslaat
Een apparaat bewaart alleen de laagste acht bits van zijn telling. De stand is 250 en er komen 9 gebeurtenissen bij. De exacte nieuwe som is 259 tellingen. Het gewicht van de eerst weggelaten positie is 256. De bewaarde stand is daarom $259-256=3$ tellingen. De grenscontrole is eenvoudig. Er waren zes stappen nodig om van 250 naar 0 te gaan, waarna drie verdere stappen leiden tot stand 3. Software die de tellerstanden vergelijkt, heeft informatie nodig over dit omslaan.
:::

{{ exercises: 07-005, 07-006 }}

## Vier bits per hexadecimaal cijfer

Bij grondtal zestien is 10 de schrijfwijze voor één groep van zestien. Een enkel cijfer moet zestien mogelijkheden uit elkaar houden. De gebruikelijke aanvullingen op 0 tot en met 9 zijn A tot en met F voor tien tot en met vijftien. De hexadecimale cijfers zijn handig bij bytes omdat vier bits precies zestien patronen geven. Je groepeert binaire posities vanaf rechts per vier. De groep links krijgt door haar ligging automatisch zestienmaal zoveel gewicht als de groep rechts.

:::example Een byte in twee cijfers
Lees 10111101 als de groepen 1011 en 1101. Met gewichten 8, 4, 2 en 1 geven die respectievelijk $8+2+1=11$ en $8+4+1=13$. De twee hexadecimale cijfers worden B en D. De getalswaarde is $11\cdot16+13=189$. Controleer de bovenste enen in de oorspronkelijke byte. De eerste is 128 waard en de volgende gebruikte positie telt 32 mee. De uitkomst moet dus tussen 160 en 255 liggen.
:::

In technische notatie geeft het voorvoegsel **0x** aan dat er hexadecimale cijfers volgen. Zo betekent \`0x41\` vier groepen van zestien en één losse eenheid. Bij iedere nieuwe byte begin je weer met een groep van twee hexadecimale cijfers. Als een tekstviewer die cijfers afdrukt, zal de kijker de betekenis van de oorspronkelijke byte nog steeds uit het formaat moeten halen. Dat is vooral belangrijk als een hexadecimaal cijfer toevallig een geldige letter toont. Wie \`0x41\` ziet, mag er niet uit afleiden dat het oorspronkelijke bestand de gedrukte tekens 4 en 1 bevat.

{{ exercises: 07-007, 07-008 }}
