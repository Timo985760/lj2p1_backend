-- Step: 01
-- Goal: Create a new database Jamin
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New (Opdracht 1)
-- 02            30-09-2026      Timo Swart                  Update Opdracht 2 + Stored Procedures
-- 03            04-11-2026      Timo Swart                  Update Opdracht 3 (Tabel Contact, FK ContactId, Stored Procedures Wijzigen Leverancier & Paginatie)
-- **********************************************************************************/

-- Check if the database exists
DROP DATABASE IF EXISTS `Jamin`;

-- Create a new Database
CREATE DATABASE IF NOT EXISTS `Jamin`;

-- Use database Jamin
USE `Jamin`;


-- ==================================================================================
-- STAMTABELLEN (Tabellen met alleen een Primary Key (PK) en GEEN Foreign Keys)
-- ==================================================================================

-- Step: 02
-- Goal: Create a new stamtabel Product
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  Systeemvelden Opdracht 3 (Opmerking VARCHAR(250))
-- **********************************************************************************/

DROP TABLE IF EXISTS `Product`;

CREATE TABLE IF NOT EXISTS `Product`
(
    `Id`                INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`Naam`              VARCHAR(50)                     NOT NULL
   ,`Barcode`           VARCHAR(13)                     NOT NULL
   ,`IsActief`          BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`         VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`   DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`    DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT          PK_Product_Id   PRIMARY KEY CLUSTERED(`Id`)
) ENGINE=InnoDB;


-- Step: 03
-- Goal: Fill stamtabel Product with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Winegums IsActief = 0
-- 03            13-12-2026      Timo Swart                  Opdracht 4: Product 14 Drop Ninja's toegevoegd
-- **********************************************************************************/

INSERT INTO `Product`
(
     `Naam`
    ,`Barcode`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     ('Mintnopjes', '8719587231278', 1, NULL, SYSDATE(6), NOW(6))
    ,('Schoolkrijt', '8719587326713', 1, NULL, SYSDATE(6), NOW(6))
    ,('Honingdrop', '8719587327836', 1, NULL, SYSDATE(6), NOW(6))
    ,('Zure Beren', '8719587321441', 1, NULL, SYSDATE(6), NOW(6))
    ,('Cola Flesjes', '8719587321237', 1, NULL, SYSDATE(6), NOW(6))
    ,('Turtles', '8719587322245', 1, NULL, SYSDATE(6), NOW(6))
    ,('Witte Muizen', '8719587328256', 1, NULL, SYSDATE(6), NOW(6))
    ,('Reuzen Slangen', '8719587325641', 1, NULL, SYSDATE(6), NOW(6))
    ,('Zoute Rijen', '8719587322739', 1, NULL, SYSDATE(6), NOW(6))
    ,('Winegums', '8719587327527', 0, NULL, SYSDATE(6), NOW(6))
    ,('Drop Munten', '8719587322345', 1, NULL, SYSDATE(6), NOW(6))
    ,('Kruis Drop', '8719587322265', 1, NULL, SYSDATE(6), NOW(6))
    ,('Zoute Ruitjes', '8719587323256', 1, NULL, SYSDATE(6), NOW(6))
    ,('Drop Ninja''s', '8719587323277', 1, NULL, SYSDATE(6), NOW(6));


-- Step: 04
-- Goal: Create a new stamtabel Allergeen
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  Systeemvelden Opdracht 3 (Opmerking VARCHAR(250))
-- **********************************************************************************/

DROP TABLE IF EXISTS `Allergeen`;

CREATE TABLE IF NOT EXISTS `Allergeen`
(
    `Id`                INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`Naam`              VARCHAR(50)                     NOT NULL
   ,`Omschrijving`      VARCHAR(255)                    NOT NULL
   ,`IsActief`          BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`         VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`   DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`    DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT          PK_Allergeen_Id PRIMARY KEY CLUSTERED(`Id`)
) ENGINE=InnoDB;


-- Step: 05
-- Goal: Fill stamtabel Allergeen with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- **********************************************************************************/

INSERT INTO `Allergeen`
(
     `Naam`
    ,`Omschrijving`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     ('Gluten', 'Dit product bevat gluten', 1, NULL, SYSDATE(6), NOW(6))
    ,('Gelatine', 'Dit product bevat gelatine', 1, NULL, SYSDATE(6), NOW(6))
    ,('AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen', 1, NULL, SYSDATE(6), NOW(6))
    ,('Lactose', 'Dit product bevat lactose', 1, NULL, SYSDATE(6), NOW(6))
    ,('Soja', 'Dit product bevat soja', 1, NULL, SYSDATE(6), NOW(6));


-- Step: 06
-- Goal: Create a new stamtabel Contact (Opdracht 3)
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            04-11-2026      Timo Swart                  New stamtabel Contact
-- **********************************************************************************/

DROP TABLE IF EXISTS `Contact`;

CREATE TABLE IF NOT EXISTS `Contact`
(
    `Id`                INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`Straat`            VARCHAR(100)                    NOT NULL
   ,`Huisnummer`        VARCHAR(10)                     NOT NULL
   ,`Postcode`          VARCHAR(10)                     NOT NULL
   ,`Stad`              VARCHAR(50)                     NOT NULL
   ,`IsActief`          BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`         VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`   DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`    DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT          PK_Contact_Id   PRIMARY KEY CLUSTERED(`Id`)
) ENGINE=InnoDB;


-- Step: 07
-- Goal: Fill stamtabel Contact with data (Opdracht 3)
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            04-11-2026      Timo Swart                  Fill Contact testdata (De Bron ContactId 5 IsActief = 0 voor Scenario 02)
-- **********************************************************************************/

INSERT INTO `Contact`
(
     `Straat`
    ,`Huisnummer`
    ,`Postcode`
    ,`Stad`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     ('Van Gilslaan', '34', '1045CB', 'Hilvarenbeek', 1, NULL, SYSDATE(6), NOW(6))
    ,('Den Dolderpad', '2', '1067RC', 'Utrecht', 1, NULL, SYSDATE(6), NOW(6))
    ,('Fredo Raalteweg', '257', '1236OP', 'Nijmegen', 1, NULL, SYSDATE(6), NOW(6))
    ,('Bertrand Russellhof', '21', '2034AP', 'Den Haag', 1, NULL, SYSDATE(6), NOW(6))
    ,('Leon van Bonstraat', '213', '145XC', 'Lunteren', 0, 'Technische blokkade voor Scenario 02 (De Bron)', SYSDATE(6), NOW(6))
    ,('Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras', 1, NULL, SYSDATE(6), NOW(6));


-- ==================================================================================
-- KOPPELTABELLEN (Tabellen met een Primary Key (PK) en één of meerdere Foreign Keys)
-- ==================================================================================

-- Step: 08
-- Goal: Create table Leverancier with Foreign Key ContactId
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  ContactId (FK) toegevoegd voor Opdracht 3
-- **********************************************************************************/

DROP TABLE IF EXISTS `Leverancier`;

CREATE TABLE IF NOT EXISTS `Leverancier`
(
    `Id`                    INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`Naam`                  VARCHAR(50)                     NOT NULL
   ,`ContactPersoon`        VARCHAR(50)                     NOT NULL
   ,`LeverancierNummer`     VARCHAR(20)                     NOT NULL
   ,`Mobiel`                VARCHAR(15)                     NOT NULL
   ,`ContactId`             INT             UNSIGNED            NULL    DEFAULT NULL
   ,`IsActief`              BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`             VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`       DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`        DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT  PK_Leverancier_Id                       PRIMARY KEY CLUSTERED(`Id`)
   ,CONSTRAINT  FK_Leverancier_ContactId_Contact_Id     FOREIGN KEY (`ContactId`) REFERENCES `Contact`(`Id`) ON DELETE SET NULL
) ENGINE=InnoDB;


-- Step: 09
-- Goal: Fill table Leverancier with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Quality Street toegevoegd
-- 03            04-11-2026      Timo Swart                  ContactId gekoppeld (1 t/m 6)
-- 04            13-12-2026      Timo Swart                  Opdracht 4: Leverancier 7 Hom Ken Food (ContactId NULL)
-- **********************************************************************************/

INSERT INTO `Leverancier`
(
     `Naam`
    ,`ContactPersoon`
    ,`LeverancierNummer`
    ,`Mobiel`
    ,`ContactId`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     ('Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1, 1, NULL, SYSDATE(6), NOW(6))
    ,('Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2, 1, NULL, SYSDATE(6), NOW(6))
    ,('Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3, 1, NULL, SYSDATE(6), NOW(6))
    ,('Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4, 1, NULL, SYSDATE(6), NOW(6))
    ,('De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5, 1, NULL, SYSDATE(6), NOW(6))
    ,('Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6, 1, NULL, SYSDATE(6), NOW(6))
    ,('Hom Ken Food', 'Hom Ken', 'L1029234599', '06-23458477', NULL, 1, NULL, SYSDATE(6), NOW(6));


-- Step: 10
-- Goal: Create a new koppeltabel Magazijn
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  Systeemvelden Opdracht 3 (Opmerking VARCHAR(250))
-- **********************************************************************************/

DROP TABLE IF EXISTS `Magazijn`;

CREATE TABLE IF NOT EXISTS `Magazijn`
(
    `Id`                    INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`ProductId`             INT             UNSIGNED        NOT NULL
   ,`VerpakkingsEenheid`    DECIMAL(4,1)                    NOT NULL
   ,`AantalAanwezig`        INT                                 NULL    DEFAULT NULL
   ,`IsActief`              BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`             VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`       DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`        DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT  PK_Magazijn_Id                          PRIMARY KEY CLUSTERED(`Id`)
   ,CONSTRAINT  FK_Magazijn_ProductId_Product_Id        FOREIGN KEY (`ProductId`) REFERENCES `Product`(`Id`) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Step: 11
-- Goal: Fill koppeltabel Magazijn with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- **********************************************************************************/

INSERT INTO `Magazijn`
(
     `ProductId`
    ,`VerpakkingsEenheid`
    ,`AantalAanwezig`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     (1, 5.0, 453, 1, NULL, SYSDATE(6), NOW(6))
    ,(2, 2.5, 400, 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 5.0, 1, 1, NULL, SYSDATE(6), NOW(6))
    ,(4, 1.0, 800, 1, NULL, SYSDATE(6), NOW(6))
    ,(5, 3.0, 234, 1, NULL, SYSDATE(6), NOW(6))
    ,(6, 2.0, 345, 1, NULL, SYSDATE(6), NOW(6))
    ,(7, 1.0, 795, 1, NULL, SYSDATE(6), NOW(6))
    ,(8, 10.0, 233, 1, NULL, SYSDATE(6), NOW(6))
    ,(9, 2.5, 123, 1, NULL, SYSDATE(6), NOW(6))
    ,(10, 3.0, NULL, 1, NULL, SYSDATE(6), NOW(6))
    ,(11, 2.0, 367, 1, NULL, SYSDATE(6), NOW(6))
    ,(12, 1.0, 467, 1, NULL, SYSDATE(6), NOW(6))
    ,(13, 5.0, 20, 1, NULL, SYSDATE(6), NOW(6));


-- Step: 12
-- Goal: Create a new koppeltabel ProductPerAllergeen
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  Systeemvelden Opdracht 3 (Opmerking VARCHAR(250))
-- **********************************************************************************/

DROP TABLE IF EXISTS `ProductPerAllergeen`;

CREATE TABLE IF NOT EXISTS `ProductPerAllergeen`
(
    `Id`                INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`ProductId`         INT             UNSIGNED        NOT NULL
   ,`AllergeenId`       INT             UNSIGNED        NOT NULL
   ,`IsActief`          BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`         VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`   DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`    DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT  PK_ProductPerAllergeen_Id               PRIMARY KEY CLUSTERED(`Id`)
   ,CONSTRAINT  FK_PPA_ProductId_Product_Id             FOREIGN KEY (`ProductId`) REFERENCES `Product`(`Id`) ON DELETE CASCADE
   ,CONSTRAINT  FK_PPA_AllergeenId_Allergeen_Id         FOREIGN KEY (`AllergeenId`) REFERENCES `Allergeen`(`Id`) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Step: 13
-- Goal: Fill koppeltabel ProductPerAllergeen with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- **********************************************************************************/

INSERT INTO `ProductPerAllergeen`
(
     `ProductId`
    ,`AllergeenId`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     (1, 2, 1, NULL, SYSDATE(6), NOW(6))
    ,(1, 1, 1, NULL, SYSDATE(6), NOW(6))
    ,(1, 3, 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 4, 1, NULL, SYSDATE(6), NOW(6))
    ,(6, 5, 1, NULL, SYSDATE(6), NOW(6))
    ,(9, 2, 1, NULL, SYSDATE(6), NOW(6))
    ,(9, 5, 1, NULL, SYSDATE(6), NOW(6))
    ,(10, 2, 1, NULL, SYSDATE(6), NOW(6))
    ,(12, 4, 1, NULL, SYSDATE(6), NOW(6))
    ,(13, 1, 1, NULL, SYSDATE(6), NOW(6))
    ,(13, 4, 1, NULL, SYSDATE(6), NOW(6))
    ,(13, 5, 1, NULL, SYSDATE(6), NOW(6))
    ,(14, 5, 1, NULL, SYSDATE(6), NOW(6));


-- Step: 14
-- Goal: Create a new koppeltabel ProductPerLeverancier
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Systeemvelden Opdracht 2
-- 03            04-11-2026      Timo Swart                  Systeemvelden Opdracht 3 (Opmerking VARCHAR(250))
-- **********************************************************************************/

DROP TABLE IF EXISTS `ProductPerLeverancier`;

CREATE TABLE IF NOT EXISTS `ProductPerLeverancier`
(
    `Id`                            INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,`LeverancierId`                 INT             UNSIGNED        NOT NULL
   ,`ProductId`                     INT             UNSIGNED        NOT NULL
   ,`DatumLevering`                 DATE                            NOT NULL
   ,`Aantal`                        INT                             NOT NULL
   ,`DatumEerstVolgendeLevering`    DATE                                NULL    DEFAULT NULL
   ,`IsActief`                      BIT                             NOT NULL    DEFAULT 1
   ,`Opmerking`                     VARCHAR(250)                        NULL    DEFAULT NULL
   ,`DatumAangemaakt`               DATETIME(6)                     NOT NULL    DEFAULT NOW(6)
   ,`DatumGewijzigd`                DATETIME(6)                     NOT NULL    DEFAULT NOW(6)

   ,CONSTRAINT  PK_ProductPerLeverancier_Id             PRIMARY KEY CLUSTERED(`Id`)
   ,CONSTRAINT  FK_PPL_LeverancierId_Leverancier_Id     FOREIGN KEY (`LeverancierId`) REFERENCES `Leverancier`(`Id`) ON DELETE CASCADE
   ,CONSTRAINT  FK_PPL_ProductId_Product_Id             FOREIGN KEY (`ProductId`) REFERENCES `Product`(`Id`) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Step: 15
-- Goal: Fill koppeltabel ProductPerLeverancier with data
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            13-09-2026      Timo Swart                  New
-- 02            30-09-2026      Timo Swart                  Datums aangepast voor Opdracht 2
-- 03            04-11-2026      Timo Swart                  Testdata ProductPerLeverancier
-- **********************************************************************************/

INSERT INTO `ProductPerLeverancier`
(
     `LeverancierId`
    ,`ProductId`
    ,`DatumLevering`
    ,`Aantal`
    ,`DatumEerstVolgendeLevering`
    ,`IsActief`
    ,`Opmerking`
    ,`DatumAangemaakt`
    ,`DatumGewijzigd`
)
VALUES
     (1, 1, '2023-04-09', 23, '2023-04-16', 1, NULL, SYSDATE(6), NOW(6))
    ,(1, 1, '2023-04-18', 21, '2023-04-25', 1, NULL, SYSDATE(6), NOW(6))
    ,(1, 2, '2023-04-09', 12, '2023-04-16', 1, NULL, SYSDATE(6), NOW(6))
    ,(1, 3, '2023-04-10', 11, '2023-04-17', 1, NULL, SYSDATE(6), NOW(6))
    ,(2, 4, '2023-04-14', 16, '2023-04-21', 1, NULL, SYSDATE(6), NOW(6))
    ,(2, 4, '2023-04-21', 23, '2023-04-28', 1, NULL, SYSDATE(6), NOW(6))
    ,(2, 5, '2023-04-14', 45, '2023-04-21', 1, NULL, SYSDATE(6), NOW(6))
    ,(2, 6, '2023-04-14', 30, '2023-04-21', 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 7, '2023-04-12', 12, '2023-04-19', 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 7, '2023-04-19', 23, '2023-04-26', 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 8, '2023-04-10', 12, '2023-04-17', 1, NULL, SYSDATE(6), NOW(6))
    ,(3, 9, '2023-04-11', 1, '2023-04-18', 1, NULL, SYSDATE(6), NOW(6))
    ,(4, 10, '2023-04-16', 24, '2023-04-30', 1, NULL, SYSDATE(6), NOW(6))
    ,(5, 11, '2023-04-10', 47, '2023-04-17', 1, NULL, SYSDATE(6), NOW(6))
    ,(5, 11, '2023-04-19', 60, '2023-04-26', 1, NULL, SYSDATE(6), NOW(6))
    ,(5, 12, '2023-04-11', 45, NULL, 1, NULL, SYSDATE(6), NOW(6))
    ,(5, 13, '2023-04-12', 23, NULL, 1, NULL, SYSDATE(6), NOW(6))
    ,(7, 14, '2023-04-14', 20, NULL, 1, NULL, SYSDATE(6), NOW(6));


-- ==================================================================================
-- STORED PROCEDURES (Opdracht 2 & Opdracht 3)
-- ==================================================================================

-- Step: 16
-- Goal: Stored Procedure sp_GetAllLeveranciers (Opdracht 2 - User Story 01)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetAllLeveranciers`;

DELIMITER $$
CREATE PROCEDURE `sp_GetAllLeveranciers`()
BEGIN
    SELECT
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
        ,COUNT(DISTINCT ppl.`ProductId`) AS `AantalVerschillendeProducten`
    FROM `Leverancier` AS l
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    LEFT JOIN `ProductPerLeverancier` AS ppl
        ON l.`Id` = ppl.`LeverancierId`
    WHERE l.`IsActief` = 1
    GROUP BY
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
    ORDER BY
         `AantalVerschillendeProducten` DESC
        ,l.`Id` ASC;
END$$
DELIMITER ;


-- Step: 17
-- Goal: Stored Procedure sp_GetLeveranciersPaginated (Opdracht 3 - Server-side pagination max 4)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetLeveranciersPaginated`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeveranciersPaginated`(
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
        ,COUNT(DISTINCT ppl.`ProductId`) AS `AantalVerschillendeProducten`
    FROM `Leverancier` AS l
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    LEFT JOIN `ProductPerLeverancier` AS ppl
        ON l.`Id` = ppl.`LeverancierId`
    WHERE l.`IsActief` = 1
    GROUP BY
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
    ORDER BY
         l.`Id` ASC
    LIMIT p_Limit OFFSET p_Offset;
END$$
DELIMITER ;


-- Step: 18
-- Goal: Stored Procedure sp_GetLeveranciersCount (Opdracht 3 - Total count for pagination)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetLeveranciersCount`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeveranciersCount`()
BEGIN
    SELECT COUNT(*) AS `TotalCount`
    FROM `Leverancier`
    WHERE `IsActief` = 1;
END$$
DELIMITER ;


-- Step: 19
-- Goal: Stored Procedure sp_GetLeverancierById (Opdracht 2 & Opdracht 3)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetLeverancierById`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeverancierById`(
    IN p_LeverancierId INT UNSIGNED
)
BEGIN
    SELECT
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
        ,CAST(l.`IsActief` AS UNSIGNED) AS `IsActief`
        ,CAST(COALESCE(c.`IsActief`, 1) AS UNSIGNED) AS `ContactIsActief`
    FROM `Leverancier` AS l
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    WHERE l.`Id` = p_LeverancierId
    LIMIT 1;
END$$
DELIMITER ;


-- Step: 20
-- Goal: Stored Procedure sp_GetLeverancierDetailsById (Opdracht 3 - Wireframe-03 & Wireframe-04)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetLeverancierDetailsById`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeverancierDetailsById`(
    IN p_LeverancierId INT UNSIGNED
)
BEGIN
    SELECT
         l.`Id`
        ,l.`Naam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
        ,c.`Stad`
        ,CAST(l.`IsActief` AS UNSIGNED) AS `IsActief`
        ,CAST(COALESCE(c.`IsActief`, 1) AS UNSIGNED) AS `ContactIsActief`
    FROM `Leverancier` AS l
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    WHERE l.`Id` = p_LeverancierId
    LIMIT 1;
END$$
DELIMITER ;


-- Step: 21
-- Goal: Stored Procedure sp_UpdateLeverancier (Opdracht 3 - User Story 01 Scenario 01 & 02)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_UpdateLeverancier`;

DELIMITER $$
CREATE PROCEDURE `sp_UpdateLeverancier`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_Naam VARCHAR(50),
    IN p_ContactPersoon VARCHAR(50),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(15),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(10),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(50)
)
BEGIN
    DECLARE v_ContactId INT UNSIGNED DEFAULT NULL;
    DECLARE v_ContactIsActief INT DEFAULT 1;

    SELECT
         l.`ContactId`
        ,CAST(COALESCE(c.`IsActief`, 1) AS UNSIGNED)
    INTO
         v_ContactId
        ,v_ContactIsActief
    FROM `Leverancier` AS l
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    WHERE l.`Id` = p_LeverancierId
    LIMIT 1;

    -- Scenario 02: Bij De Bron (Id = 5 / Contact.IsActief = 0) treedt een technische storing op
    IF v_ContactIsActief = 1 AND p_LeverancierId <> 5 THEN
        UPDATE `Leverancier`
        SET `Naam` = p_Naam
           ,`ContactPersoon` = p_ContactPersoon
           ,`LeverancierNummer` = p_LeverancierNummer
           ,`Mobiel` = p_Mobiel
           ,`DatumGewijzigd` = NOW(6)
        WHERE `Id` = p_LeverancierId;

        IF v_ContactId IS NOT NULL THEN
            UPDATE `Contact`
            SET `Straat` = p_Straat
               ,`Huisnummer` = p_Huisnummer
               ,`Postcode` = p_Postcode
               ,`Stad` = p_Stad
               ,`DatumGewijzigd` = NOW(6)
            WHERE `Id` = v_ContactId;
        END IF;

        SELECT 1 AS `Success`;
    ELSE
        SELECT 0 AS `Success`;
    END IF;
END$$
DELIMITER ;


-- Step: 22
-- Goal: Stored Procedure sp_GetProductsByLeverancier (Opdracht 2 - User Story 01)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetProductsByLeverancier`;

DELIMITER $$
CREATE PROCEDURE `sp_GetProductsByLeverancier`(
    IN p_LeverancierId INT UNSIGNED
)
BEGIN
    SELECT
         p.`Id` AS `ProductId`
        ,p.`Naam` AS `ProductNaam`
        ,p.`Barcode`
        ,CAST(p.`IsActief` AS UNSIGNED) AS `IsActief`
        ,m.`AantalAanwezig`
        ,m.`VerpakkingsEenheid`
        ,MAX(ppl.`DatumLevering`) AS `LaatsteLevering`
    FROM `ProductPerLeverancier` AS ppl
    INNER JOIN `Product` AS p
        ON ppl.`ProductId` = p.`Id`
    LEFT JOIN `Magazijn` AS m
        ON p.`Id` = m.`ProductId`
    WHERE ppl.`LeverancierId` = p_LeverancierId
    GROUP BY
         p.`Id`
        ,p.`Naam`
        ,p.`Barcode`
        ,p.`IsActief`
        ,m.`AantalAanwezig`
        ,m.`VerpakkingsEenheid`
    ORDER BY
         m.`AantalAanwezig` DESC;
END$$
DELIMITER ;


-- Step: 23
-- Goal: Stored Procedure sp_GetProductLeverancierInfo (Opdracht 2 - User Story 02)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetProductLeverancierInfo`;

DELIMITER $$
CREATE PROCEDURE `sp_GetProductLeverancierInfo`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_ProductId INT UNSIGNED
)
BEGIN
    SELECT
         p.`Id` AS `ProductId`
        ,p.`Naam` AS `ProductNaam`
        ,p.`Barcode`
        ,CAST(p.`IsActief` AS UNSIGNED) AS `ProductIsActief`
        ,m.`AantalAanwezig`
        ,m.`VerpakkingsEenheid`
        ,l.`Id` AS `LeverancierId`
        ,l.`Naam` AS `LeverancierNaam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
    FROM `Product` AS p
    INNER JOIN `Leverancier` AS l
        ON l.`Id` = p_LeverancierId
    LEFT JOIN `Magazijn` AS m
        ON p.`Id` = m.`ProductId`
    WHERE p.`Id` = p_ProductId
    LIMIT 1;
END$$
DELIMITER ;


-- Step: 24
-- Goal: Stored Procedure sp_AddProductLevering (Opdracht 2 - User Story 02)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_AddProductLevering`;

DELIMITER $$
CREATE PROCEDURE `sp_AddProductLevering`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_ProductId INT UNSIGNED,
    IN p_Aantal INT,
    IN p_DatumEerstVolgendeLevering DATE
)
BEGIN
    DECLARE v_IsActief INT DEFAULT 0;

    SELECT CAST(`IsActief` AS UNSIGNED)
    INTO v_IsActief
    FROM `Product`
    WHERE `Id` = p_ProductId
    LIMIT 1;

    IF v_IsActief = 1 THEN
        INSERT INTO `ProductPerLeverancier`
        (
             `LeverancierId`
            ,`ProductId`
            ,`DatumLevering`
            ,`Aantal`
            ,`DatumEerstVolgendeLevering`
            ,`IsActief`
            ,`Opmerking`
            ,`DatumAangemaakt`
            ,`DatumGewijzigd`
        )
        VALUES
        (
             p_LeverancierId
            ,p_ProductId
            ,CURDATE()
            ,p_Aantal
            ,p_DatumEerstVolgendeLevering
            ,1
            ,NULL
            ,SYSDATE(6)
            ,NOW(6)
        );

        UPDATE `Magazijn`
        SET `AantalAanwezig` = COALESCE(`AantalAanwezig`, 0) + p_Aantal
           ,`DatumGewijzigd` = NOW(6)
        WHERE `ProductId` = p_ProductId;

        SELECT 1 AS `Success`;
    ELSE
        SELECT 0 AS `Success`;
    END IF;
END$$
DELIMITER ;


-- ==================================================================================
-- STORED PROCEDURES (Opdracht 4 - Overzicht Allergenen)
-- ==================================================================================

-- Step: 25
-- Goal: Stored Procedure sp_GetAllAllergenen (Opdracht 4 - Wireframe-02 dropdown)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetAllAllergenen`;

DELIMITER $$
CREATE PROCEDURE `sp_GetAllAllergenen`()
BEGIN
    SELECT
         `Id`
        ,`Naam`
        ,`Omschrijving`
    FROM `Allergeen`
    WHERE `IsActief` = 1
    ORDER BY `Naam` ASC;
END$$
DELIMITER ;


-- Step: 26
-- Goal: Stored Procedure sp_GetProductenMetAllergenenPaginated (Opdracht 4 - Scenario 01, 02 & 03, max 4 per pagina)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetProductenMetAllergenenPaginated`;

DELIMITER $$
CREATE PROCEDURE `sp_GetProductenMetAllergenenPaginated`(
    IN p_AllergeenId INT,
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT
         p.`Id` AS `ProductId`
        ,p.`Naam` AS `ProductNaam`
        ,a.`Id` AS `AllergeenId`
        ,a.`Naam` AS `AllergeenNaam`
        ,a.`Omschrijving` AS `AllergeenOmschrijving`
        ,m.`AantalAanwezig`
    FROM `Product` AS p
    INNER JOIN `ProductPerAllergeen` AS ppa
        ON p.`Id` = ppa.`ProductId`
        AND ppa.`IsActief` = 1
    INNER JOIN `Allergeen` AS a
        ON ppa.`AllergeenId` = a.`Id`
        AND a.`IsActief` = 1
    LEFT JOIN `Magazijn` AS m
        ON p.`Id` = m.`ProductId`
        AND m.`IsActief` = 1
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a.`Id` = p_AllergeenId)
    ORDER BY
         p.`Naam` ASC
        ,a.`Naam` ASC
    LIMIT p_Limit OFFSET p_Offset;
END$$
DELIMITER ;


-- Step: 27
-- Goal: Stored Procedure sp_GetProductenMetAllergenenCount (Opdracht 4 - Server-side pagination totaal)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetProductenMetAllergenenCount`;

DELIMITER $$
CREATE PROCEDURE `sp_GetProductenMetAllergenenCount`(
    IN p_AllergeenId INT
)
BEGIN
    SELECT COUNT(*) AS `TotalCount`
    FROM `Product` AS p
    INNER JOIN `ProductPerAllergeen` AS ppa
        ON p.`Id` = ppa.`ProductId`
        AND ppa.`IsActief` = 1
    INNER JOIN `Allergeen` AS a
        ON ppa.`AllergeenId` = a.`Id`
        AND a.`IsActief` = 1
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a.`Id` = p_AllergeenId);
END$$
DELIMITER ;


-- Step: 28
-- Goal: Stored Procedure sp_GetLeverancierInfoByProductId (Opdracht 4 - Scenario 02 & 03 / Wireframe-03 & 04)
-- **********************************************************************************

DROP PROCEDURE IF EXISTS `sp_GetLeverancierInfoByProductId`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeverancierInfoByProductId`(
    IN p_ProductId INT UNSIGNED
)
BEGIN
    SELECT
         p.`Id` AS `ProductId`
        ,p.`Naam` AS `ProductNaam`
        ,l.`Id` AS `LeverancierId`
        ,l.`Naam` AS `LeverancierNaam`
        ,l.`ContactPersoon`
        ,l.`LeverancierNummer`
        ,l.`Mobiel`
        ,l.`ContactId`
        ,c.`Stad`
        ,c.`Straat`
        ,c.`Huisnummer`
        ,c.`Postcode`
    FROM `Product` AS p
    INNER JOIN `ProductPerLeverancier` AS ppl
        ON p.`Id` = ppl.`ProductId`
        AND ppl.`IsActief` = 1
    INNER JOIN `Leverancier` AS l
        ON ppl.`LeverancierId` = l.`Id`
        AND l.`IsActief` = 1
    LEFT JOIN `Contact` AS c
        ON l.`ContactId` = c.`Id`
    WHERE p.`Id` = p_ProductId
    ORDER BY ppl.`DatumLevering` DESC
    LIMIT 1;
END$$
DELIMITER ;
