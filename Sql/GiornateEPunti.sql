 set @sq :="Roma";
 set @sq :="Monaco" ;
 set  @punti  := 0 ;
 drop table mk5;
 CREATE TEMPORARY TABLE mk5 SELECT    if(vittoria=@sq ,3, if(vittoria="P",1,0 ) ) as punti5 , @sq , data, giornata ,
 if(vittoria=@sq ,@punti:=@punti + 3, if(vittoria="P",@punti := @punti + 1, @punti:= @punti  + 0 ) ) as punti2 
 
 FROM schedine.RisDiretta where (squadraA = @sq  or squadraB= @sq) and  data > '2020-09-15' order by giornata  asc ; 
 #select sum(punti5) into @punti5 from mk5 ;
 select  * from mk5 ;
 