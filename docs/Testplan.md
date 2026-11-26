# Testplan - BE-opdracht 03 (Wijzigen Leverancier)

**Auteur:** Timo Swart  
**Studentnummer:** 985760  
**Klas:** IO-SD-2509AB  
**Datum:** 04-11-2026  
**Project:** Jamin MVC Applicatie - BE-opdracht 03  

---

## 1. Inleiding & Testdoel

Dit testplan beschrijft de functionele systeemtests (acceptatietests) en geautomatiseerde unit-/feature-tests voor **User Story 01: Wijzigen leverancier** van **BE-opdracht 03**.  
Het doel is te verifiëren dat:
1. Een ingelogde Manager via de Manager homepage naar het scherm **Overzicht Leveranciers** (`Wireframe-02`) kan navigeren.
2. Op het scherm **Overzicht Leveranciers** server-side pagination is toegepast met maximaal **4 records per pagina**.
3. **Scenario 01 (Astra Sweets):** De manager de gegevens (`Mobiel: 06-39398825` en `Straatnaam: Den Dolderlaan`) succesvol kan wijzigen, de melding *"De wijzigingen zijn doorgevoerd"* te zien krijgt en na 3 seconden terugkeert naar **Leverancier Details** (`Wireframe-03`).
4. **Scenario 02 (De Bron):** Bij het wijzigen van `Mobiel: 06-39398825` voor leverancier **De Bron** een technische storing optreedt met de exacte melding *"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"*, waarna de gebruiker na 3 seconden terugkeert naar **Leverancier Details** zonder dat de gegevens zijn aangepast.
5. De twee geautomatiseerde **Unit Tests** en **Feature Tests** slagen via PHPUnit.

---

## 2. Testomgeving & Randvoorwaarden

* **Besturingssysteem:** Windows 11
* **Webserver & Runtime:** PHP 8.3+ / Laravel MVC Framework
* **Database:** MySQL (`Jamin`) geladen met `db/jamin.sql` en `db/stored_procedures.sql`
* **Testaccount Manager:** `manager@jamin.nl` / wachtwoord: `password` (rol: `Manager`)
* **Testaccount Magazijnmedewerker:** `magazijn@jamin.nl` / wachtwoord: `password` (rol: `Magazijnmedewerker`)

---

## 3. Testformulieren

### Testformulier 01: User Story 01 - Scenario 01 (Leveranciergegevens succesvol wijzigen - Astra Sweets)

| Veld | Beschrijving |
|---|---|
| **Testcase ID** | TC-01 |
| **User Story** | User Story 01: Wijzigen leverancier |
| **Scenario** | Scenario_01: Ik kan leveranciergegevens wijzigen |
| **Precondities** | Database `Jamin` is geïnitialiseerd met de 7 specificatietabellen. Gebruiker is ingelogd als Manager (`manager@jamin.nl`). |

| Stap | Actie / Handeling | Testdata | Verwacht Resultaat |
|---|---|---|---|
| 1 | Ga naar de Manager homepage (`/dashboard`) en klik op de link **Wijzigen Leveranciers** (`Wireframe-01`). | - | Pagina **Overzicht Leveranciers** (`Wireframe-02`) wordt geopend op `/wijzigen-leveranciers`. |
| 2 | Controleer het aantal getoonde leveranciers op pagina 1. | `page=1` | Er worden maximaal **4 leveranciers** getoond (`Venco`, `Astra Sweets`, `Haribo`, `Basset`) en paginatieknoppen naar pagina 2 zijn zichtbaar. |
| 3 | Klik op het **pen-icoon** in de kolom *Leverancier Details* bij **Astra Sweets**. | `LeverancierId = 2` | Pagina **Leverancier Details** (`Wireframe-03`) opent met de gegevens van *Astra Sweets* (`Mobiel: 06-39398734`, `Straatnaam: Den Dolderpad`). |
| 4 | Klik op de knop **Wijzig**. | - | Pagina **Wijzig Leveranciergegevens** (`Wireframe-04`) opent met een vooraf ingevuld formulier van *Astra Sweets*. |
| 5 | Wijzig het veld **Mobiel** en het veld **Straatnaam** en klik op **Sla op**. | `Mobiel = 06-39398825`<br>`Straatnaam = Den Dolderlaan` | De melding **"De wijzigingen zijn doorgevoerd"** verschijnt op het scherm. |
| 6 | Wacht 3 seconden. | `Timer = 3s` | De pagina stuurt na 3 seconden automatisch door naar **Leverancier Details** van *Astra Sweets* en toont `Mobiel: 06-39398825` en `Straatnaam: Den Dolderlaan`. |

---

### Testformulier 02: User Story 01 - Scenario 02 (Leveranciergegevens wijzigen mislukt - De Bron)

| Veld | Beschrijving |
|---|---|
| **Testcase ID** | TC-02 |
| **User Story** | User Story 01: Wijzigen leverancier |
| **Scenario** | Scenario_02: Ik kan niet leveranciergegevens wijzigen |
| **Precondities** | Database `Jamin` is geïnitialiseerd. Gebruiker is ingelogd als Manager (`manager@jamin.nl`). |

| Stap | Actie / Handeling | Testdata | Verwacht Resultaat |
|---|---|---|---|
| 1 | Klik op de link **Wijzigen Leveranciers** op de Manager homepage (`Wireframe-01`). | - | Pagina **Overzicht Leveranciers** (`Wireframe-02`) opent met server-side pagination (max 4 records op pagina 1). |
| 2 | Klik in de paginatiebalk op pagina **2** (of **Volgende**). | `page=2` | Pagina 2 toont de overige 2 leveranciers: **De Bron** en **Quality Street**. |
| 3 | Klik op het **pen-icoon** in de kolom *Leverancier Details* bij **De Bron**. | `LeverancierId = 5` | Pagina **Leverancier Details** (`Wireframe-03`) van *De Bron* wordt getoond (`Mobiel: 06-34291234`, `Straatnaam: Leon van Bonstraat`). |
| 4 | Klik op de knop **Wijzig**. | - | Pagina **Wijzig Leveranciergegevens** (`Wireframe-04`) opent met alle te wijzigen velden van *De Bron*. |
| 5 | Verander het veld **Mobiel** en klik op de knop **Sla op**. | `Mobiel = 06-39398825` | De foutmelding **"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"** wordt getoond. |
| 6 | Wacht 3 seconden. | `Timer = 3s` | De gebruiker wordt na 3 seconden automatisch doorgestuurd naar **Leverancier Details** van *De Bron*. Het veld `Mobiel` staat nog steeds op de originele waarde `06-34291234`. |

---

### Testformulier 03: Server-side Pagination op Overzichtspagina's

| Veld | Beschrijving |
|---|---|
| **Testcase ID** | TC-03 |
| **Onderdeel** | Requirement 8 & Stap 14: Server-side pagination (max 4 records op Overzicht Leveranciers) |
| **Precondities** | Er staan 6 actieve leveranciers in de tabel `Leverancier`. |

| Stap | Actie / Handeling | Testdata | Verwacht Resultaat |
|---|---|---|---|
| 1 | Open `/wijzigen-leveranciers?page=1`. | `page = 1`, `perPage = 4` | Toont exact 4 records (record 1 t/m 4) en geeft `currentPage = 1`, `totalPages = 2`, `total = 6` terug. |
| 2 | Open `/wijzigen-leveranciers?page=2`. | `page = 2`, `perPage = 4` | Toont exact 2 records (record 5 t/m 6: *De Bron* en *Quality Street*) en geeft `currentPage = 2`, `totalPages = 2` terug. |

---

### Testformulier 04: Geautomatiseerde Unit Tests (OOP Class Methods)

| Veld | Beschrijving |
|---|---|
| **Testcase ID** | TC-04 |
| **Onderdeel** | Requirement 5 & Stap 7: 2 Unit Tests voor class-methods |
| **Testbestand** | `tests/Unit/LeverancierUnitTest.php` |

| Unit Test | Geteste Class & Method | Input / Testdata | Verwacht Resultaat |
|---|---|---|---|
| **Unit Test 1** | `LeverancierProvider::paginateArray()` & `LeverancierModel::getLeveranciersPaginated()` | Pagina 1 (`perPage = 4`) en Pagina 2 (`perPage = 4`) op collectie van 6 leveranciers | Pagina 1 retourneert exact 4 records; Pagina 2 retourneert exact 2 records; metadata `totalPages = 2`, `total = 6`. |
| **Unit Test 2** | `LeverancierModel::updateLeverancier()` | Scenario 01 (`Astra Sweets`, `Id = 2`, `Mobiel = 06-39398825`, `Straat = Den Dolderlaan`) vs Scenario 02 (`De Bron`, `Id = 5`, `Mobiel = 06-39398825`) | Retourneert `true` voor *Astra Sweets* (gegevens in DB bijgewerkt) en retourneert `false` voor *De Bron* (gegevens in DB ongewijzigd). |
