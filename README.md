# BE-opdracht 01, 02 & 03 - Magazijn & Leveranciers Jamin

**Student:** Timo Swart  
**Studentnummer:** 985760  
**Klas:** IO-SD-2509AB  
**Vak:** Backend Development  
**Framework:** Laravel MVC, OOP, Stored Procedures & PDO  
**Database:** `Jamin` (MySQL)

---

## Inhoudsopgave
1. [Inleiding & Architectuur](#inleiding--architectuur)
2. [Gerealiseerde User Stories (Opdracht 3)](#gerealiseerde-user-stories-opdracht-3)
3. [Gerealiseerde User Stories (Opdracht 1 & 2)](#gerealiseerde-user-stories-opdracht-1--2)
4. [Database, Stored Procedures & Documentatie](#database-stored-procedures--documentatie)
5. [Inloggegevens](#inloggegevens)
6. [Unit Tests & Feature Tests](#unit-tests--feature-tests)
7. [Opgeleverde Documenten Checklist](#opgeleverde-documenten-checklist)

---

## Inleiding & Architectuur

Deze webapplicatie is gerealiseerd volgens de strikte eisen van **BE-opdracht 01, 02 en 03**:
- **MVC-Framework & Service Providers:** Scheiding tussen `Controller`, `Provider`, `Model` en `View` (Inertia React).
- **OOP (Object-Oriented Programming):** Getypeerde classes (`LeverancierController`, `LeverancierProvider`, `LeverancierModel`, `MagazijnController`, `MagazijnProvider`, `MagazijnModel`) met Dependency Injection.
- **Stored Procedures & PDO:** Alle database-operaties voor leveranciers en leveringen roepen MySQL Stored Procedures aan (`CALL sp_...`) via native PHP `PDO` prepared statements (`PDO::prepare`, `bindValue`, `execute`, `PDO::FETCH_OBJ`, `closeCursor`).
- **Server-side Pagination:** Op het scherm **Overzicht Leveranciers** (`/wijzigen-leveranciers`) is server-side pagination toegepast met maximaal **4 records per pagina** via `sp_GetLeveranciersPaginated` en `sp_GetLeveranciersCount`. Tevens is paginatie toegepast op alle overige overzichtspagina's waar meerdere records worden getoond.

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
| **Opdracht 3** (Wijzigen Leverancier) | `db/opdracht_3/jamin.sql`, `db/opdracht_3/stored_procedures.sql` | `docs/opdracht_3/` (Klassendiagram, DB Specificatie, Testplan, Testrapport in `.md`, `.docx` en `.drawio`) | `opdracht_3` / `main` |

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

## Opgeleverde Documenten Checklist (BE-opdracht 03)

- [x] **1. Class-diagram (klasse-diagram):** `docs/opdracht_3/Class Diagram.md` & `docs/opdracht_3/Klassendiagram.drawio`
- [x] **2. Create-script van de database (7 tabellen + data + relaties):** `db/opdracht_3/jamin.sql` & `db/jamin.sql`
- [x] **3. Database specificatie tabel:** `docs/opdracht_3/Database Specificatie Tabel.md` & `docs/opdracht_3/Database specificatie tabel.docx`
- [x] **4. Create-scripts van de stored procedures:** `db/opdracht_3/stored_procedures.sql` & `db/stored_procedures.sql`
- [x] **5. 2 Unit-tests voor class-methods:** `tests/Unit/LeverancierUnitTest.php`
- [x] **6. Ingevuld Testplan:** `docs/opdracht_3/Testplan.md` & `docs/opdracht_3/Testplan.docx`
- [x] **7. Ingevuld Testrapport:** `docs/opdracht_3/Testrapport.md` & `docs/opdracht_3/Testrapport.docx`
- [x] **8. Server-side Pagination (max 4 records op Overzicht Leveranciers + paginatie op alle overzichten)**
