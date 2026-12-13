# Testrapport: Jamin - Wijzigen Leverancier (Opdracht 3)

**Naam tester:** Timo Swart  
**Naam ontwikkelaar:** Timo Swart  
**Datum:** 29-11-2026  
**Klas:** IO-SD-2509AB  

---

## Versietabel

| Versie | opmerkingen | Datum | Door |
|---|---|---|---|
| 0.1 | Ik heb de feature Wijzigen Leverancier van Opdracht 3 getest | 29-11-2026 | Timo Swart |

---

## Inhoud
1. [Inleiding](#inleiding)
2. [Conclusies](#conclusies)
   - [User Story1: Wijzigen leverancier](#user-story1-wijzigen-leverancier)
   - [Benoem bugs](#benoem-bugs)
   - [Benoem ontbrekend scenario van bestaande user story](#benoem-ontbrekend-scenario-van-bestaande-user-story)
   - [Benoem nieuwe user story (verbetervoorstel)](#benoem-nieuwe-user-story-verbetervoorstel)

---

## Inleiding:
Dit document is opgesteld voor ontwikkelaars, product-owners, testers.  
In dit document worden de testresultaten besproken van de acceptatiecriteria van de User Stories en verbetervoorstellen voor **BE-opdracht 03: Wijzigen leverancier**.

---

## Conclusies:

### User Story1: Wijzigen leverancier

#### Benoem bugs
Benoem de bugs uit het testresultaat. Als het testresultaat van het happy of unhappy scenario afwijkt van het verwachte resultaat is het een bug.

##### Bugs: TestId 1
- **Ik doe:** Ik voer in het invoerveld `Mobiel` een string van meer dan 15 tekens in (bijvoorbeeld `06-393988251234567890123`).
- **Ik zie:** De database genereerde een onafgevangen SQL string truncation exception omdat het veld `Mobiel` in MySQL is gedefinieerd als `VARCHAR(15)`.
- **Ik verwacht:** Dat het formulier client-side en server-side valideert op `max:15` en een duidelijke validatiefoutmelding toont: *"Het veld Mobiel mag maximaal 15 tekens bevatten."*

##### Bugs: TestId 2
- **Ik doe:** Ik vraag via de URL een negatief paginanummer op (`/wijzigen-leveranciers?page=-1`).
- **Ik zie:** De database Stored Procedure `sp_GetLeveranciersPaginated` gaf een syntaxisfout op `OFFSET -4`.
- **Ik verwacht:** Dat de controller de invoer sanitizeert met `max(1, (int) $request->query('page', 1))` zodat altijd minimaal pagina 1 wordt geladen. *(Inmiddels opgelost in LeverancierController).*

##### Bugs: TestId 3
- **Ik doe:** Ik klik tijdens het opslaan meerdere keren zeer snel achter elkaar op de knop 'Sla Op'.
- **Ik zie:** Er worden dubbele POST-requests verstuurd naar de backend voordat de 3-seconden afteltimer en redirect zijn geactiveerd.
- **Ik verwacht:** Dat de knop direct wordt uitgeschakeld (`disabled={processing}`) en een laad-indicator toont zodra het formulier wordt verzonden.

*(Let op! Een bug betekent dat code niet goed is getest en gereviewd)*

---

#### Benoem ontbrekend scenario van bestaande user story
Benoem bevindingen die niet zijn opgenomen in de acceptatiecriteria van User Story1 (ontbrekende scenario’s).

##### [Scenario_03]:
**Paginanummer buiten bereik fallback**  
**Gegeven:** Ik bevind mij op de pagina Overzicht Leveranciers (`/wijzigen-leveranciers`)  
**Wanneer:** Ik handmatig een paginanummer opvraag dat groter is dan het totaal aantal pagina's (bijv. `?page=99`)  
**Dan:** Toont het systeem een melding *"Geen leveranciers gevonden op deze pagina"*  
**En:** Biedt het systeem een knop of link om direct terug te keren naar pagina 1.  

---

#### Benoem nieuwe user story (verbetervoorstel)

##### Feature: Automatische adresvalidatie via postcode en huisnummer
**Als** manager  
**Wil ik** dat bij het invoeren van postcode en huisnummer de straatnaam en vestigingsplaats automatisch worden aangevuld via een adres-API  
**Zodat** ik minder handmatige invoer hoef te doen en typefouten in leveranciersadressen worden voorkomen.  

##### Testscenario’s (acceptatiecriteria)

###### Scenario: Succesvol automatisch aanvullen adresgegevens
**Gegeven** ik bevind mij op het formulier Wijzig Leveranciergegevens  
**En** ik voer een geldige postcode (bijv. `1067RC`) en huisnummer (`2`) in  
**Wanneer** het adres-zoekveld de gegevens heeft gevalideerd  
**Dan** worden de velden Straatnaam (`Den Dolderlaan`) en Stad (`Utrecht`) automatisch ingevuld  
**En** kan ik het formulier direct foutloos opslaan.  

###### Scenario: Mislukt automatisch aanvullen door niet-bestaande postcode
**Gegeven** ik bevind mij op het formulier Wijzig Leveranciergegevens  
**Wanneer** ik een ongeldige of niet-bestaande postcode invoer (bijv. `9999ZZ`)  
**Dan** zie ik een melding *"Adres niet gevonden op basis van postcode en huisnummer"*  
**En** blijven de velden Straatnaam en Stad handmatig bewerkbaar door de manager.  
