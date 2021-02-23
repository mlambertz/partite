 truncate table  schedine.mk5; 
 commit ;

set @sq :="Lazio" ; 
set  @punti  := 0 ; 
insert into     mk5 SELECT  null ,concat("",@sq,"") as squadre, data, giornata ,  if(vittoria=@sq ,@punti:=@punti + 3, if(vittoria="P",@punti:=@punti + 1, @punti:= @punti  + 0 )) as "punti"    FROM schedine.RisDiretta where (squadraA = @sq  or squadraB= @sq) and data >"2020-09-01" order by giornata asc  limit 20 ;
 
 set @punti:=0;
 set @sq1 :="Chelsea";
 insert into   mk5 select  null ,concat("",@sq1,"") ,data, giornata, if(vittoria=@sq1 ,@punti:=@punti + 3, if(vittoria="P",@punti:= @punti + 1, @punti:= @punti  + 0 ) ) as "punti"    FROM schedine.RisDiretta where (squadraA = @sq1  or squadraB= @sq1) and data > "2020-09-01"  order by giornata  asc limit 20  ; 
 
  
 set @punti :=0;
 set @sq1 :="Bayern" ;
insert into  mk5  select null, concat("",@sq1,"") as squadre , data , giornata  , if(vittoria=@sq1 ,@punti:=@punti + 3, if(vittoria="P",@punti:= @punti + 1, @punti:= @punti+ 0 ) ) as punti    FROM schedine.RisDiretta where (squadraA = @sq1  or squadraB= @sq1) and data > "2020-09-01"  order by giornata  asc  limit 20 ; 
 
 
 set @punti :=0;
 set @sq1 :="Pisa" ;
insert into  mk5  select null, concat("",@sq1,"") as squadre , data , giornata  , if(vittoria=@sq1 ,@punti:=@punti + 3, if(vittoria="P",@punti:= @punti + 1, @punti:= @punti+ 0 ) ) as punti    FROM schedine.RisDiretta where (squadraA = @sq1  or squadraB= @sq1) and data > "2020-09-01"  order by giornata  asc limit 20 ; 



 set @punti :=0;
 set @sq1 :="Juventus" ;
insert into  mk5  select null, concat("",@sq1,"") as squadre , data , giornata  , if(vittoria=@sq1 ,@punti:=@punti + 3, if(vittoria="P",@punti:= @punti + 1, @punti:= @punti+ 0 ) ) as punti    FROM schedine.RisDiretta where (squadraA = @sq1  or squadraB= @sq1) and data > "2020-09-01"  order by giornata  asc limit 20  ; 
 #select sum(punti5) into @punti5 from mk5 ;
 select  * from mk5   ;
 #create table mksquadre  nsert into  mk5.data, mk5.giornata, mk5.Roma from mk5;
  #create view squadre as select  mk5.data,  mk5.Roma, Atalanta from  mk5  inner join mk6  on  mk5.giornata = mk6.giornata;
 