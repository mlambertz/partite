set		@sq:= "Napoli" ;  
SELECT  * FROM schedine.RisDiretta where data > '2020-07-01' AND (squadraA =  @sq or squadraB = @sq ) ORDER BY data DESC LIMIT 5