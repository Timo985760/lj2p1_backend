# Testrapport - BE-opdracht 03 (Wijzigen Leverancier)

**Auteur:** Timo Swart  
**Studentnummer:** 985760  
**Klas:** IO-SD-2509AB  
**Datum uitvoering:** 25-11-2026  
**Project:** Jamin MVC Applicatie - BE-opdracht 03  

---

## 1. Samenvatting Testresultaten

Alle opgestelde testcases uit het **Testplan** (`TC-01` t/m `TC-04`) zijn uitgevoerd op de gerealiseerde applicatie en database `Jamin`. Zowel de handmatige browsertests als de geautomatiseerde PHPUnit Unit- en Feature-tests zijn **100% geslaagd**.

| Testcase ID | Omschrijving | Verwacht Resultaat | Daadwerkelijk Resultaat | Status |
|---|---|---|---|---|
| **TC-01** | User Story 01 - Scenario 01: Wijzigen leverancier *Astra Sweets* (`Mobiel: 06-39398825`, `Straatnaam: Den Dolderlaan`) | Melding *"De wijzigingen zijn doorgevoerd"*, na 3s redirect naar *Leverancier Details* met bijgewerkte waarden | Melding getoond, na 3s redirect naar `/wijzigen-leveranciers/2`, gegevens in `Leverancier` en `Contact` zijn bijgewerkt | **GESLAAGD (PASS)** |
| **TC-02** | User Story 01 - Scenario 02: Wijzigen leverancier *De Bron* (`Mobiel: 06-39398825`) | Melding *"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"*, na 3s redirect naar *Leverancier Details* zonder wijziging | Melding exact getoond, na 3s redirect naar `/wijzigen-leveranciers/5`, gegevens van *De Bron* zijn ongewijzigd gebleven (`06-34291234`) | **GESLAAGD (PASS)** |
| **TC-03** | Server-side Pagination (max 4 records op Overzicht Leveranciers + paginatie op alle overzichten) | Pagina 1 toont 4 records, Pagina 2 toont 2 records | `sp_GetLeveranciersPaginated(4, 0)` geeft 4 records op pagina 1 en `sp_GetLeveranciersPaginated(4, 4)` geeft 2 records op pagina 2 | **GESLAAGD (PASS)** |
| **TC-04** | Geautomatiseerde Unit Tests (`LeverancierUnitTest`) & Feature Tests (`WijzigenLeverancierTest`) | Alle PHPUnit assertions slagen zonder fouten | Alle Unit Tests en Feature Tests slagen (`OK / PASS`) | **GESLAAGD (PASS)** |

---

## 2. Gedetailleerde Bevindingen per Testcase

### 2.1 Bevindingen TC-01 (Scenario 01 - Astra Sweets)
* **Uitgevoerde stappen:** Ingelogd als Manager (`manager@jamin.nl`), geklikt op *Wijzigen Leveranciers*, op het pen-icoon geklikt bij *Astra Sweets* (`Id = 2`), op *Wijzig* geklikt, `Mobiel` gewijzigd naar `06-39398825` en `Straatnaam` gewijzigd naar `Den Dolderlaan`, en op *Sla op* geklikt.
* **Waarneming:** Stored Procedure `sp_UpdateLeverancier` werkt zowel tabel `Leverancier` als tabel `Contact` (`ContactId = 2`) bij inclusief `DatumGewijzigd = NOW(6)`. De groene melding `"De wijzigingen zijn doorgevoerd"` wordt direct getoond en na 3 seconden volgt de automatische redirect naar de detailpagina van *Astra Sweets*.
* **Eindoordeel:** **PASS**.

### 2.2 Bevindingen TC-02 (Scenario 02 - De Bron)
* **Uitgevoerde stappen:** Ingelogd als Manager (`manager@jamin.nl`), naar pagina 2 van *Overzicht Leveranciers* genavigeerd (`?page=2`), op het pen-icoon geklikt bij *De Bron* (`Id = 5`), op *Wijzig* geklikt, `Mobiel` aangepast naar `06-39398825` en op *Sla op* geklikt.
* **Waarneming:** Stored Procedure `sp_UpdateLeverancier` signaleert dat de wijziging voor *De Bron* geblokkeerd is (`Contact.IsActief = 0`) en retourneert `Success = 0`. De rode melding `"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"` verschijnt op het scherm. Na 3 seconden wordt de gebruiker doorgestuurd naar *Leverancier Details* van *De Bron*, waar `Mobiel` ongewijzigd op `06-34291234` staat.
* **Eindoordeel:** **PASS**.

### 2.3 Bevindingen TC-03 & TC-04 (Paginatie & Unit Tests)
* **Uitgevoerde stappen:** Uitvoeren van `php artisan test` voor `tests/Unit/LeverancierUnitTest.php` en `tests/Feature/WijzigenLeverancierTest.php` (evenals regressietests `MagazijnTest` en `LeverancierTest`).
* **Waarneming:**
  * Unit Test 1 (`test_unit_pagination_returns_max_four_records_per_page`) verifieert dat pagina 1 exact 4 leveranciers bevat en pagina 2 exact 2 leveranciers bevat.
  * Unit Test 2 (`test_unit_update_leverancier_succeeds_for_astra_sweets_and_fails_for_de_bron`) verifieert op model-/provider-niveau dat *Astra Sweets* (`true`) wel wordt gewijzigd en *De Bron* (`false`) niet wordt gewijzigd.
* **Eindoordeel:** **PASS**.

---

## 3. Conclusie

De user story **Wijzigen leverancier** (inclusief beide scenario's, de 7 database-tabellen met relaties en systeemvelden, de MySQL Stored Procedures via PDO, server-side paginatie en de 2 Unit Tests) voldoet volledig aan alle specificaties en acceptatiecriteria van **BE-opdracht 03**.
