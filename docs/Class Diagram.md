# UML Klassediagram - BE-opdracht 03 (Jamin MVC)

**Auteur:** Timo Swart  
**Klas:** IO-SD-2509AB  
**Datum:** 29-11-2026  
**Opdracht:** BE-opdracht 03 - Wijzigen Leverancier  
**Architectuur:** Model-View-Controller (MVC) + Service Provider + PDO & Stored Procedures  

---

## 1. Visueel Klassendiagram (Conform Klassendiagram_example_V3.drawio)

Het bijbehorende Draw.io bestand bevindt zich in [`docs/Klassendiagram.drawio`](Klassendiagram.drawio).

```mermaid
classDiagram
    direction TB

    class BaseController {
        <<abstract>>
        #model(string model) object
        #view(string view, array data) void
    }

    class LeverancierController {
        -LeverancierProvider leverancierProvider
        -LeverancierModel leverancierModel
        +__construct(LeverancierProvider provider) void
        +wijzigenIndex(Request request) Response
        +details(int leverancierId) Response
        +edit(int leverancierId) Response
        +update(Request request, int leverancierId) Response
    }

    class LeverancierProvider {
        -LeverancierModel leverancierModel
        +__construct(LeverancierModel model) void
        +getWijzigenOverzichtData(int page, int perPage) array
        +getLeverancierDetailsData(int leverancierId) array
        +wijzigLeverancier(int leverancierId, array data) array
        +paginateArray(array items, int page, int perPage) array
    }

    class LeverancierModel {
        -PDO db
        -PDOStatement statement
        +__construct() void
        +getLeveranciersPaginated(int page, int perPage) object
        +getLeverancierDetailsById(int id) object
        +updateLeverancier(int id, array data) bool
        +getLeveranciersCount() int
    }

    class Database {
        -string dbHost
        -string dbUser
        -string dbPass
        -string dbName
        -PDOStatement statement
        -PDO dbHandler
        +Database() void
        +query(string sql) object
        +bind(mixed parameter, mixed value, int type) object
        +execute() object
        +resultSet() array
        +single() object
        +rowCount() int
    }

    class PDO {
        +PDO(string conn, string dbUser, string dbPass, array options) void
        +prepare(string sql) PDOStatement
    }

    class PDOStatement {
        +bindValue(string parameter, mixed value, int type) bool
        +execute() bool
        +fetch() object
        +fetchAll() array
        +rowCount() int
    }

    class View {
        <<component>>
        +array data
    }

    BaseController <|-- LeverancierController : Extends
    LeverancierController --> LeverancierProvider : Gebruikt
    LeverancierProvider --> LeverancierModel : Gebruikt
    LeverancierModel --> Database : Bevat
    Database --> PDO : Bevat
    Database --> PDOStatement : Bevat
    PDO --> PDOStatement : prepareert
    LeverancierController --> View : Rendert Inertia View
```

---

## 2. Toelichting per Klasse conform MVC & OOP

### 1. `BaseController`
- **Verantwoordelijkheid:** Basisklasse voor alle controllers binnen de MVC-architectuur.
- **Methoden:**
  - `#model(string $model): object`: Laadt en instantieert een modelklasse.
  - `#view(string $view, array $data): void`: Rendert de view en injecteert data.

### 2. `LeverancierController`
- **Verantwoordelijkheid:** Vangt HTTP-verzoeken af van de browser (GET/POST) voor het beheren en wijzigen van leveranciers.
- **Relaties:** Erft over van `BaseController` en heeft een afhankelijkheid (Dependency Injection) op `LeverancierProvider`.

### 3. `LeverancierProvider`
- **Verantwoordelijkheid:** Bevat de business- en paginatielogica zodat de controller 'skinny' blijft.
- **Methoden:** `getWijzigenOverzichtData()`, `getLeverancierDetailsData()`, `wijzigLeverancier()`, `paginateArray()`.

### 4. `LeverancierModel`
- **Verantwoordelijkheid:** Verzorgt alle database-interacties met MySQL via Stored Procedures (`sp_GetLeveranciersPaginated`, `sp_GetLeveranciersCount`, `sp_UpdateLeverancier`).
- **Relaties:** Maakt gebruik van de `Database` / `PDO` wrapper voor veilige prepared statements.

### 5. `Database`, `PDO` & `PDOStatement`
- **Verantwoordelijkheid:** Database abstraction layer. Voorkomt SQL-injectie via parameter binding (`bindValue`) en beheert de PDO-verbinding en cursor sluiting.

### 6. `View` (Inertia React Views)
- **Verantwoordelijkheid:** Presentatielaag bestaande uit:
  - `Pages/Leverancier/WijzigenIndex.jsx` (Wireframe-02)
  - `Pages/Leverancier/Details.jsx` (Wireframe-03)
  - `Pages/Leverancier/Edit.jsx` (Wireframe-04)
