CREATE 
    ALGORITHM = UNDEFINED 
    DEFINER = `mlambertz`@`localhost` 
    SQL SECURITY DEFINER
VIEW `TopOver25` AS
    SELECT 
        `PowerSquadra`.`Squadra` AS `Squadra`,
        `PowerSquadra`.`Campionato` AS `Campionato`,
        `PowerSquadra`.`Giocate` AS `Giocate`,
        `PowerSquadra`.`mediaGol` AS `mediaGol`
    FROM
        `PowerSquadra`
    WHERE
        (`PowerSquadra`.`mediaGol` > 1.5)