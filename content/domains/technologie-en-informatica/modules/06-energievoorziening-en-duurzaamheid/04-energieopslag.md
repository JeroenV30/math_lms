Een zonnepanelenpark levert soms meer vermogen dan de lokale aansluiting kan doorgeven. Aan het begin van de avond kan plaatselijk juist behoefte aan extra levering ontstaan. Daartussen ligt een vraagstuk voor opslag: een elektrische invoer moet op het ene tijdstip worden omgezet, tijdelijk bewaard en op een ander tijdstip weer als elektriciteit beschikbaar komen.

## Laden, bewaren en ontladen

:::question Van middag naar avond
Een batterij neemt vlak voor de avond 10 MWh uit het net op. Het rendement voor de volledige laad- en ontlaadcyclus is 80 %. Een apparaat vraagt die avond 4 MW gedurende twee uur. Welke twee gegevens over de opslag moet je controleren om te kunnen verklaren of dit lukt?
:::

Een installatie kan elektriciteit op verschillende manieren tijdelijk opslaan. Een batterij slaat energie elektrochemisch op. Bij pompaccumulatie wordt water naar een hoger bassin gepompt, waarna het bij ontladen via een turbine afstroomt. In een waterstofketen gebruikt een elektrolyser elektriciteit om waterstof te maken; na opslag kan bijvoorbeeld een brandstofcel opnieuw elektriciteit leveren. De opgeslagen vorm, de begrenzing van het vermogen en de verliezen verschillen per keten. Wanneer waterstof direct in een industrieel proces wordt gebruikt, is de gevraagde uitvoer een andere dan bij teruglevering van elektriciteit.

Het cyclusrendement is bij elektrische opslag de verhouding tussen de elektrische energie die je terugkrijgt en de elektrische energie die je toevoerde. Je vergelijkt een hele cyclus met dezelfde begin- en eindvoorraad. Daardoor schrijf je elektriciteit uit voorraden die vooraf al aanwezig waren niet ten onrechte toe aan de lading uit die cyclus. Wat je in de vraag als verlies opgeeft, volgt uit de meetgrens. Denk aan de verliezen van de omvormer, de energie voor koeling en eventuele verliezen tijdens stilstand. Verlies betekent hier dat energie binnen de gekozen functie onbruikbaar wordt, bijvoorbeeld doordat ze als warmte aan de omgeving wordt afgegeven.

:::example Voldoende energie, te kleine uitgang
De batterij uit de denkvraag krijgt 10 MWh elektrische invoer en kan daarvan volgens het cyclusrendement $10\ \text{MWh}\cdot 0{,}80=8\ \text{MWh}$ terugleveren. Het apparaat vraagt $4\ \text{MW}\cdot 2\ \text{h}=8\ \text{MWh}$. Neem nu aan dat de ontlaaduitgang maximaal 3 MW levert, de batterij voor de middag leeg was en er geen andere voeding is. In twee uur geeft de uitgang maximaal 6 MWh af. Het tekort is telkens 1 MW en bedraagt in totaal 2 MWh. De batterij houdt dan energie over. Die uitkomst past bij een vermogensgrens die eerder knelt dan de voorraad.
:::

{{ exercises: 06-017, 06-018 }}

## De energietoestand bijhouden

Als laden en ontladen apart zijn gespecificeerd, is het handig om de energievoorraad binnen de installatie bij te houden. Een lading van 10 MWh aan de netzijde verhoogt bij 90 % laadrendement de interne voorraad met 9 MWh. Een gevraagde afgifte van 8 MWh aan het net vermindert bij 80 % ontlaadrendement de interne voorraad met 10 MWh. Bij laden vermenigvuldig je de invoer met het betreffende rendement. Bij ontladen deel je de netafgifte door het rendement om te achterhalen wat de interne voorraad moet leveren.

:::formula Voorraadmutatie tijdens laden of ontladen
$$
\Delta E_\mathrm{voorraad}=\eta_\mathrm{laad} E_\mathrm{in}
$$

$$
\Delta E_\mathrm{voorraad}=-\frac{E_\mathrm{uit}}{\eta_\mathrm{ontlaad}}
$$

De indices bij $E_\mathrm{in}$ en $E_\mathrm{uit}$ verwijzen naar de netzijde. De voorraadgrenzen gelden aan de interne kant. Zonder stilstandsverliezen is het cyclusrendement het product van de twee rendementen.
:::

:::example De voorraad van een buurtbatterij
Een fictieve batterij staat aan het begin op 5 MWh interne voorraad en kan maximaal 20 MWh intern bewaren. Er is een uur lang 10 MW overschot beschikbaar. De batterij mag met maximaal 8 MW elektrisch laden. Hanteer een laadrendement en een ontlaadrendement van elk 90 % en laat overige verliezen weg. In dat uur komt er 8 MWh aan de ingang, waarmee de interne voorraad met 7,2 MWh groeit tot 12,2 MWh. Er blijft 2 MW overschot op het net over. Als de batterij later 9 MWh elektrisch levert en haar ontlaadvermogen en de beschikbare duur dit toestaan, put zij $9/0{,}90=10$ MWh uit haar voorraad. Daarna staat de interne voorraad op 2,2 MWh, binnen de toegestane grenzen.
:::

Een fabrikant kan een capaciteit opgeven als interne energie of als reeds bruikbare energie aan de uitgang. Gebruik je de tweede opgave, pas dan bij het berekenen van de totale leverbare energie niet nog eens het ontlaadrendement op diezelfde capaciteit toe. Omgekeerd kan een interne energievoorraad door het ontlaadrendement kleiner blijken zodra je haar aan de netzijde uitdrukt. Schrijf op welke interpretatie je kiest voordat je een tijdschema bouwt.

{{ exercises: 06-019, 06-020 }}

## Korte pieken en lange schaarste

Voor een korte vermogensvraag is de reactie van de installatie belangrijk. Een snelle batterij kan bruikbaar zijn voor een piek van enkele minuten als de uitgang groot genoeg is. Voor een langdurig energietekort telt vooral hoeveel voorraad mee kan en of die vooraf gevuld raakt. Pompaccumulatie kan veel energie benutten bij voldoende hoogteverschil en waterberging. Daar staan locatiebeperkingen, waterbeheer en aanleg tegenover. Waterstof kan, afhankelijk van de locatie en techniek, langdurig in grote hoeveelheden worden opgeslagen. Bij teruglevering van stroom vraagt de keten door de verschillende omzettingen meer elektrische invoer. Een lager cyclusrendement kan aanvaardbaar zijn voor een reserve die zelden wordt aangesproken, als de capaciteit en beschikbaarheid aantoonbaar volstaan.

Een vuistregel voor eerste selectie is de leveringsduur bij vol uitgangsvermogen. Een bruikbare elektrische energievoorraad van 30 MWh aan de uitgang en een maximaal vermogen van 10 MW geven bij constante belasting drie uur. Dezelfde voorraad kan in het eenvoudige model zes uur meegaan bij 5 MW. Die uitkomst verandert als de voorraad ver onder vol begint, als de levering door een minimale reserve moet stoppen of als de omgevingstemperatuur de bruikbare capaciteit beïnvloedt.

{{ exercises: 06-021, 06-022 }}

## Verliezen en het laadmoment

Opslag kan uitstoot beïnvloeden via de herkomst van de laadstroom en via de opwekking die tijdens ontladen verdrongen wordt. Een batterij die anders onbenutte zonproductie opslaat kan later een fossiele generator minder laten draaien. Als een fossiele generator door het laadproces juist extra draait, kunnen de extra invoer en de laadverliezen die winst verkleinen. Vergelijk over twee tijdvakken welke productie werkelijk verandert. Een gemiddelde jaarwaarde van het net kan voor een algemene inventarisatie nuttig zijn, terwijl hier het veranderende aanbod in de specifieke uren de doorslag geeft.

:::example Een toets van de laadstrategie
Een rekenmodel vergelijkt twee inzetstrategieën voor dezelfde al gebouwde opslag. Het cyclusrendement is 75 % en de batterij levert 6 MWh op een avond waarop een centrale anders 500 kg CO₂-equivalent per MWh uitstoot. De gevraagde invoer is $6/0{,}75=8$ MWh. Als extra productie in het laaduur 450 kg CO₂-equivalent per MWh veroorzaakt, kost laden $8\cdot 450=3\,600$ kg CO₂-equivalent. Ontladen vermijdt $6\cdot 500=3\,000$ kg CO₂-equivalent. Deze inzet verhoogt de uitstoot in het model met 600 kg CO₂-equivalent. Bij 8 MWh zonproductie die anders volledig afgeregeld zou zijn, is de extra uitstoot door productie voor het laden in deze berekening nul. De vergelijking betreft het gebruik van dezelfde opslag en vergelijkt de verandering in opwekking.
:::

{{ exercises: 06-023, 06-024 }}
