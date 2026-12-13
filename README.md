# BE-opdracht 01, 02, 03 & 04 - Magazijn, Leveranciers & Allergenen Jamin

**Student:** Timo Swart  
**Studentnummer:** 985760  
**Klas:** IO-SD-2509AB  
**Vak:** Backend Development  
**Framework:** Laravel MVC, OOP, Stored Procedures & PDO  
**Database:** `Jamin` (MySQL)

---

## Inhoudsopgave
1. [Inleiding & Architectuur](#inleiding--architectuur)
2. [Gerealiseerde User Stories (Opdracht 4)](#gerealiseerde-user-stories-opdracht-4)
3. [Gerealiseerde User Stories (Opdracht 3)](#gerealiseerde-user-stories-opdracht-3)
4. [Gerealiseerde User Stories (Opdracht 1 & 2)](#gerealiseerde-user-stories-opdracht-1--2)
5. [Database, Stored Procedures & Documentatie](#database-stored-procedures--documentatie-opgesplitst-per-opdracht)
6. [Inloggegevens](#inloggegevens)
7. [Unit Tests & Feature Tests](#unit-tests--feature-tests)
8. [Opgeleverde Documenten Checklist](#opgeleverde-documenten-checklist-be-opdracht-04)

---

## Inleiding & Architectuur

Deze webapplicatie is gerealiseerd volgens de strikte eisen van **BE-opdracht 01, 02 en 03**:
- **MVC-Framework & Service Providers:** Scheiding tussen `Controller`, `Provider`, `Model` en `View` (Inertia React).
- **OOP (Object-Oriented Programming):** Getypeerde classes (`LeverancierController`, `LeverancierProvider`, `LeverancierModel`, `MagazijnController`, `MagazijnProvider`, `MagazijnModel`) met Dependency Injection.
- **Stored Procedures & PDO:** Alle database-operaties voor leveranciers en leveringen roepen MySQL Stored Procedures aan (`CALL sp_...`) via native PHP `PDO` prepared statements (`PDO::prepare`, `bindValue`, `execute`, `PDO::FETCH_OBJ`, `closeCursor`).
- **Server-side Pagination:** Op het scherm **Overzicht Leveranciers** (`/wijzigen-leveranciers`) is server-side pagination toegepast met maximaal **4 records per pagina** via `sp_GetLeveranciersPaginated` en `sp_GetLeveranciersCount`. Tevens is paginatie toegepast op alle overige overzichtspagina's waar meerdere records worden getoond.

---

## Gerealiseerde User Stories (Opdracht 4)

### User Story 01: Overzicht Allergenen
*Als manager wil ik een overzicht kunnen zien van producten die allergenen bevatten en informatie over de leverancier zodat ik snel de leverancier kan bellen als er een noodgeval is met betrekking tot het allergeen.*

* **Scenario 01 (Filteren op Lactose + Server-side Pagination max 4):**
  - Log in als Manager (`manager@jamin.nl` / `password`) en klik op **Overzicht Allergenen** op de homepage (`Wireframe-01`).
  - Op **Overzicht Allergenen** (`Wireframe-02`) staan alle producten met allergenen gesorteerd A-Z met server-side paginatie (max 4 per pagina).
  - Selecteer **Lactose** in de keuzelijst en klik op **Maak Selectie** -> uitsluitend `Honingdrop`, `Kruis Drop` en `Zoute Ruitjes` worden getoond.
* **Scenario 02 (Leverancier gegevens met adres — Kruis Drop):**
  - Klik na selectie van **Lactose** op het **vraagteken (`?`)** bij **Kruis Drop**.
  - Op **Overzicht Leverancier gegevens** (`Wireframe-03`) verschijnen alle gegevens van **De Bron** (`Remco Veenstra`, `06-34291234`, `Lunteren`, `Leon van Bonstraat`, `213`).
* **Scenario 03 (Leverancier gegevens zonder adres — Drop Ninja's):**
  - Selecteer **Soja** in de keuzelijst, klik op **Maak Selectie** en klik op het **vraagteken (`?`)** bij **Drop Ninja's**.
  - Op **Overzicht Leverancier gegevens** (`Wireframe-04`) verschijnen de gegevens van **Hom Ken Food** (`Hom Ken`, `06-23458477`) met over de adreskolommen de mededeling **"Er zijn geen adresgegevens bekent"**.

---

## Gerealiseerde User Stories (Opdracht 3)

### User Story 01: Wijzigen leverancier
*Als manager wil ik leveranciergegevens kunnen wijzigen zodat ik alle leveranciergegevens up-to-date kan houden.*

* **Scenario 01 (Astra Sweets - Id 2):**
  - Log in als Manager (`manager@jamin.nl` / `password`) en klik op de link **Wijzigen Leveranciers** op de Manager homepage (`Wireframe-01`).
  - Op **Overzicht Leveranciers** (`Wireframe-02`, max 4 records per pagina) klik je op het **pen-icoon** in de kolom *Leverancier Details* bij **Astra Sweets**.
  - Op **Leverancier Details** (`Wireframe-03`) klik je op de knop **Wijzig**.
  - Op **Wijzig Leveranciergegevens** (`Wireframe-04`) wijzig je `Mobiel` naar `06-39398825` en `Straatnaam` naar `Den Dolderlaan` en klik je op **Sla Op**.
  - De melding **"De wijzigingen zijn doorgevoerd"** verschijnt en na **3 seconden** word je doorgestuurd naar **Leverancier Details** van *Astra Sweets* met de bijgewerkte gegevens.
* **Scenario 02 (De Bron - Id 5):**
  - Navigeer via de paginatie naar pagina **2** van **Overzicht Leveranciers** (`Wireframe-02`) en klik op het **pen-icoon** bij **De Bron**.
  - Klik op **Wijzig**, verander `Mobiel` in `06-39398825` en klik op **Sla Op**.
  - De foutmelding **"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"** verschijnt en na **3 seconden** word je doorgestuurd naar **Leverancier Details** van *De Bron* (waar de gegevens ongewijzigd zijn gebleven).

---

## Gerealiseerde User Stories (Opdracht 1 & 2)

* **Opdracht 2 - User Story 01:** Overzicht leveranciers met het aantal verschillende producten aflopend gesorteerd (`/leveranciers`) en detailscherm *Geleverde producten* (`/leveranciers/{id}/producten`) met 3-seconden redirect bij *Quality Street*.
* **Opdracht 2 - User Story 02:** Toevoegen nieuwe productlevering (`/leveranciers/{levId}/producten/{prodId}/levering`) met voorraadverhoging voor *Mintnopjes* (`Venco`) en 4-seconden foutmelding voor inactief product *Winegums* (`Basset`).
* **Opdracht 1 - User Story 01 & 02:** Overzicht Magazijn Jamin (`/magazijn`), Leveringsinformatie en Allergeneninformatie.

---

## Database, Stored Procedures & Documentatie (Opgesplitst per Opdracht)

Alle database-scripts en documenten zijn overzichtelijk opgesplitst per opdracht (en de volledige actuele versie voor Laravel-migraties/seeders staat direct in `db/`):

### Actuele applicatie-database
- `db/jamin.sql` — Volledige Jamin-database (7 tabellen + data + stored procedures)
- `db/stored_procedures.sql` — Alle MySQL Stored Procedures (Opdracht 2 & 3)

### Per opdracht opgesplitst
| Opdracht | Database scripts | Documentatie | Git Branch |
|---|---|---|---|
| **Opdracht 1** (Magazijn & Allergenen) | `db/opdracht_1/jamin.sql` | `docs/opdracht_1/Database Specificatie Tabel.md` | `opdracht_1` |
| **Opdracht 2** (Leveranciers & Leveringen) | `db/opdracht_2/jamin.sql`, `db/opdracht_2/stored_procedures.sql` | `docs/opdracht_2/Database Specificatie Tabel.md` | `opdracht_2` |
| **Opdracht 3** (Wijzigen Leverancier) | `db/opdracht_3/jamin.sql`, `db/opdracht_3/stored_procedures.sql` | `docs/opdracht_3/` (Klassendiagram, DB Specificatie, Testplan, Testrapport in `.md`, `.docx` en `.drawio`) | `opdracht_3` |
| **Opdracht 4** (Overzicht Allergenen) | `db/opdracht_4/jamin.sql`, `db/opdracht_4/stored_procedures.sql` | `docs/opdracht_4/` (Klassendiagram, DB Specificatie, Testplan, Testrapport, Unit Test screenshot) | `opdracht_4` / `main` |

---

## Inloggegevens

| Rol | E-mailadres | Wachtwoord |
|---|---|---|
| **Manager** (Opdracht 3) | `manager@jamin.nl` | `password` |
| **Magazijnmedewerker** (Opdracht 1 & 2) | `magazijn@jamin.nl` | `password` |

---

## Unit Tests & Feature Tests

Voer de volledige testsuite (inclusief de 2 Unit Tests in `tests/Unit/LeverancierUnitTest.php`) uit met:
```bash
php artisan test
```

---

## Opgeleverde Documenten Checklist (BE-opdracht 04)

- [x] **1. Class-diagram (klasse-diagram):** `docs/opdracht_4/Class Diagram.md` & `docs/opdracht_4/Klassendiagram.drawio`
- [x] **2. Create-script van de database (7 tabellen + data + relaties + systeemvelden):** `db/opdracht_4/jamin.sql` & `db/jamin.sql`
- [x] **3. Create-script van de stored procedures:** `db/opdracht_4/stored_procedures.sql` & `db/stored_procedures.sql`
- [x] **4. Database specificatie tabel:** `docs/opdracht_4/Database Specificatie Tabel.md` & `docs/opdracht_4/Database specificatie tabel.docx`
- [x] **5. 2 Unit-tests voor class-methods + screenshot:** `tests/Unit/AllergeenUnitTest.php` & `docs/opdracht_4/unit_test_resultaat.png`
- [x] **6. Ingevuld Testplan:** `docs/opdracht_4/Testplan.md` & `docs/opdracht_4/Testplan.docx`
- [x] **7. Ingevuld Testrapport:** `docs/opdracht_4/Testrapport.md` & `docs/opdracht_4/Testrapport.docx`
- [x] **8. Server-side Pagination (max 4 records op Overzicht Allergenen + paginatie op alle overzichten)**
