CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `START`()
BEGIN  

Create View TopTeam as SELECT Squadra,Campionato,Giocate,Last5, Last10 FROM schedine.PowerSquadra;

UPDATE `schedine`.`RisDiretta` SET 
    `vittoria` = 'P'
WHERE
    risA = risB;
        
UPDATE `schedine`.`RisDiretta` SET 
    `vittoria` = squadraA
WHERE
    risA > risB;

UPDATE `schedine`.`RisDiretta` 
SET 
    `vittoria` = squadraB
WHERE
    risA < risB;


set @giorni :=0;
select count(segno1) into @giorni from `schedine`.`pronostici` where `pronostici`.`data` > now()  ;


SELECT @giorni AS 'Eventi Futuri';

UPDATE `schedine`.`config` 
SET 
    `val_num` = @giorni,
    `val_testo` = '',
    `val_delete` = 0
WHERE
    `parametro` = 'eventi_futuri';

call Storico("Aggiornati i campi procedura Start",null) ;

END