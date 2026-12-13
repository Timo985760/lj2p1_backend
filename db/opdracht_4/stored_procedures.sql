-- ==================================================================================
-- CREATE-SCRIPT STORED PROCEDURES - DATABASE JAMIN (BE-OPDRACHT 03)
-- Auteur: Timo Swart
-- Klas: IO-SD-2509AB
-- Datum: 04-11-2026
-- ==================================================================================

USE `Jamin`;

-- 1. sp_GetLeveranciersPaginated: Haalt leveranciers gepagineerd op (max 4 records per pagina)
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


-- 2. sp_GetLeveranciersCount: Telt het totaal aantal actieve leveranciers voor server-side pagination
DROP PROCEDURE IF EXISTS `sp_GetLeveranciersCount`;

DELIMITER $$
CREATE PROCEDURE `sp_GetLeveranciersCount`()
BEGIN
    SELECT COUNT(*) AS `TotalCount`
    FROM `Leverancier`
    WHERE `IsActief` = 1;
END$$
DELIMITER ;


-- 3. sp_GetLeverancierDetailsById: Haalt alle details van een leverancier + adresgegevens uit Contact op (Wireframe-03 & 04)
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


-- 4. sp_UpdateLeverancier: Wijzigt leverancier- en contactgegevens (Scenario 01: Astra Sweets slaagt, Scenario 02: De Bron faalt)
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


-- 5. Overige Stored Procedures (Opdracht 2 compatibiliteit)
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
-- 6. Stored Procedures voor BE-opdracht 04 (Overzicht Allergenen)
-- ==================================================================================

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
