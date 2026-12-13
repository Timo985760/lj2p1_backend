# Testrapport: Jamin - Overzicht Allergenen (Opdracht 4)

**Naam tester:** Timo Swart  
**Naam ontwikkelaar:** Timo Swart  
**Datum:** 13-12-2026  
**Klas:** IO-SD-2509AB  

---

## Versietabel

| Versie | opmerkingen | Datum | Door |
|---|---|---|---|
| 0.1 | Ik heb de feature Overzicht Allergenen (BE-opdracht 04) van Timo Swart getest | 13-12-2026 | Timo Swart |

---

## Inhoud
1. Inleiding
2. Conclusies
   - User Story1: Overzicht Allergenen
   - Benoem bugs
   - Benoem ontbrekend scenario van bestaande user story
   - Benoem nieuwe user story (verbetervoorstel)

---

## Inleiding:
Dit document is opgesteld voor ontwikkelaars, product-owners, testers.  
In dit document worden de testresultaten besproken van de acceptatiecriteria van de User Stories en verbetervoorstellen voor **BE-opdracht 04: Overzicht Allergenen**.

---

## Conclusies:

### User Story1: Overzicht Allergenen

#### Benoem bugs
Benoem de bugs uit het testresultaat. Als het testresultaat van het happy of unhappy scenario afwijkt van het verwachte resultaat is het een bug.

##### Bugs: TestId 1
- **Ik doe:** Ik open Overzicht Allergenen en klik op pagina 2, waarna ik filter op het allergeen Soja en klik op het vraagteken bij Drop Ninja's.
- **Ik zie:** Bij een eerste testversie met een `INNER JOIN Magazijn` ontbrak het product Drop Ninja's volledig in het overzicht omdat product 14 geen voorraadregel heeft in de tabel `Magazijn`.
- **Ik verwacht:** Dat de Stored Procedure `sp_GetProductenMetAllergenenPaginated` gebruik maakt van een `LEFT JOIN Magazijn` zodat Drop Ninja's altijd zichtbaar is (met `Aantal Aanwezig = 0`). *(Inmiddels opgelost en geverifieerd via Unit Test 1 & Feature Test Scenario 03).*

##### Bugs: TestId 2
- **Ik doe:** Ik voeg in de database leverancier 7 (`Hom Ken Food`) toe en voer de bestaande testsuite van Opdracht 2 en 3 uit.
- **Ik zie:** Drie oudere tests faalden omdat zij hardcoded controleerden op 6 leveranciers in plaats van 7 leveranciers.
- **Ik verwacht:** Dat de regressietests worden bijgewerkt naar 7 leveranciers zodat de gehele testsuite (51/51 tests) slaagt. *(Inmiddels opgelost: 51 van 51 tests geslaagd, 549 assertions).*

##### Bugs: TestId 3
- **Ik doe:** Ik voer handmatig een niet-bestaand `allergeenId` in via de URL (`/overzicht-allergenen?allergeenId=999`).
- **Ik zie:** Zonder validatie in de provider werd een lege tabel getoond zonder toelichting aan de gebruiker.
- **Ik verwacht:** Dat `AllergeenProvider` valideert tegen de lijst met actieve allergenen en een duidelijke melding toont: *"Het geselecteerde allergeen is ongeldig. Alle producten met allergenen worden getoond."* *(Inmiddels opgelost en getest).*

*(Let op! Een bug betekent dat code niet goed is getest en gereviewd)*

---

#### Benoem ontbrekend scenario van bestaande user story
Benoem bevindingen die niet zijn opgenomen in de acceptatiecriteria van User Story1 (ontbrekende scenario’s).

##### [Scenario_04]:
**Resetten van de allergeenselectie en paginatie-behoud**  
- **Gegeven:** Ik bevind mij op het scherm Overzicht Allergenen en heb gefilterd op het allergeen Lactose  
- **Wanneer:** Ik op de knop "Toon alles" (of "-- Alle allergenen --" + "Maak Selectie") klik  
- **Dan:** Wordt het filter gereset en zie ik weer alle 13 product-allergeen combinaties gesorteerd A-Z over 4 pagina's (max. 4 per pagina)  
- **En:** Wordt de paginatie automatisch teruggezet naar pagina 1.

---

#### Benoem nieuwe user story (verbetervoorstel)

##### Feature: Direct bellen en noodmelding versturen naar leverancier
**Als** manager  
**Wil ik** op het scherm Overzicht Leverancier gegevens direct via een `tel:`-knop kunnen bellen of een allergeen-noodmelding per e-mail kunnen versturen  
**Zodat ik** bij een acuut allergeenincident nog sneller contact kan opnemen en de melding automatisch wordt gelogd.

##### Testscenario’s (acceptatiecriteria)

**Scenario: Succesvol starten van telefoongesprek met leverancier**  
Gegeven ik bevind mij op het scherm Overzicht Leverancier gegevens van Kruis Drop (De Bron)  
Wanneer ik op het mobiele nummer `06-34291234` klik  
Dan opent de standaard bel-applicatie met het juiste telefoonnummer vooraf ingevuld  
En kan ik de leverancier direct bellen.

**Scenario: Mislukt versturen noodmelding door ontbrekend e-mailadres**  
Gegeven ik bevind mij op het scherm Overzicht Leverancier gegevens van Hom Ken Food  
Wanneer ik op de knop "Verstuur noodmelding" klik terwijl er geen e-mailadres bekend is  
Dan wordt er geen e-mail verstuurd  
En zie ik de foutmelding "Er is geen e-mailadres bekend voor deze leverancier; neem telefonisch contact op via 06-23458477."
