## Turing en het zichtbare gedrag

Toen Turing in 1950 zijn artikel in *Mind* publiceerde, formuleerde hij een proef die een deel van het meningsverschil over denken kon verplaatsen naar observeerbaar gedrag. Lees de eerste paragraaf zorgvuldig. Hij begint met een spel met drie mensen. Een ondervrager die de andere twee niet ziet, moet uit tekst bepalen wie de man en wie de vrouw is. De man probeert de ondervrager tot een verkeerde keuze te brengen en de vrouw probeert te helpen. Vervolgens vraagt Turing hoe vaak het oordeel verkeerd zou zijn als een machine de rol van de man overneemt. De tegenwoordig bekende mens-versus-machineproef is een veelgebruikte vereenvoudiging van die opening. De historische tekst geeft precies genoeg detail om te zien welke vergelijking Turing aanvankelijk maakt.

Die tekst bespreekt ook het bezwaar dat een machine alleen zou doen wat wij haar opdragen. Turing behandelt de mogelijkheid machines via onderwijs of oefening te laten veranderen. Het artikel is een voorstel waarin de schrijver beargumenteert welke vragen experimenteel te onderzoeken zijn. Het bevat gresultaten van een vergelijkend experiment met een modern taalmodel. Als je een actuele proef ontwerpt, moet je de deelnemers, taak, volgorde en beoordelingsregel apart beschrijven. Anders is een score nauwelijks te vergelijken met die van een andere proef.

## Leren herkennen

Een andere onderzoekslijn stelde de vraag hoe een programma überhaupt een patroon kon leren. Frank Rosenblatt werkte vanaf de jaren vijftig aan het perceptron. Een eenheid combineert signalen met gewichten en geeft een uitkomst op basis van een drempel. Door gewichten aan te passen met voorbeelden kan een systeem een classificatie leren. Dat is een afgebakende taak. De uitkomst wordt beoordeeld ten opzichte van een klasse in een toetsset en vraagt geen gesprek met een beoordelaar. Rosenblatts artikel over het perceptron verscheen in 1958. Het werk waaraan die publicatie verslag geeft, begon eerder.

Kunihiko Fukushima publiceerde vanuit Japan in 1980 zijn *Neocognitron*. Met opeenvolgende lagen onderzocht hij hoe een model een patroon kan herkennen als de positie in het beeld verschuift. Een cijfer links herkennen en hetzelfde cijfer rechts herkennen behoren bij één taak, zelfs al lichten andere beeldpunten op. Fukushima ontwierp niveaus die stapsgewijs eigenschappen konden combineren en minder afhankelijk werden van de exacte plaats. Zijn publicatie documenteert een specifieke uitwerking van dat principe. Zulke vragen over afbeeldingsstructuur gaven een ander aanknopingspunt voor ontwerpen dan Turings vergelijking van gesprekspartners.

In 1986 beschreven David Rumelhart, Geoffrey Hinton en Ronald Williams in *Nature* hoe terugpropagatie van fouten gebruikt kan worden om interne representaties in meerlagige netwerken te leren. Het signaal van de fout aan de uitvoer kan via de lagen worden vertaald in aanwijzingen voor gewichtsaanpassingen. Deze invloedrijke publicatie maakte de methode breed bekend binnen het onderzoek naar lerende netwerken. Over het trainen van grote systemen beslissen ook het beschikbare rekenwerk, de opzet van het netwerk en de hoeveelheid passende voorbeelden.

## Van beeldcollecties naar taal

In 2012 beschreven Alex Krizhevsky, Ilya Sutskever en Geoffrey Hinton hoe ze met een diep convolutioneel netwerk beelden uit de ImageNet-competitie classificeerden. Met beeldvoorbeelden, klassen en een afgesproken test kon het team de uitkomst naast andere methoden leggen. Dat soort vergelijking kan technische vooruitgang zichtbaar maken. De invloed van de dataset is tegelijk groot. De gekozen klassen bepalen welke onderscheidingen de proef meet en de foto's bepalen welke situaties voorkomen. Een lage fout op een test laat dus zien welke problemen onder die meetafspraak goed worden opgelost.

Vaswani en collega's beschreven in 2017 de Transformer in een studie over het omzetten van reeksen, met vertaling als belangrijke proeftaak. Aandachtsmechanismen laten het netwerk informatie uit verschillende posities in de invoer combineren. In uitwerkingen die tekst voortzetten bepalen eerdere tokens mee welke volgende tokens een hoge score krijgen. In 2020 beschreven Brown en collega's met GPT-3 een voorbeeld van een autoregressief taalmodel dat verschillende taken uit een tekstuele instructie en enkele voorbeelden kon proberen. Zo'n demonstratie legt weer andere accenten dan classificatie met een vaste verzameling labels. De proef gaat bijvoorbeeld over of een bewerking uit een instructie door het model wordt opgepakt en of de gewenste vorm in de uitvoer behouden blijft.

## Wie levert de voorbeelden?

De geschiedenis van vertaaltechnologie gaat ook over wie voorbeelden verzamelt, welke talen beschikbaar zijn en wie uitkomsten beoordeelt. In 2020 publiceerden Wilhelmina Nekoto en haar mede-auteurs een onderzoek van het Masakhane-netwerk naar machinevertaling voor Afrikaanse talen. Ze beschreven hoe onderzoekers en taalgebruikers betrokken werden bij het maken van gegevens en bij de evaluatie. Het onderzoek rapporteerde vergelijkingsproeven voor meer dan dertig talen, met menselijke beoordeling voor ongeveer een derde daarvan. Het team publiceerde ook gegevens, modellen en evaluatieresultaten.

Het project geeft een concreet antwoord op een ontwerpkeuze die je bij iedere meertalige dienst tegenkomt. Je kunt beschikbare teksten verzamelen en aannemen dat ze de toepassing vertegenwoordigen. Je kunt ook taalgebruikers mee laten beslissen welke teksten, thema's en beoordelingsregels in de proef terechtkomen. Beide keuzes veranderen wat een gemeten score zegt over gebruik. Voor deelnemers van Masakhane was deelname bovendien een manier om onderzoeksopgaven mee te formuleren. Bij een toepassing in een bibliotheek kun je dezelfde vraag stellen over welke bezoekers en medewerkers meebepalen wat een goede dienst betekent.

## Bronnen

- [Alan Turing, *Computing Machinery and Intelligence* (Mind, 1950)](https://doi.org/10.1093/mind/LIX.236.433)
- [Frank Rosenblatt, *The Perceptron* (Psychological Review, 1958)](https://pubmed.ncbi.nlm.nih.gov/13602029/)
- [Kunihiko Fukushima, *Neocognitron* (Biological Cybernetics, 1980)](https://doi.org/10.1007/BF00344251)
- [David Rumelhart, Geoffrey Hinton en Ronald Williams, *Learning representations by back-propagating errors* (Nature, 1986)](https://www.nature.com/articles/323533a0)
- [Alex Krizhevsky, Ilya Sutskever en Geoffrey Hinton, *ImageNet Classification with Deep Convolutional Neural Networks* (NIPS, 2012)](https://papers.nips.cc/paper/4824-imagenet-classification-with-deep-convolutional-neural-networks)
- [Ashish Vaswani e.a., *Attention Is All You Need* (2017)](https://arxiv.org/abs/1706.03762)
- [Tom Brown e.a., *Language Models are Few-Shot Learners* (2020)](https://arxiv.org/abs/2005.14165)
- [Wilhelmina Nekoto e.a., *Participatory Research for Low-resourced Machine Translation* (Findings of EMNLP, 2020)](https://aclanthology.org/2020.findings-emnlp.195/)
- [AVG, Verordening (EU) 2016/679](https://eur-lex.europa.eu/eli/reg/2016/679/oj/nld)
- [De AI-verordening, geconsolideerde tekst van 27 juli 2026](https://eur-lex.europa.eu/eli/reg/2024/1689/2026-07-27/eng)
- [Verordening (EU) 2026/1744 tot wijziging van de AI-verordening](https://eur-lex.europa.eu/eli/reg/2026/1744/oj)
- [Europese Commissie, tijdlijn van de AI-verordening, geraadpleegd op 23 december 2026](https://ai-act-service-desk.ec.europa.eu/en/ai-act/timeline/timeline-implementation-eu-ai-act)
