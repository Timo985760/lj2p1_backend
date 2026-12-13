# Testplan van Jamin - Overzicht Allergenen (Opdracht 4)

**Naam tester:** Timo Swart  
**Scrumteam:** Timo Swart, Tom Sanders, Kevin Simon en Hans Odijk  
**Naam ontwikkelaar:** Timo Swart  
**Datum:** 13-12-2026  
**Versie:** 0.1.1  

---

## Versiebeheer

| Versie | Datum | Beschrijving | Door |
|---|---|---|---|
| 0.1 | 13-12-2026 | Initiële opzet van testplan voor BE-opdracht 04 (Overzicht Allergenen) | Timo Swart |
| 0.1.1 | 13-12-2026 | Testcasussen voor Scenario 01, 02, 03 en server-side paginatie (max 4) toegevoegd | Timo Swart |

---

## Inhoudsopgave
1. Versiebeheer
2. Inleiding
3. Planning en control
4. Voor testomgeving
5. Beschrijving rol Tester
6. User stories
7. Testscenario’s (acceptatiecriteria)
8. Testcasussen

---

## Inleiding:
Dit document is geschreven voor de product-owner, testers en ontwikkelaars.  
In dit document worden de procedures beschreven bij het testen van **BE-opdracht 04: Overzicht Allergenen**.

---

## Planning en control
De gebruikte testen zijn:  
- Functionele test door de tester  
De tester is verantwoordelijk voor het uitvoeren van de functionele test die zijn gebaseerd op de acceptatiecriteria van de User Stories.

| Activiteit | Document | Verantwoording | Individueel/Groep | Einddatum |
|---|---|---|---|---|
| Maken testcases | Testplan | Tester | Individueel | 13-12-2026 |
| Maken testscenario’s | Testplan | Tester | Individueel | 13-12-2026 |
| Maken testformulier | Testplan | Tester | Individueel | 13-12-2026 |
| Uitvoeren test | Invullen testformulieren en proces verbaal | Tester | Individueel | 13-12-2026 |
| Conclusie trekken | Testrapport | Tester | Individueel | 13-12-2026 |
| Bevindingen: Bugs, ontbrekende scenario’s en nieuwe user stories | Testrapport | Tester | Individueel | 13-12-2026 |

---

## Voor testomgeving:
Indien een van de klanteisen ontbreekt dan wordt het product niet geaccepteerd.

## Beschrijving rol Tester:
De testers zijn degene die verantwoordelijk zijn voor:
- De te testen producten.
- Testformulieren, Testplan en testrapport.
- Uitvoeren tests.

---

## User stories

**Feature: Overzicht Allergenen (BE-opdracht 04)**  
**Userstory 01:** Overzicht Allergenen  
**Als** manager  
**Wil ik** een overzicht kunnen zien van producten die allergenen bevatten en informatie over de leverancier  
**Zodat ik** snel de leverancier kan bellen als er een noodgeval is met betrekking tot het allergeen.

---

## Testscenario’s (acceptatiecriteria)

**Scenario_01: Ik kan een overzicht inzien van alleen die producten die allergenen bevatten**  
Gegeven ik ben met mijn accountgegevens ingelogd in de webapplicatie van het bedrijf Jamin  
En ik klik op de link Overzicht Allergenen op de homepage (Wireframe-01)  
En ik kom op het scherm Overzicht Allergenen waar verschillende producten met allergenen te zien zijn gesorteerd (A-Z) op naam product (Wireframe-02)  
Wanneer ik in de keuzelijst het allergeen Lactose selecteer  
En ik klik op de knop “Maak selectie”  
Dan zie ik op het scherm Overzicht Allergenen alleen die producten die het allergeen Lactose bevatten (Wireframe-02)

**Scenario_02: Ik kan informatie zien over de leverancier van een product met een allergeen**  
Gegeven ik ben met mijn accountgegevens ingelogd in de webapplicatie van het bedrijf Jamin  
En ik klik op de link Overzicht Allergenen op de homepage (Wireframe-01)  
En ik selecteer in de keuzelijst het allergeen Lactose en klik op “Maak selectie”  
En ik zie op het scherm Overzicht Allergenen alleen die producten die het allergeen Lactose bevatten  
Wanneer ik op het vraagteken link klik in de kolom info van het product Kruis Drop  
Dan kom ik op de pagina Overzicht leverancier gegevens met daarin alle informatie over de leverancier van de Kruis Drop (Wireframe-03)

**Scenario_03: Ik kan geen contactgegevens informatie zien over de leverancier van een product met een allergeen**  
Gegeven ik ben met mijn accountgegevens ingelogd in de webapplicatie van het bedrijf Jamin  
En ik klik op de link Overzicht Allergenen op de homepage (Wireframe-01)  
En ik selecteer in de keuzelijst het allergeen Soja en klik op “Maak selectie”  
En ik zie op het scherm Overzicht Allergenen alleen die producten die het allergeen Soja bevatten (Wireframe-02)  
Wanneer ik op het vraagteken link klik in de kolom info van het product Drop Ninja’s  
Dan kom ik op de pagina Overzicht leverancier gegevens met daarin alle informatie over de leverancier van Drop Ninja’s (Wireframe-04)  
En de mededeling “Er zijn geen adresgegevens bekent” (Wireframe-04)

---

## Testcasussen

### User Story1: Overzicht Allergenen
Datum: 13-12-2026 | Naam Tester: Timo Swart

#### Testscenario: Scenario_01 — Filteren op Lactose & Server-side paginatie (max 4)
**Gegeven:** Ik kan het gepagineerde overzicht van producten met allergenen openen en filteren op Lactose.  
**Resultaat:** Alleen producten met Lactose worden A-Z getoond (Honingdrop, Kruis Drop, Zoute Ruitjes).

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| 1 | Ik log in als manager (`manager@jamin.nl`) en klik op de link "Overzicht Allergenen" op de homepage (Wireframe-01). | Pagina Overzicht Allergenen (Wireframe-02) opent met 4 producten (A-Z gesorteerd) en paginatie "Pagina 1 van 4 — Totaal 13 records (max. 4 per pagina)". | Dat de producten A-Z gesorteerd zijn met maximaal 4 records per pagina. |
| 2 | Ik klik in de paginatiebalk op pagina 2, 3 en 4. | Pagina 2 en 3 tonen elk 4 records; pagina 4 toont het laatste resterende record. | Dat server-side paginatie correct werkt over alle 13 koppelingen. |
| 3 | Ik selecteer "Lactose" in de keuzelijst Allergeen en klik op "Maak Selectie". | Alleen de 3 producten met Lactose verschijnen (A-Z): Honingdrop (1), Kruis Drop (467) en Zoute Ruitjes (20). | Dat uitsluitend producten met het allergeen Lactose zichtbaar zijn. |

#### Testscenario: Scenario_02 — Leverancier gegevens van Kruis Drop (met adresgegevens)
**Gegeven:** Ik heb gefilterd op Lactose en zie Kruis Drop in de lijst.  
**Resultaat:** Ik zie alle leveranciers- en adresgegevens van De Bron (Wireframe-03).

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| 4 | Ik klik op het vraagteken-icoon (?) in de kolom info bij het product Kruis Drop. | Pagina "Overzicht Leverancier gegevens" opent voor product Kruis Drop met tabel: De Bron, Remco Veenstra, 06-34291234, Lunteren, Leon van Bonstraat, 213. | Dat alle leveranciers- en contactgegevens van De Bron volledig worden weergegeven. |
| 5 | Ik klik op de knop "Terug". | Ik keer terug naar Overzicht Allergenen met het filter Lactose nog actief. | Dat de gebruiker eenvoudig terug kan naar het gefilterde overzicht. |

#### Testscenario: Scenario_03 — Leverancier gegevens van Drop Ninja's (zonder adresgegevens)
**Gegeven:** Ik filter op Soja en open de leveranciersinfo van Drop Ninja's (Hom Ken Food heeft ContactId = NULL).  
**Resultaat:** De leveranciergegevens worden getoond samen met de melding "Er zijn geen adresgegevens bekent" (Wireframe-04).

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| 6 | Ik selecteer "Soja" in de keuzelijst Allergeen en klik op "Maak Selectie". | De 4 producten met Soja worden A-Z getoond: Drop Ninja's, Turtles, Zoute Rijen, Zoute Ruitjes. | Dat uitsluitend producten met Soja worden weergegeven. |
| 7 | Ik klik op het vraagteken-icoon (?) in de kolom info bij Drop Ninja's. | Pagina "Overzicht Leverancier gegevens" toont Hom Ken Food, Hom Ken, 06-23458477 en over de adreskolommen de melding "Er zijn geen adresgegevens bekent". | Dat bij het ontbreken van een Contact-record exact de melding "Er zijn geen adresgegevens bekent" verschijnt. |
| 8 | Ik open handmatig een ongeldige URL (`/overzicht-allergenen?allergeenId=999` en `/overzicht-allergenen/leverancier/999`). | Bij allergeenId=999 verschijnt een nette validatiemelding met fallback op alle allergenen; bij productId=999 retourneert de applicatie een 404. | Dat ongeldige invoer veilig wordt afgehandeld zonder applicatiecrash. |
