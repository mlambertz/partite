CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `Statistiche2`(in squadra varchar(30) )
BEGIN

set  @sq:= squadra ;  
set  @cmp:="Campionato" ;
set  @cmpTemp:= null;
set  @datapartite := "2020-09-01";
set  @t :=0 ;
set  @vittorie :=0 ;
set  @vitParzA :=0;
set  @vitParzB :=0 ;
set  @sqa :="Elenco squadre";
set @idx :=null;
set @idxfound := null ;
set @perse :=0;
set @pareggiA:=0;
set @pareggiB:=0;

set @powerSquadra:=0;
set @golfatti := 0;set @golfatta= 0;set @golsubita= 0;set @golsubitb= 0;set @golSubiti= 0;set @GolGol=0;

 set @vittorieCasa=0;set @vittorieFuoriCasa=0;set @PerseCasa=0;set @PerseFuoriCasa=0;set @GolGol1=0;set @GolGol2=0;set @zeroGol1=0;set @zeroGol2=0;


SELECT `SquadreECampionati`.`Campionato` into @cmp  FROM `schedine`.`SquadreECampionati` where `SquadreECampionati`.`squadra` = @sq limit 1 ; 


if @cmp  = "[Svezia / AllSveskan]" then
 set @datapartite := "2021-04-01";
 elseif  ( @cmp  = "[Japan / J1]") then
 set @datapartite := "2021-02-18";
 end if;



# attenzione che esiste oltre alla juve come juventus il juvestabia

 SELECT `SquadreECampionati`.`squadra` into @sqa   FROM `schedine`.`SquadreECampionati`  where `SquadreECampionati`.`squadra` = @sq limit 1   ; 
# se l'elemento non esite non pouo cancellarlo devo fare l update
SELECT  `PowerSquadra`.`idPowerSquadra` into @idxfound  FROM `schedine`.`PowerSquadra` where `PowerSquadra`.`Squadra` like concat("%",@sq)  LIMIT 1 ;
SELECT count(idRisDiretta) into  @vitParzA   FROM `schedine`.`RisDiretta` where (squadraA = @sq and risA > risB) AND `RisDiretta`.`data` > @datapartite  ; 
SELECT count(idRisDiretta) into @vitParzB   FROM `schedine`.`RisDiretta` where squadraB = @sq  and  risB > risA  and `RisDiretta`.`data` > @datapartite  ;
set @vittorie :=  @vitParzA + @vitParzB;

SELECT count(idRisDiretta)  into @perse FROM `schedine`.`RisDiretta` where (squadraA = @sq   and risA < risB and `RisDiretta`.`data` > @datapartite)or (squadraB = @sq  and  risB < risA and `RisDiretta`.`data` > @datapartite) ; 
SELECT count(idRisDiretta) into @pareggiA  FROM `schedine`.`RisDiretta` where squadraA = @sq  and `RisDiretta`.`data`> @datapartite and risA = risB  ; 
SELECT count(idRisDiretta)  into @pareggiB  FROM `schedine`.`RisDiretta` where squadraB = @sq  and `RisDiretta`.`data`> @datapartite and risA = risB  ; 

set @pareggiate := @pareggiA + @pareggiB ;
SELECT sum( risA  )        into  @golfatta          FROM `schedine`.`RisDiretta` where squadraA = @sq and `RisDiretta`.`data` > @datapartite   ; 
SELECT sum( risB  )        into  @golfattb          FROM `schedine`.`RisDiretta` where squadraB = @sq and `RisDiretta`.`data` > @datapartite   ; 
SELECT sum( risB  )        into  @golsubita                FROM `schedine`.`RisDiretta` where squadraA = @sq  and `RisDiretta`.`data` > @datapartite ; 
SELECT sum( risA  )        into  @golsubitb                FROM `schedine`.`RisDiretta` where squadraB = @sq   and `RisDiretta`.`data` > @datapartite ; 

SELECT count(idRisDiretta)    into  @vittorieCasa         FROM `schedine`.`RisDiretta` where squadraA = @sq and risA > risB and `RisDiretta`.`data` > @datapartite ; 
SELECT count(idRisDiretta)    into  @vittorieFuoriCasa    FROM `schedine`.`RisDiretta` where squadraB = @sq and risB > risA  and `RisDiretta`.`data` > @datapartite;  
SELECT count(idRisDiretta)    into  @PerseCasa            FROM `schedine`.`RisDiretta` where squadraA = @sq and risA < risB  and `RisDiretta`.`data` > @datapartite ; 
SELECT count(idRisDiretta)    into  @PerseFuoriCasa       FROM `schedine`.`RisDiretta` where squadraB = @sq and risB < risA  and `RisDiretta`.`data` > @datapartite  ; 
SELECT count(idRisDiretta)    into  @GolGol1              FROM `schedine`.`RisDiretta` where squadraA = @sq and risA > 0 and  risB > 0  and `RisDiretta`.`data` > @datapartite; 
SELECT count(idRisDiretta)    into  @GolGol2              FROM `schedine`.`RisDiretta` where squadraB = @sq and risA > 0 and  risB > 0  and `RisDiretta`.`data` > @datapartite ; 

SELECT count(idRisDiretta)    into  @zeroGol1             FROM `schedine`.`RisDiretta` where squadraB = @sq and risA = 0 and `RisDiretta`.`data` > @datapartite; 
SELECT count(idRisDiretta)    into  @zeroGol2             FROM `schedine`.`RisDiretta` where squadraA = @sq and risB = 0 and `RisDiretta`.`data` > @datapartite ; 


set @zeroGol = @zeroGol1 + @zeroGol2;
set @GolGol = @GolGol1 + @GolGol2 ;

set @golfatti    =(@golfatta + @golfattb );  
set @golsubiti   =(@golsubita + @golsubitb) ;  

set @totmatch = @perse  + @vittorie + @pareggiate ; 

set @media_gol_subiti := round( @golsubiti / @totmatch ,2 );
set @media_gol_fatti := round( @golfatti / @totmatch ,2 );

set @stat_golpartitaa = round(@golfatti/ @golsubiti,2) ;
set @puntiTotalizzati = (@vittorie * 3) + @pareggiate ;

#last punti 5 e 10
 drop table if exists mk5 ; 
 drop table if exists mk10;
 drop table if exists StatisticheSQ ;

 #set @sq = "Juventus" ;
 #https://dev.mysql.com/doc/refman/8.0/en/create-temporary-table.html for future 
 CREATE TEMPORARY TABLE mk5 SELECT    if(vittoria=@sq ,3, if(vittoria="P",1,0 ) ) as punti5 , @sq , data FROM `schedine`.`RisDiretta` where squadraA = @sq  or squadraB= @sq having data > @datapartite order by data desc  limit 5; 
  


 select sum(punti5) into @punti5 from mk5  ;

 
 CREATE TEMPORARY TABLE mk10 SELECT    if(vittoria=@sq ,3, if(vittoria="P",1,0 ) ) as punti10 , @sq , data FROM `schedine`.`RisDiretta` where squadraA = @sq  or squadraB= @sq having data > @datapartite order by data desc  limit 10; 
 
 select sum(punti10) into @punti10 from mk10  ; 
 
 create temporary table StatisticheSQ select `RisDiretta`.`Giornata` , if((risA+ risB)> 2,"over25",null ) as ov25  ,if(risA>0 and risB>0,"golgol",null ) as golgol,`RisDiretta`.`risA`,`RisDiretta`.`risB`, `RisDiretta`.`squadraA`,`RisDiretta`.`squadraB` ,`RisDiretta`.`data`  FROM `schedine`.`RisDiretta`  where  `RisDiretta`.`data` > '2020-09-01'  group by Giornata,data,squadraA ,squadraB, risA ,risB having `RisDiretta`.`squadraA` like concat('%',@sqa,'%')   or `RisDiretta`.`squadraB` like concat("%",@sqa, "%" )  ;
  

#inizio calcolo statistiche over e gol gol
set @totStatiche :=0 ;

select count(data) into @totStatiche from StatisticheSQ ;
select count(data) into @totStaticheOver25 from StatisticheSQ where ov25 ="over25"  ;
select count(data) into @totStaticheGolGol from StatisticheSQ where golgol ="golgol"  ;
 set  @stat_golgol := (10 / @totStatiche) * @totStaticheGolGol;
 set  @stat_over25 := (10 / @totStatiche) * @totStaticheOver25;
 
 
#fine calcolo statitischie


#inizio calcolo potenza squadra questa voce perche ci potrebbero essere delle squadre nuove da scaratre
# oppure da osservare soltanto NON vine inserito in Power al momento

select  squadra_valore into @powerSquadra from squadre where squadra_nome like concat("%"  ,@sqa , "%");

#fine calcolo potenza squadra 


if ( @idxfound > 0 ) then
set  @idx := @idxfound  ; 
 else  set @idx := null; 
 
 end if;

## se e nuovo ha un valore predefinto NULL
if ( ISNULL(@idx)) THEN
INSERT INTO `schedine`.`PowerSquadra` (
`Squadra`,`Campionato`,`Giocate`,`Vinte`,`Perse`,`Pareggiate`,`GolFatti`,`GolSubiti`,`Last10`,
`Last5`,`indice`,`mediaGol`,`PuntiTotalizzati`,`stat_over25`,`stat_GolGol`) VALUES 
(@sq , @cmp,@totmatch,@vittorie,@perse,@pareggiate, @golfatti , @golSubiti, @punti10,@punti5,null,@stat_golpartitaa,@puntiTotalizzati ,@stat_over25, @stat_golgol);

else

UPDATE `schedine`.`PowerSquadra`
SET
`Squadra`=@sq,
`Campionato`=@cmp,
`Giocate`=@totmatch,
`Vinte`=@vittorie,
`Perse`=@perse,
`Pareggiate`=@pareggiate,
`GolFatti`=@golfatti,
`GolSubiti`=@golsubiti,
`mediaGol`=@stat_golpartitaa,
`puntiTotalizzati`=@puntiTotalizzati,
`Last5`=@punti5,
`Last10`=@punti10,
`stat_over25`=@stat_over25,
`stat_GolGol`= @stat_golgol ,
`mediaGolFatti`= @media_gol_fatti ,
`mediaGolSubiti`= @media_gol_subiti 


where 
`idPowerSquadra`=@idx ;
end if;
 
select 
@idx as idPowerSquadra ,
 @sq as Squadra , 
		@cmp as Campionato ,
		@totmatch as giocate ,   
		@vittorie as VittorieTotali ,  
        @vittorieCasa  as VittorieCasa , 
        @vittorieFuoriCasa as VittorieFuori,   
		@perse as PerseTotali ,
        @PerseCasa as PerseIncasa , 
        @PerseFuoriCasa as PerseFuoriCasa ,                
        @pareggiate as pareggiate , 
        @golfatti as Gol_Fatti , 
        @golsubiti  as GolSubiti ,
        @GolGol as GolGol      ,
        @stat_golpartitaa as StatMediaGol,
        @puntiTotalizzati as PuntiTotali        ,
        @zerogol as PartiteNoGoalSubiti,
        @punti5 as Last5,
        @punti10 as Last10 ,
        @stat_over25 as stat10over, 
        @stat_golgol as stat10gg   ,
        @media_gol_subiti as mediaGolSubiti ,
        @media_gol_fatti as mediaGolFatti  ,
        @powerSquadra as powerSquadra;

Commit;
set @idx:= null ;

END