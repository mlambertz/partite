CREATE DEFINER=`mlambertz`@`localhost` PROCEDURE `RisInComune`(IN sq1  varchar(25), IN sq2 varchar(24) )
BEGIN

#set @sq = "Sampdoria" ;
#set @sqOut ="Milan" ;


set @sq = sq1  ;
set @sqOut = sq2 ;
  drop table if exists  mk1 , mk3, mk4, mk2  ;
#drop table mk2 ;
create temporary table mk1  select * from RisDiretta where squadraA = @sq having data > "2020-09-01";
create temporary table mk2  select * from RisDiretta where squadraA = @sqOut having data > "2020-09-01";
create temporary table mk3  select * from RisDiretta where squadraB = @sq having data > "2020-09-01";
create temporary table mk4  select * from RisDiretta where squadraB = @sqOut having data > "2020-09-01";


#select  * from RisDiretta    where squadraA =@sq  or squadraA =@sqOut  having data > "2020-09-01" order by squadraB asc;
	
 select mk1.squadraA as 'Sq1' , mk2.squadraA as 'Sq2' ,concat("<b class='evi'>", mk2.squadraB, "</b>" )as 'contro', mk1.risA as 'HrisA',mk1.risB as 'HrisB',mk2.risA  as 'OriA' ,mk2.risB as 'OrisB',mk1.vittoria as win1 , mk2.vittoria as win2  , mk1.Giornata as GioA, mk2.Giornata as GioB from mk1  inner join mk2  on mk1.squadraB = mk2.squadraB 
union
select mk3.squadraB, mk4.squadraB , concat("<b class='evi'>", mk3.squadraA ,"</b>") , mk3.risB,mk3.risA,mk4.risB,mk4.risA,mk3.vittoria, mk4.vittoria , mk3.Giornata,mk4.Giornata from mk3  inner join mk4  on mk3.squadraA = mk4.squadraA ;

END