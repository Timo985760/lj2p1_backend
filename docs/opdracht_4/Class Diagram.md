# UML Klassediagram - BE-opdracht 04 (Overzicht Allergenen)

**Auteur:** Timo Swart  
**Studentnummer:** 985760  
**Klas:** IO-SD-2509AB  
**Datum:** 13-12-2026  
**Opdracht:** BE-opdracht 04 - Overzicht Allergenen  
**Architectuur:** Model-View-Controller (MVC) + Service Provider + PDO & Stored Procedures  

---

## 1. Visueel Klassendiagram (Conform Klassendiagram_example_V3.drawio)

Het bijbehorende Draw.io bestand bevindt zich in [`Klassendiagram.drawio`](Klassendiagram.drawio).

```mermaid
classDiagram
    direction TB

    class BaseController {
        <<abstract>>
        #model(string model) object
        #view(string view, array data) void
    }

    class AllergeenController {
        -AllergeenProvider allergeenProvider
        +__construct(AllergeenProvider provider) void
        +index(Request request) Response
        +leverancier(Request request, int productId) Response
    }

    class AllergeenProvider {
        -AllergeenModel allergeenModel
        +__construct(AllergeenModel model) void
        +getOverzichtAllergenenData(int allergeenId, int page, int perPage) array
        +getLeverancierGegevensData(int productId, int allergeenId) array
    }

    class AllergeenModel {
        -PDO pdo
        +__construct() void
        +getAllAllergenen() array
        +getProductenMetAllergenenCount(int allergeenId) int
        +getProductenMetAllergenenPaginated(int allergeenId, int page, int perPage) object
        +getLeverancierInfoByProductId(int productId) object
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
        +closeCursor() bool
    }

    class View {
        <<component>>
        +array data
    }

    BaseController <|-- AllergeenController : Extends
    AllergeenController --> AllergeenProvider : Gebruikt
    AllergeenProvider --> AllergeenModel : Gebruikt
    AllergeenModel --> Database : Bevat
    Database --> PDO : Bevat
    Database --> PDOStatement : Bevat
    PDO --> PDOStatement : prepareert
    AllergeenController --> View : Rendert Inertia View
```

---

## 2. Toelichting per Klasse

- **`BaseController`**: Abstracte basisklasse voor controllers in de MVC-architectuur.
- **`AllergeenController`**: Vangt GET-verzoeken af voor `/overzicht-allergenen` en `/overzicht-allergenen/leverancier/{productId}` en valideert parameters.
- **`AllergeenProvider`**: Bevat businesslogica, validatie van `allergeenId`/`productId`, paginatiemetadata (max. 4 records per pagina) en `hasContact`-controle voor Scenario 02 & 03.
- **`AllergeenModel`**: Roept de MySQL Stored Procedures (`sp_GetAllAllergenen`, `sp_GetProductenMetAllergenenCount`, `sp_GetProductenMetAllergenenPaginated`, `sp_GetLeverancierInfoByProductId`) aan via native PHP PDO prepared statements.
- **`View` (Inertia React)**: `Pages/Allergeen/Index.jsx` (Wireframe-02) en `Pages/Allergeen/Leverancier.jsx` (Wireframe-03 & Wireframe-04).
