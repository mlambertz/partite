 drop table mk5;
 drop table mk6;
  set @sq1 :="Atalanta";
 set @sq :="Roma" ;
 set  @punti  := 0 ;
 CREATE TEMPORARY TABLE mk5 SELECT     data, giornata , if(vittoria=@sq ,@punti:=@punti + 3, if(vittoria="P",@punti := @punti + 1, @punti:= @punti  + 0 ) ) as "Roma"  FROM schedine.RisDiretta where (squadraA = @sq  or squadraB= @sq) and data >"2020-09-01" order by giornata asc ;
 
 set @punti :=0;
 CREATE TEMPORARY TABLE mk6 select  data, giornata, if(vittoria=@sq1 ,@punti:=@punti + 3, if(vittoria="P",@punti:= @punti + 1, @punti:= @punti  + 0 ) ) as "Atalanta"    FROM schedine.RisDiretta where (squadraA = @sq1  or squadraB= @sq1) and data > "2020-09-01"  order by giornata  asc ; 
 
 #select sum(punti5) into @punti5 from mk5 ;
# select  * from mk6 ;
 #select  * from mk5 ;
 
 create view squadre as select  mk5.data,  mk5.Roma, Atalanta from  mk5  inner join mk6  on  mk5.giornata = mk6.giornata;
 