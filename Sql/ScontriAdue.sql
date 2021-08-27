set @sq = "Sampdoria" ;
set @sqOut ="Milan" ;
drop table mk1 , mk3, mk4, mk2  ;
#drop table mk2 ;
create temporary table mk1  select * from RisDiretta where squadraA = @sq having data > "2020-09-01";
create temporary table mk2  select * from RisDiretta where squadraA = @sqOut having data > "2020-09-01";
create temporary table mk3  select * from RisDiretta where squadraB = @sq having data > "2020-09-01";
create temporary table mk4  select * from RisDiretta where squadraB = @sqOut having data > "2020-09-01";

select  * from mk3 ;
select * from mk4 ;
#select  * from RisDiretta    where squadraA =@sq  or squadraA =@sqOut  having data > "2020-09-01" order by squadraB asc;
	
select mk1.squadraA as Sq1 , mk2.squadraA as Sq2 ,mk2.squadraB as 'contro', mk1.risA,mk1.risB,mk2.risA,mk2.risB,mk1.vittoria, mk2.vittoria , mk1.Giornata, mk2.Giornata from mk1  inner join mk2  on mk1.squadraB = mk2.squadraB 
union
select mk3.squadraB, mk4.squadraB , mk3.squadraA , mk3.risB,mk3.risA,mk4.risB,mk4.risA,mk3.vittoria, mk4.vittoria , mk3.Giornata,mk4.Giornata from mk3  inner join mk4  on mk3.squadraA = mk4.squadraA ;