CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `START`()
BEGIN  
drop view TopTeam;
Create View TopTeam as SELECT Squadra,Campionato,Giocate,Last5, Last10 FROM schedine.PowerSquadra order by Last5 asc;


drop view TopOver25;
Create view TopOver25 as select Squadra, Campionato, Giocate ,mediaGol from 
schedine.PowerSquadra where mediaGol > 1.5 order by mediaGol desc ;

# metto  il nome della squadra fuori casa 

update  pronostici set SquadraFuori = substring(evento,instr(evento,'-')+1 ) ;
update pronostici set SquadraHome =  mid( evento, instr(evento,']' )+1 , instr(evento," -")-instr(evento,"] " ))  ;

#fine metto il nome dell squadra fuori casa 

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

update squadre as s 
  inner join  TopTeam  as   t  on  t.Squadra = s.squadra_nome 
  set  s.squadra_valore = 100
where  t.Last5 > 9 ;


call Storico("Aggiornati le squadre top team ",null) ;



END