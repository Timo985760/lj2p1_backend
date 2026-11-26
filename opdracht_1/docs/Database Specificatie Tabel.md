# Database Specificatie Tabel - Magazijn Jamin (BE-opdracht 03)

**Auteur:** Timo Swart  
**Klas:** IO-SD-2509AB  
**Datum:** 04-11-2026  
**Opdracht:** BE-opdracht 03 - Realiseren en testen van User Stories (Wijzigen Leverancier)  
**Database:** `Jamin`  

---

## 1. Stamtabellen (Tabellen zonder Foreign Keys)

### Tabel 1: Product
Bevat alle unieke snoep- en drop-producten van Jamin.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Uniek productnummer |
| **Naam** | VARCHAR | 50 | NOT NULL | - | | Naam van het product |
| **Barcode** | VARCHAR | 13 | NOT NULL | - | | 13-cijferige EAN-barcode |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief (`Winegums` = 0) |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

### Tabel 2: Allergeen
Bevat alle geregistreerde allergenen.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Uniek allergeennummer |
| **Naam** | VARCHAR | 50 | NOT NULL | - | | Naam van het allergeen (bijv. Gluten, Lactose) |
| **Omschrijving** | VARCHAR | 255 | NOT NULL | - | | Toelichting op het allergeen |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

### Tabel 3: Contact
Bevat de adresgegevens (straat, huisnummer, postcode, stad) van de leveranciers (toegevoegd in Opdracht 3).

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Uniek contact-/adresnummer |
| **Straat** | VARCHAR | 100 | NOT NULL | - | | Straatnaam van de leverancier |
| **Huisnummer** | VARCHAR | 10 | NOT NULL | - | | Huisnummer (inclusief eventuele toevoeging) |
| **Postcode** | VARCHAR | 10 | NOT NULL | - | | Postcode van de vestiging (bijv. `1067RC`) |
| **Stad** | VARCHAR | 50 | NOT NULL | - | | Vestigingsplaats / stad (bijv. `Utrecht`) |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief (`Id 5 / De Bron` = 0) |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

## 2. Koppeltabellen (Tabellen met één of meerdere Foreign Keys)

### Tabel 4: Leverancier
Bevat de bedrijfs- en contactpersoongegevens van alle leveranciers van Jamin (inclusief `Quality Street`) en verwijst via `ContactId` naar tabel `Contact`.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Uniek leverancier-ID |
| **Naam** | VARCHAR | 50 | NOT NULL | - | | Bedrijfsnaam leverancier (bijv. Venco, Astra Sweets, De Bron) |
| **ContactPersoon** | VARCHAR | 50 | NOT NULL | - | | Volledige naam van de contactpersoon |
| **LeverancierNummer** | VARCHAR | 20 | NOT NULL | - | | Zakelijk leveranciernummer (bijv. `L1029284315`) |
| **Mobiel** | VARCHAR | 15 | NOT NULL | - | | Mobiel telefoonnummer (bijv. `06-39398734`) |
| **ContactId** | INT UNSIGNED | - | NULL | NULL | **FK** | Verwijst naar `Contact.Id` (`ON DELETE SET NULL`) |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

### Tabel 5: Magazijn
Koppelt de producten aan de fysieke voorraad en verpakkingseenheden in het magazijn.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Unieke magazijnregel |
| **ProductId** | INT UNSIGNED | - | NOT NULL | - | **FK** | Verwijst naar `Product.Id` (`ON DELETE CASCADE`) |
| **VerpakkingsEenheid** | DECIMAL | 4,1 | NOT NULL | - | | Gewicht per verpakkingseenheid in kilogrammen (kg) |
| **AantalAanwezig** | INT | - | NULL | NULL | | Huidig aantal eenheden op voorraad (`NULL` = niet voorradig) |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

### Tabel 6: ProductPerAllergeen
Koppeltabel voor de veel-op-veel (n:m) relatie tussen `Product` en `Allergeen`.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Unieke koppel-id |
| **ProductId** | INT UNSIGNED | - | NOT NULL | - | **FK** | Verwijst naar `Product.Id` (`ON DELETE CASCADE`) |
| **AllergeenId** | INT UNSIGNED | - | NOT NULL | - | **FK** | Verwijst naar `Allergeen.Id` (`ON DELETE CASCADE`) |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

### Tabel 7: ProductPerLeverancier
Koppeltabel voor de veel-op-veel (n:m) relatie tussen `Product` en `Leverancier` met leveringshistorie.

| Veldnaam | Datatype | Lengte | Nullable | Default | Sleutel | Omschrijving |
|---|---|---|---|---|---|---|
| **Id** | INT UNSIGNED | - | NOT NULL | AUTO_INCREMENT | **PK** | Unieke leveringsregel |
| **LeverancierId** | INT UNSIGNED | - | NOT NULL | - | **FK** | Verwijst naar `Leverancier.Id` (`ON DELETE CASCADE`) |
| **ProductId** | INT UNSIGNED | - | NOT NULL | - | **FK** | Verwijst naar `Product.Id` (`ON DELETE CASCADE`) |
| **DatumLevering** | DATE | - | NOT NULL | - | | Datum waarop de levering heeft plaatsgevonden |
| **Aantal** | INT | - | NOT NULL | - | | Aantal geleverde producteenheden |
| **DatumEerstVolgendeLevering** | DATE | - | NULL | NULL | | Verwachte volgende leverdatum (kan `NULL` zijn) |
| **IsActief** | BIT | 1 | NOT NULL | 1 | | Systeemveld: 1 = Actief, 0 = Inactief |
| **Opmerking** | VARCHAR | 250 | NULL | NULL | | Systeemveld: Eventuele opmerking |
| **DatumAangemaakt** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van aanmaken |
| **DatumGewijzigd** | DATETIME | 6 | NOT NULL | NOW(6) | | Systeemveld: Tijdstip van laatste wijziging |

---

## 3. Stored Procedures Overzicht

| Stored Procedure | Parameters | Doel |
|---|---|---|
| **`sp_GetLeveranciersPaginated`** | `IN p_Limit INT`, `IN p_Offset INT` | Haalt leveranciers gepagineerd op (max 4 records per pagina) inclusief adresgegevens voor Wireframe-02 |
| **`sp_GetLeveranciersCount`** | *(geen)* | Geeft het totaal aantal actieve leveranciers terug voor server-side paginatie |
| **`sp_GetLeverancierDetailsById`** | `IN p_LeverancierId INT UNSIGNED` | Haalt een leverancier inclusief gekoppeld `Contact`-record op voor Wireframe-03 & Wireframe-04 |
| **`sp_UpdateLeverancier`** | `IN p_LeverancierId`, `p_Naam`, `p_ContactPersoon`, `p_LeverancierNummer`, `p_Mobiel`, `p_Straat`, `p_Huisnummer`, `p_Postcode`, `p_Stad` | Wijzigt leverancier- en adresgegevens (Scenario 01: Astra Sweets slaagt, Scenario 02: De Bron faalt met technische storing) |
| **`sp_GetAllLeveranciers`** | *(geen)* | Haalt alle actieve leveranciers op met `AantalVerschillendeProducten` aflopend (Opdracht 2) |
| **`sp_GetLeverancierById`** | `IN p_LeverancierId INT UNSIGNED` | Haalt leveranciergegevens op o.b.v. ID |
| **`sp_GetProductsByLeverancier`** | `IN p_LeverancierId INT UNSIGNED` | Haalt alle geleverde producten van een leverancier op gesorteerd op `AantalAanwezig DESC` |
| **`sp_GetProductLeverancierInfo`** | `IN p_LeverancierId INT UNSIGNED`, `IN p_ProductId INT UNSIGNED` | Haalt product- en leveranciergegevens op voor het leveringsformulier |
| **`sp_AddProductLevering`** | `IN p_LeverancierId`, `IN p_ProductId`, `IN p_Aantal`, `IN p_DatumEerstVolgendeLevering` | Voegt nieuwe levering toe en verhoogt magazijnvoorraad mits `Product.IsActief = 1` |
