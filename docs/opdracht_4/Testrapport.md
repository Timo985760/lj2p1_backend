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

**Bugs: Geen bugs gevonden**
- **Resultaat:** Tijdens het functioneel testen van Scenario_01 (filteren op Lactose + server-side paginatie max. 4), Scenario_02 (Kruis Drop -> De Bron met adresgegevens) en Scenario_03 (Soja -> Drop Ninja's -> Hom Ken Food met melding *"Er zijn geen adresgegevens bekent"*) zijn er **geen bugs** gevonden.
- **Geautomatiseerde tests:** Alle **51 PHPUnit Unit- en Feature Tests** (549 assertions), inclusief de 2 verplichte Unit Tests in `AllergeenUnitTest`, zijn zonder fouten geslaagd.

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
