# Database Specificatie Tabel - Magazijn Jamin (BE-opdracht 03)

**Auteur:** Timo Swart  
**Klas:** IO-SD-2509AB  
**Datum:** 29-11-2026  
**Opdracht:** BE-opdracht 03 - Realiseren en testen van User Stories (Wijzigen Leverancier)  
**Database:** `Jamin` (MySQL)  

---

## Product

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| Naam | VARCHAR | 50 | No |  |
| Barcode | VARCHAR | 13 | No |  |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## Allergeen

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| Naam | VARCHAR | 50 | No |  |
| Omschrijving | VARCHAR | 255 | No |  |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## Contact

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK (Stamtabel Opdracht 3) |
| Straat | VARCHAR | 100 | No |  |
| Huisnummer | VARCHAR | 10 | No |  |
| Postcode | VARCHAR | 10 | No |  |
| Stad | VARCHAR | 50 | No |  |
| IsActief | BIT | 1 | No | Default 1 (Id 5 = 0 voor Scenario 02) |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## Leverancier

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| Naam | VARCHAR | 50 | No |  |
| ContactPersoon | VARCHAR | 50 | No |  |
| LeverancierNummer | VARCHAR | 20 | No |  |
| Mobiel | VARCHAR | 15 | No |  |
| ContactId | INT |  | Yes | FK(Contact) ON DELETE SET NULL |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## Magazijn

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| ProductId | INT |  | No | FK(Product) ON DELETE CASCADE |
| VerpakkingsEenheid | DECIMAL | 4,1 | No | In kg |
| AantalAanwezig | INT |  | Yes | Default NULL |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## ProductPerAllergeen

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| ProductId | INT |  | No | FK(Product) ON DELETE CASCADE |
| AllergeenId | INT |  | No | FK(Allergeen) ON DELETE CASCADE |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---

## ProductPerLeverancier

| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
|---|---|---|---|---|
| Id | INT |  | No | PK |
| LeverancierId | INT |  | No | FK(Leverancier) ON DELETE CASCADE |
| ProductId | INT |  | No | FK(Product) ON DELETE CASCADE |
| DatumLevering | DATE |  | No |  |
| Aantal | INT |  | No |  |
| DatumEerstVolgendeLevering | DATE |  | Yes | Default NULL |
| IsActief | BIT | 1 | No | Default 1 |
| Opmerking | VARCHAR | 250 | Yes | Default NULL |
| DatumAangemaakt | DATETIME | 6 | No | Default NOW(6) |
| DatumGewijzigd | DATETIME | 6 | No | Default NOW(6) |

---
