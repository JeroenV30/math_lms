## Vier uitkomsten aan de band

Een model geeft ieder voorwerp een score tussen 0 en 100. In deze les gebruiken we 1 voor een beschadigde lat en 0 voor een gezonde lat. De machine geeft voorspelling 1 als de score minstens gelijk is aan de gekozen drempel. Je vergelijkt de voorspelling met de onafhankelijke controle van de lat. De combinatie van echte klasse en voorspelde klasse levert vier soorten uitkomsten op. De eerste vraag is steeds welke gebeurtenis je positief hebt genoemd.

:::question Een volle controlebak
Je stelt de drempel lager in. Aan welke kant van de drempel kunnen latten van bak wisselen? Welke twee soorten lat komen daarbij in de controlebak terecht?
:::

| Werkelijk label | Voorspelling 1 | Voorspelling 0 |
|---|---|---|
| 1, beschadigd | Terecht positief (TP) | Fout-negatief (FN) |
| 0, gezond | Fout-positief (FP) | Terecht negatief (TN) |

Dit is een **verwarringsmatrix**. In deze opstelling staan de echte en voorspelde labels vast op respectievelijk rijen en kolommen. Andere bronnen kunnen de assen omdraaien. Kijk daarom altijd naar de koppen. Lees de tabel eerst in de richting van de werkstroom. In de controlebak liggen TP en FP. Naar de voorraad gaan FN en TN. Daarna lees je de rijen om de werkelijkheid terug te vinden. Het echte aantal beschadigde latten is TP plus FN. Samen tellen de vier vakken op tot het aantal beoordeelde latten.

{{ exercise: 17-021 }}

## Drie verhoudingen voor drie vragen

De **nauwkeurigheid** (*accuracy*) deelt het aantal juiste voorspellingen door het totale aantal gevallen. De **precisie** deelt het aantal terecht positieve voorspellingen door het totale aantal positieve voorspellingen. De **recall** deelt datzelfde aantal terecht positieve voorspellingen door het werkelijke aantal positieven. Precisie beantwoordt de vraag hoe zuiver de controlebak is. Recall zegt hoeveel schade uit de oorspronkelijke stroom wordt opgevangen.

$$
\text{Nauwkeurigheid}=\frac{TP+TN}{TP+FP+FN+TN}
$$

$$
\text{Precisie}=\frac{TP}{TP+FP}
$$

$$
\text{Recall}=\frac{TP}{TP+FN}
$$

:::example Dezelfde teller, twee noemers
Een partij van 40 latten bevat 8 beschadigde exemplaren. De machine stuurt er 10 naar controle, waarvan er 6 werkelijk beschadigd zijn. Uit de controlebak lees je $TP=6$ en $FP=4$ latten af. Omdat er 8 beschadigde latten zijn, is $FN=8-6=2$ latten. Van de 32 gezonde latten gaan er 4 onnodig naar controle, zodat $TN=28$ latten.

Nauwkeurigheid is $(6+28)/40=85\,\%$. Precisie is $6/10=60\,\%$. Recall is $6/8=75\,\%$. De verhouding van de controlebak kun je controleren door terug te rekenen: 60 % van 10 latten komt uit op 6 latten. De recall levert eveneens 6 op, ditmaal als 75 % van 8. Het zijn verschillende cijfers doordat de verzamelingen verschillen.
:::

Als het model geen enkele lat positief voorspelt, is $TP+FP=0$. De precisie is dan **onbepaald**. Er is geen controlebakinhoud waarover een aandeel kan worden uitgerekend. Als er wel beschadigde latten in de partij zaten, is de recall in dat geval 0 %. Omgekeerd is recall onbepaald als er helemaal geen echte positieven zijn. In een rapport kun je zulke uitkomsten als onbepaald vermelden en de aantallen erbij tonen. Zo blijft zichtbaar welke verzameling leeg is.

{{ exercises: 17-022, 17-023, 17-024 }}

## De beslisdrempel verschuiven

De acht gevallen in de tabel vormen een fictieve validatieset. De kolom *Echt* bevat de referentie van de controleur. De kolom *Voorspeld* verandert zodra je de drempel verschuift. De getoonde score is een rangschikking voor deze oefening. Een score van 80 staat op deze schaal hoger dan een score van 60, maar zonder een extra controle op kalibratie kun je een score van 80 niet lezen als een kans van 80 %.

:::question Voorspel de verschuiving
Bij drempel 50 geldt voor de lat met score 55 voorspelling 1. Wat wordt haar voorspelling bij drempel 64? Bepaal ook welke voorspelling hoort bij de lat met score precies 64. Voorspel dan hoeveel latten naar controle gaan, voordat je de schuif gebruikt.
:::

{{ widget: threshold-table scores=92;83;76;64;55;42;35;12 labels=1;1;0;1;0;1;0;0 }}

Bij de beginwaarde 50 omvat de controlebak de scores 92, 83, 76, 64 en 55. Daarvan zijn drie latten beschadigd en twee gezond. In de voorraad belanden één beschadigde en twee gezonde latten. Dat geeft 5 juiste voorspellingen op 8, dus 62,5 % nauwkeurigheid. De precisie is 3 op 5, dus 60 %, en de recall is 3 op 4, dus 75 %.

Zet de drempel nu op 64. De lat met score 55 gaat naar de voorraad. De lat met score 64 blijft positief, omdat de vergelijking ook bij gelijkheid geldt. Er gaan nu vier latten naar controle, met drie beschadigde en één gezonde lat. De precisie stijgt naar 75 % en de recall blijft 75 %. Een extra stap naar drempel 65 haalt juist een beschadigde lat uit de controlebak. De precisie zakt dan naar twee derde en de recall naar 50 %. Een hogere drempel kan de recall dus gelijk laten of laten dalen zolang je dezelfde scores en labels gebruikt. De precisie kan in beide richtingen bewegen. Bij 101 kan geen score meer voldoen. Dat is een snelle controle van het geval waarin precisie onbepaald is.

{{ exercises: 17-025, 17-026 }}

## Een drempel bij een werkdoel kiezen

Als 5 van 100 latten beschadigd zijn, bereikt een systeem dat iedere lat naar de voorraad stuurt een nauwkeurigheid van 95 %. De recall is dan 0 %. Deze eenvoudige vergelijking legt bloot waarom een hoge nauwkeurigheid op zichzelf weinig kan zeggen over zeldzame gevallen. Begin met de gevolgen van besluiten. Elke fout-positieve lat vraagt controlewerk. Als een medewerker maximaal 15 latten per 100 kan nakijken, vormt het totaal van terecht positieve en fout-positieve voorspellingen een capaciteitsgrens. Een fout-negatieve lat veroorzaakt een ander soort werk als de schade pas bij het zagen wordt ontdekt.

Je kunt vooraf als doel stellen dat de recall minstens 90 % moet zijn zolang het aantal controles binnen de capaciteit blijft. Je telt vervolgens op validatiedata wat er bij iedere drempel gebeurt. Als twee drempels aan alle eisen voldoen, kun je bijvoorbeeld die met minder controlegevallen kiezen. De keuze zelf is nu onderdeel van het systeem. Je zet de gekozen drempel vast en gebruikt precies die versie op een aparte testset. De praktijksituatie kan later veranderen, bijvoorbeeld doordat op een nieuwe locatie meer beschadigde producten binnenkomen. Herhaal de meting dan voor die situatie.

{{ exercise: 17-027 }}
