# Class Diagram (Klassediagram) - Jamin MVC Applicatie (BE-opdracht 03)

**Auteur:** Timo Swart  
**Klas:** IO-SD-2509AB  
**Datum:** 04-11-2026  
**Opdracht:** BE-opdracht 03 - Wijzigen Leverancier  

---

## 1. UML Class Diagram

Het onderstaande UML-klassediagram toont de Object-Oriented Programming (OOP) architectuur van de Jamin MVC-applicatie. De applicatie hanteert het **Controller -> Provider -> Model -> PDO** patroon.

```mermaid
classDiagram
    direction TB

    class Controller {
        <<abstract>>
    }

    class LeverancierController {
        -LeverancierProvider leverancierProvider
        +__construct(LeverancierProvider leverancierProvider)
        +index(Request request) Response
        +producten(Request request, int|string leverancierId) Response
        +createLevering(int|string leverancierId, int|string productId) Response
        +storeLevering(Request request, int|string leverancierId, int|string productId) RedirectResponse|Response
        +wijzigenIndex(Request request) Response
        +details(int|string leverancierId) Response
        +edit(int|string leverancierId) Response
        +update(Request request, int|string leverancierId) Response
    }

    class MagazijnController {
        -MagazijnProvider magazijnProvider
        +__construct(MagazijnProvider magazijnProvider)
        +index(Request request) Response
        +levering(Request request, int|string productId) Response
        +allergenen(Request request, int|string productId) Response
    }

    class LeverancierProvider {
        -LeverancierModel leverancierModel
        +__construct(LeverancierModel leverancierModel)
        +getOverzichtData(int page, int perPage) array
        +getGeleverdeProductenData(int|string leverancierId, int page, int perPage) array
        +getLeveringData(int|string leverancierId, int|string productId) array
        +slaLeveringOp(int|string leverancierId, int|string productId, array validated) array
        +getWijzigenOverzichtData(int page, int perPage) array
        +getLeverancierDetailsData(int|string leverancierId) array
        +wijzigLeverancier(int|string leverancierId, array validated) array
        +paginateArray(array items, int page, int perPage) array
    }

    class MagazijnProvider {
        -MagazijnModel magazijnModel
        +__construct(MagazijnModel magazijnModel)
        +getOverzichtData(int page, int perPage) array
        +getLeveringData(int|string productId, int page, int perPage) array
        +getAllergenenData(int|string productId, int page, int perPage) array
    }

    class LeverancierModel {
        -PDO pdo
        +__construct()
        +getAllLeveranciersWithProductCount() array
        +getLeveranciersPaginated(int page, int perPage) object
        +getLeveranciersCount() int
        +getLeverancierById(int leverancierId) object|null
        +getLeverancierDetailsById(int leverancierId) object|null
        +updateLeverancier(int leverancierId, array data) bool
        +getGeleverdeProductenByLeverancier(int leverancierId) object|null
        +getProductLeverancierInfo(int leverancierId, int productId) object|null
        +addProductLevering(int leverancierId, int productId, int aantal, string datumEerstVolgendeLevering) bool
    }

    class MagazijnModel {
        -PDO pdo
        +__construct()
        +getAllProductsWithStock() array
        +getProductDeliveryInfo(int productId) object|null
        +getProductAllergensInfo(int productId) object|null
    }

    class PDO {
        <<native PHP>>
        +prepare(string query) PDOStatement
        +setAttribute(int attribute, mixed value) bool
    }

    Controller <|-- LeverancierController : extends
    Controller <|-- MagazijnController : extends
    LeverancierController --> LeverancierProvider : uses (DI)
    MagazijnController --> MagazijnProvider : uses (DI)
    LeverancierProvider --> LeverancierModel : uses (DI)
    MagazijnProvider --> MagazijnModel : uses (DI)
    LeverancierModel --> PDO : usesStoredProcedures()
    MagazijnModel --> PDO : usesPreparedStatements()
```

---

## 2. Toelichting op de Klassen

| Klasse | Laag | Verantwoordelijkheid |
|---|---|---|
| **`LeverancierController`** | Controller (C) | Vangt HTTP-requests op voor zowel Opdracht 2 (overzicht/producten/levering) als Opdracht 3 (`wijzigenIndex`, `details`, `edit`, `update`), valideert request-input en geeft het resultaat door aan de Inertia React Views. |
| **`LeverancierProvider`** | Provider / Service | Bevat alle businesslogica, datumformattering (`d-m-Y`), server-side paginatieberekening (`max 4 records per pagina`) en foutafhandeling voor Scenario 01 & Scenario 02. |
| **`LeverancierModel`** | Model (M) | Voert via native PHP `PDO` en prepared statements alle MySQL Stored Procedures uit (`sp_GetLeveranciersPaginated`, `sp_GetLeveranciersCount`, `sp_GetLeverancierDetailsById`, `sp_UpdateLeverancier`, enz.). |
| **`MagazijnController`** | Controller (C) | Vangt HTTP-requests op voor het magazijnoverzicht, leveringsinformatie en allergeneninformatie (Opdracht 1). |
| **`MagazijnProvider`** | Provider / Service | Formatteert magazijn-, leverings- en allergenendata inclusief paginatie. |
| **`MagazijnModel`** | Model (M) | Voert via native PHP `PDO` alle database-operaties uit voor het magazijn. |
