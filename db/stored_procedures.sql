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
