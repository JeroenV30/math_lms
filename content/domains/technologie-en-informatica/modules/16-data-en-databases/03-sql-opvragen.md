## Van een vraag naar een zoekopdracht

Een meetleider vraagt om alle bekende peilen onder 20 mm, van laag naar hoog. Bij vier metingen kun je dat met de hand. Bij iedere import wil je dezelfde definitie gebruiken. Je legt daarom de selectie vast als zoekopdracht. In **SQL** specificeer je welke waarden, rijen en combinaties je wilt zien. Het databasesysteem kiest hoe het die uitkomst berekent. Dat is een voorbeeld van een declaratieve taal. De tekst van de vraag beschrijft het gewenste resultaat.

:::question Verwacht de uitkomst
In een logboek staan de peilen 20 mm, 0 mm, 10 mm en één onbekende waarde. Welke vermeldingen wil je zien als je vraagt om bekende peilen onder 20 mm? Zou je de onbekende waarde ergens apart rapporteren?
:::

Je kunt onderstaande voorbeelden in SQLite uitvoeren. De eerste opdracht maak je één keer aan in een lege database. Gebruik voor alle blokken daarna dezelfde database. Het voorbeeld gebruikt vaste meetpunten en geeft elke poging een eigen nummer. In deze miniatuur staan uitsluitend pogingen die zijn geregistreerd. De afspraak over ontbrekende peilen is dat je ze als `NULL` bewaart, bijvoorbeeld wanneer de peilstok tijdens een poging onleesbaar was.

```sql
PRAGMA foreign_keys = ON;

CREATE TABLE bakken (
    code TEXT PRIMARY KEY NOT NULL,
    naam TEXT NOT NULL
);
CREATE TABLE pogingen (
    id INTEGER PRIMARY KEY,
    bakcode TEXT NOT NULL REFERENCES bakken(code),
    peil_mm INTEGER CHECK (peil_mm >= 0)
);

INSERT INTO bakken (code, naam) VALUES
    ('B01', 'West'), ('B02', 'Oost'), ('B03', 'Zuid');
INSERT INTO pogingen (id, bakcode, peil_mm) VALUES
    (1, 'B01', 10), (2, 'B01', 20),
    (3, 'B02', 0), (4, 'B02', NULL);
```

De eerste twee opdrachten leggen het schema vast. De volgende twee vullen de tabellen. De instelling bovenaan zorgt dat deze SQLite-verbinding de vreemde sleutel controleert. Bij een numerieke invoer voor `peil_mm` laat de controle nul en positieve waarden toe. In SQLite verwerpt deze controle een uitdrukking die nul oplevert. Voor `NULL` levert de vergelijking een onbekende waarde op, waardoor de rij met het onbekende peil is toegestaan. Wie alleen bekende peilen wil bewaren, zou op dit veld ook `NOT NULL` eisen. Dan moet je mislukte pogingen op een andere manier kunnen registreren.

## Kolommen, rijen en volgorde

Met `FROM` kies je de tabel, met `WHERE` de voorwaarde en met `SELECT` de kolommen van de uitvoer. Met `ORDER BY` leg je de volgorde vast. Zonder die laatste afspraak biedt SQL geen gegarandeerde presentatievolgorde. Als twee rijen op hetzelfde peil uitkomen, zorgt de tweede sorteersleutel, het pogingnummer, voor een vaste volgorde binnen die groep.

:::example Twee rijen terugvinden
We hebben precies de bekende peilen onder 20 mm nodig en willen beide rijen terug kunnen vinden. Daarom selecteren we naast het peil ook het pogingnummer. De grens is in millimeters, de eenheid van de kolom. Door de strikte vergelijking valt 20 mm buiten de uitvoer. Een onbekende waarde geeft bij de vergelijking geen waar resultaat en komt ook niet mee.
:::

```sql
SELECT id, peil_mm
FROM pogingen
WHERE peil_mm < 20
ORDER BY peil_mm, id;
```

| id | peil_mm |
|---:|---:|
| 3 | 0 |
| 1 | 10 |

De nul staat voor een gemeten waterpeil van 0 mm en voldoet dus aan de voorwaarde. Als je in plaats daarvan de mislukte pogingen nodig hebt, gebruik je `IS NULL`. De gewone vergelijking met `NULL` levert geen waar resultaat op. Een lege tekenreeks en de tekst 'onbekend' zijn eveneens andere waarden. Je moet dan voor iedere invoervorm een extra voorwaarde bedenken.

```sql
SELECT id, bakcode
FROM pogingen
WHERE peil_mm IS NULL
ORDER BY id;
```

De uitvoer bevat poging 4 van bak B02. Om te controleren of de twee zoekopdrachten samen het hele bestand dekken, moet je ook de bekende peilen vanaf 20 mm meenemen. Het ene filter komt op twee rijen uit. Het onbekendenfilter komt op één rij uit. De overgebleven poging met 20 mm maakt het totaal vier.

{{ exercises: 16-010, 16-011, 16-012 }}

## Tabellen koppelen met een voorwaarde

Een rapport met de namen van de bakken heeft waarden uit twee tabellen nodig. De code in een pogingrij bepaalt welke bakrij erbij hoort. Een `JOIN` legt die gelijkheid vast. Met korte tabelnamen in de query, hier `p` en `b`, wijs je een kolom expliciet aan haar bron toe.

```sql
SELECT p.id, b.naam, p.peil_mm
FROM pogingen AS p
JOIN bakken AS b ON p.bakcode = b.code
ORDER BY p.id;
```

| id | naam | peil_mm |
|---:|---|---:|
| 1 | West | 10 |
| 2 | West | 20 |
| 3 | Oost | 0 |
| 4 | Oost | NULL |

De uitvoer houdt het niveau van een poging. Van links naar rechts bekeken past bij iedere poging precies één bak. De gok dat elke bak ook precies één poging oplevert zou leiden tot een ondertelling van West en Oost. Zuid verschijnt hier helemaal niet. De gewone koppeling toont paren die bij elkaar passen. Een rapport over alle bakken begint bij de baktabel. Een `LEFT JOIN` vanaf die tabel behoudt iedere bak, inclusief Zuid, waarvoor het systeem een resultaatrij vult met onbekende waarden aan de kant van de pogingen.

## Controleer na de koppeling de rij-eenheid

Bij een samengestelde informatievraag kan één detailrij meerdere partners hebben. Stel dat je een tabel met onderhoudsbeurten toevoegt en een peil aan iedere onderhoudsbeurt van zijn bak koppelt. Bij twee peilen en drie beurten krijg je zes combinaties. Elk peil staat dan drie keer in het resultaat. Een telling of som na de koppeling heeft daardoor een andere betekenis gekregen. Als je het aantal peilpogingen én het aantal onderhoudsbeurten per bak wilt tonen, tel je ze eerst in afzonderlijke groepen per bak en koppel je de twee overzichten daarna op de bakcode.

{{ exercises: 16-013, 16-014 }}

## Groeperen en tellen

Een beheerder wil per bak weten hoeveel pogingen zijn geregistreerd en hoeveel bruikbare peilen er zijn. Gebruik daarvoor `GROUP BY`, zodat iedere bak na de koppeling één groep vormt. `COUNT(kolom)` telt de rijen waarin die kolom een bekende waarde heeft. `AVG(kolom)` neemt het gemiddelde over de bekende waarden. Door het volledige bakoverzicht te gebruiken worden ook bakken met nul geregistreerde pogingen zichtbaar.

```sql
SELECT b.code,
       COUNT(p.id) AS aantal_pogingen,
       COUNT(p.peil_mm) AS bekende_peilen,
       AVG(p.peil_mm) AS gemiddelde_mm
FROM bakken AS b
LEFT JOIN pogingen AS p ON b.code = p.bakcode
GROUP BY b.code
ORDER BY b.code;
```

| code | aantal_pogingen | bekende_peilen | gemiddelde_mm |
|---|---:|---:|---:|
| B01 | 2 | 2 | 15 |
| B02 | 2 | 1 | 0 |
| B03 | 0 | 0 | NULL |

Bij B03 telt `COUNT(p.id)` nul pogingen doordat het pogingnummer aan de lege kant van de koppeling onbekend is. `COUNT(*)` zou één resultaatrij tellen. Die ene rij houdt de bak in het overzicht, ook al is er nog geen poging om aan te koppelen. Bij B02 is er wél een bekend peil, namelijk 0 mm. De onderdrukking van onbekende waarden in `AVG` geeft voor B02 dus 0 mm terug. Dat gemiddelde beschrijft het ene gemeten peil. Je hebt aanvullende informatie nodig om te beslissen of het een goede schatting is voor beide pogingen.

{{ exercises: 16-015, 16-016 }}
