-- ============================================================
-- Database: jamin
-- Script: Create stored procedures
-- Beschrijving: Verwijdert bestaande procedures en maakt ze opnieuw aan.
-- ============================================================

USE `jamin`;

-- ============================================================
-- Stap 1: Verwijder bestaande stored procedures
-- ============================================================

DROP PROCEDURE IF EXISTS `sp_GetGeleverdeProducten`;
DROP PROCEDURE IF EXISTS `sp_GetOverzichtLeveranciers`;
DROP PROCEDURE IF EXISTS `sp_NieuweLevering`;
DROP PROCEDURE IF EXISTS `sp_WijzigLeverancier`;

-- ============================================================
-- Stap 2: Maak stored procedures opnieuw aan
-- ============================================================

DELIMITER $$

-- ------------------------------------------------------------
-- Procedure: sp_GetGeleverdeProducten
-- Doel: Toon de producten die door een leverancier zijn geleverd.
-- ------------------------------------------------------------
CREATE PROCEDURE `sp_GetGeleverdeProducten`(
    IN p_LeverancierId INT
)
BEGIN
    SELECT
        p.Id AS ProductId,
        p.Naam AS NaamProduct,
        COALESCE(m.AantalAanwezig, 0) AS AantalInMagazijn,
        m.VerpakkingsEenheid,
        MAX(ppl.DatumLevering) AS DatumLaatsteLevering
    FROM productperleverancier ppl
    INNER JOIN product p
        ON p.Id = ppl.ProductId
    LEFT JOIN magazijn m
        ON m.ProductId = p.Id
    WHERE ppl.LeverancierId = p_LeverancierId
    GROUP BY
        p.Id,
        p.Naam,
        m.AantalAanwezig,
        m.VerpakkingsEenheid
    ORDER BY AantalInMagazijn DESC;
END$$

-- ------------------------------------------------------------
-- Procedure: sp_GetOverzichtLeveranciers
-- Doel: Toon leveranciers met het aantal verschillende producten.
-- ------------------------------------------------------------
CREATE PROCEDURE `sp_GetOverzichtLeveranciers`(
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM leverancier l
    LEFT JOIN productperleverancier ppl
        ON l.Id = ppl.LeverancierId
    GROUP BY
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC
    LIMIT p_limit OFFSET p_offset;
END$$

-- ------------------------------------------------------------
-- Procedure: sp_NieuweLevering
-- Doel: Verwerk een nieuwe levering voor een leverancier en product.
-- ------------------------------------------------------------
CREATE PROCEDURE `sp_NieuweLevering`(
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_Aantal INT,
    IN p_Datum DATE
)
BEGIN
    DECLARE v_IsActief BIT;
    DECLARE v_LeveringId INT;

    -- Controleer of het product actief is
    SELECT IsActief
    INTO v_IsActief
    FROM product
    WHERE Id = p_ProductId;

    IF v_IsActief = b'0' THEN

        SELECT 0 AS Succes;

    ELSE

        -- Zoek de laatste levering van deze leverancier en dit product
        SELECT Id
        INTO v_LeveringId
        FROM productperleverancier
        WHERE LeverancierId = p_LeverancierId
          AND ProductId = p_ProductId
        ORDER BY DatumLevering DESC, Id DESC
        LIMIT 1;

        -- Verhoog het aantal in het magazijn
        UPDATE magazijn
        SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_Aantal,
            DatumGewijzigd = NOW(6)
        WHERE ProductId = p_ProductId;

        -- Werk alleen de laatste levering bij
        UPDATE productperleverancier
        SET Aantal = Aantal + p_Aantal,
            DatumLevering = p_Datum,
            DatumEerstVolgendeLevering = p_Datum,
            DatumGewijzigd = NOW(6)
        WHERE Id = v_LeveringId;

        SELECT 1 AS Succes;

    END IF;
END$$

-- ------------------------------------------------------------
-- Procedure: sp_WijzigLeverancier
-- Doel: Wijzig leveranciergegevens en het gekoppelde contactadres.
-- ------------------------------------------------------------
CREATE PROCEDURE `sp_WijzigLeverancier`(
    IN p_Id INT,
    IN p_Naam VARCHAR(100),
    IN p_ContactPersoon VARCHAR(100),
    IN p_LeverancierNummer VARCHAR(50),
    IN p_Mobiel VARCHAR(20),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(10),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    START TRANSACTION;

    UPDATE leverancier
    SET
        Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel
    WHERE Id = p_Id;

    UPDATE contact
    SET
        Straat = p_Straat,
        Huisnummer = p_Huisnummer,
        Postcode = p_Postcode,
        Stad = p_Stad
    WHERE Id = (
        SELECT ContactId
        FROM leverancier
        WHERE Id = p_Id
    );

    COMMIT;
END$$

DELIMITER ;

-- ============================================================
-- Einde script
-- ============================================================
