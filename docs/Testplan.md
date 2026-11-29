# Testplan van Jamin - Wijzigen Leverancier (Opdracht 3)

**Naam tester:** Timo Swart  
**Scrumteam:** Timo Swart, Tom Sanders, Kevin Simon en Hans Odijk  
**Naam ontwikkelaar:** Timo Swart  
**Datum:** 29-11-2026  
**Versie:** 0.1.1  

---

## Versiebeheer

| Versie | Datum | Beschrijving | Door |
|---|---|---|---|
| 0.1 | 26-11-2026 | Initiële opzet van testplan voor Opdracht 3 | Timo Swart |
| 0.1.1 | 29-11-2026 | Testplan geüniformeerd conform SmilePro-standaard met alle testcasussen | Timo Swart |

---

## Inhoudsopgave
1. [Versiebeheer](#versiebeheer)
2. [Inleiding](#inleiding)
3. [Planning en control](#planning-en-control)
4. [Voor testomgeving](#voor-testomgeving)
5. [Beschrijving rol Tester](#beschrijving-rol-tester)
6. [User stories](#user-stories)
7. [Testscenario’s (acceptatiecriteria)](#testscenarios-acceptatiecriteria)
8. [Testcasussen](#testcasussen)

---

## Inleiding:
Dit document is geschreven voor de product-owner, testers en ontwikkelaars.  
In dit document worden de procedures beschreven bij het testen van **BE-opdracht 03: Wijzigen leverancier**. Het doel is te borgen dat alle functionaliteiten (navigatie, server-side paginatie, wireframes, 3-seconden redirects en foutafhandeling) voldoen aan de gestelde acceptatiecriteria.

---

## Planning en control
De gebruikte testen zijn:  
**Functionele test door de tester**  
De tester is verantwoordelijk voor het uitvoeren van de functionele test die zijn gebaseerd op de acceptatiecriteria van de User Stories.

| Activiteit | Document | Verantwoording | Individueel/Groep | Einddatum |
|---|---|---|---|---|
| Maken testcases | Testplan | Tester | Individueel | 26-11-2026 |
| Maken testscenario’s | Testplan | Tester | Individueel | 26-11-2026 |
| Maken testformulier | Testplan | Tester | Individueel | 26-11-2026 |
| Uitvoeren test | Invullen testformulieren en proces verbaal | Tester | Individueel | 29-11-2026 |
| Conclusie trekken | Testrapport | Tester | Individueel | 29-11-2026 |
| Bevindingen: Bugs, ontbrekende scenario’s en nieuwe user stories | Testrapport | Tester | Individueel | 29-11-2026 |

---

## Voor testomgeving:
Indien een van de klanteisen ontbreekt dan wordt het product niet geaccepteerd.  
* **Testaccounts:** Manager (`manager@jamin.nl` / `password`), Magazijnmedewerker (`magazijn@jamin.nl` / `password`).  
* **Database:** `Jamin` met MySQL Stored Procedures (`sp_GetLeveranciersPaginated`, `sp_UpdateLeverancier`).

---

## Beschrijving rol Tester:
De testers zijn degene die verantwoordelijk zijn voor:
- De te testen producten.
- Testformulieren, Testplan en testrapport.
- Uitvoeren tests.

---

## User stories

### Feature: Leveranciersbeheer (Opdracht 3)
#### Userstory 01: Wijzigen leverancier
**Als** manager  
**Wil ik** leveranciergegevens kunnen wijzigen  
**Zodat** ik alle leveranciergegevens up-to-date kan houden.  

---

## Testscenario’s (acceptatiecriteria)

### Scenario: Succesvol wijzigen leveranciergegevens (Astra Sweets)
**Gegeven** ik bevind mij op de Manager homepagina  
**En** ik navigeer naar het overzicht Wijzigen Leveranciers  
**En** ik klik op het pen-icoon bij leverancier Astra Sweets  
**En** ik klik op de knop Wijzig  
**Wanneer** ik Mobiel wijzig in `06-39398825` en Straatnaam in `Den Dolderlaan`  
**En** ik het formulier verzend via de knop Sla Op  
**Dan** zie ik de melding *"De wijzigingen zijn doorgevoerd"*  
**En** word ik na 3 seconden automatisch doorgestuurd naar het scherm Leverancier Details van Astra Sweets  
**En** zijn de gegevens in de database en op het scherm bijgewerkt.  

### Scenario: Wijzigen leveranciergegevens mislukt door technische storing (De Bron)
**Gegeven** ik bevind mij op het scherm Wijzigen Leveranciers op pagina 2  
**En** ik klik op het pen-icoon bij leverancier De Bron  
**En** ik klik op de knop Wijzig  
**Wanneer** ik Mobiel wijzig in `06-39398825`  
**En** ik het formulier verzend via de knop Sla Op  
**Dan** zie ik de foutmelding *"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"*  
**En** word ik na 3 seconden automatisch doorgestuurd naar het scherm Leverancier Details van De Bron  
**En** zijn de gegevens in de database ongewijzigd gebleven (`Mobiel: 06-34291234`).  

### Scenario: Server-side paginatie op Overzicht Leveranciers
**Gegeven** er zijn 6 actieve leveranciers in het systeem geregistreerd  
**Wanneer** ik navigeer naar `/wijzigen-leveranciers`  
**Dan** toont pagina 1 maximaal 4 leveranciers  
**En** toont pagina 2 de resterende 2 leveranciers  
**En** werken de knoppen Vorige, Volgende en paginanummers correct.  

---

## Testcasussen

### User Story 1: Wijzigen leverancier
**Datum:** 29-11-2026 | **Naam Tester:** Timo Swart  

#### Testscenario: Succesvol wijzigen leveranciergegevens (Astra Sweets)
**Gegeven:** Ik kan succesvol leveranciergegevens wijzigen in het systeem.  
**Resultaat:** Ik zie de bevestigingsmelding en na 3 seconden worden de bijgewerkte gegevens getoond.  

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| **1** | Ik log in als manager (`manager@jamin.nl`) en klik op de link 'Wijzigen Leveranciers' op de Manager homepage (`Wireframe-01`). | Pagina Overzicht Leveranciers (`Wireframe-02`) opent met tabel en paginatie. | Dat ik direct word doorgestuurd naar `/wijzigen-leveranciers`. |
| **2** | Ik klik op het pen-icoon bij leverancier Astra Sweets (`Id = 2`) en klik op de knop 'Wijzig' (`Wireframe-03`). | Het formulier 'Wijzig Leveranciergegevens' (`Wireframe-04`) opent met alle huidige gegevens ingevuld. | Dat het formulier opent met `Mobiel: 06-39398734` en `Straat: Den Dolderpad`. |
| **3** | Ik wijzig `Mobiel` in `06-39398825` en `Straatnaam` in `Den Dolderlaan` en klik op de knop 'Sla Op'. | De melding *"De wijzigingen zijn doorgevoerd"* verschijnt en na 3 seconden word ik doorgestuurd naar Leverancier Details met de nieuwe gegevens. | Dat de gegevens in de database zijn bijgewerkt en na 3s zichtbaar zijn in het detailscherm. |

---

#### Testscenario: Wijzigen leveranciergegevens mislukt door technische storing (De Bron)
**Gegeven:** Ik kan niet leveranciergegevens wijzigen bij leverancier De Bron wegens een gesimuleerde technische storing.  
**Resultaat:** Ik zie een duidelijke foutmelding en de data in de database blijft intact.  

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| **4** | Ik navigeer via de paginatie naar pagina 2 en klik op het pen-icoon bij leverancier De Bron (`Id = 5`). | Leverancier Details van De Bron opent met `Mobiel: 06-34291234` en `Straat: Leon van Bonstraat`. | Dat de details van De Bron correct worden getoond. |
| **5** | Ik klik op 'Wijzig', wijzig `Mobiel` in `06-39398825` en klik op 'Sla Op'. | De foutmelding *"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"* verschijnt. | Dat de storing wordt opgemerkt en de exacte foutmelding verschijnt. |
| **6** | Ik wacht 3 seconden op de automatische doorverwijzing. | Na 3 seconden word ik doorgestuurd naar Leverancier Details. Het veld Mobiel staat nog steeds op `06-34291234`. | Dat de gegevens niet zijn gewijzigd in de database en de originele gegevens getoond blijven. |

---

#### Testscenario: Server-side paginatie op Overzicht Leveranciers
**Gegeven:** Het systeem past server-side paginatie toe met maximaal 4 records per pagina.  
**Resultaat:** Pagina 1 toont 4 records, pagina 2 toont 2 records.  

| TestId | Ik doe | Ik zie | Ik verwacht |
|---|---|---|---|
| **7** | Ik navigeer naar `/wijzigen-leveranciers?page=1`. | Er worden 4 leveranciers getoond (*Venco*, *Astra Sweets*, *Haribo*, *Basset*) en 'Pagina 1 van 2 — Totaal 6 records'. | Dat maximaal 4 leveranciers getoond worden en Vorige disabled is. |
| **8** | Ik klik op paginanummer '2' of de knop 'Volgende »'. | Pagina 2 opent en toont 2 leveranciers (*De Bron*, *Quality Street*). Knop 'Volgende »' is disabled. | Dat pagina 2 exact 2 records toont en 'Volgende »' niet aanklikbaar is. |
| **9** | Ik klik op de knop '« Vorige' op pagina 2. | Ik keer terug naar pagina 1 met de eerste 4 leveranciers. | Dat de knop '« Vorige' mij terugbrengt naar pagina 1. |
