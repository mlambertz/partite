<?php
class Risultati_model  extends CI_Model {



public function main  ($like = null ) {
	$sql ="SELECT distinct Campionato  FROM schedine.RisDiretta " ;
	$query = $this->db->query($sql);
	return $query->result_array();
}

public function risultatiRegistrati  ($Campionato = "[Italy / Serie A]" )
{
	
	$sql ="SELECT * FROM schedine.RisDiretta where Campionato = '{$Campionato}' order by idRisDiretta desc limit 25 ; " ;

	$query = $this->db->query($sql ) ;
		$res =  $query->result_array();
	return $res  ;
		


}


public function risultatiRegistrati2  ($like = null )
{
		$sql ="SELECT distinct Campionato  FROM schedine.RisDiretta where Campionato    limit 15 " ;

	$query = $this->db->query($sql);

	return $query->result_array();


}

}
