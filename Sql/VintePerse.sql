 set @a :=0;
SELECT    if( strcmp("Roma",vittoria ),  @a:= @a+ 0,@a:=@a+3  ) as o  from RisDiretta as c  where c.squadraA ="Roma"  or c.squadraB ="Roma"  and c.vittoria = "Roma"  order by data desc limit 7

