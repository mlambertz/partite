<?php
class Risultati_model  extends CI_Model {



public function main  ($like = null ) {		

	$sql ="SELECT distinct Campionato  FROM schedine.RisDiretta " ;
	$query = $this->db->query($sql);
	return $query->result_array();


}



public function risultatiRegistrati  ($like = null ){
	$sql ="SELECT * FROM schedine.RisDiretta where Campionato = ? order by data desc   limit 30 " ;
	$query = $this->db->query($sql, "[Italy / Serie A]");
	return $query->result_array();
}


public function risultatiRegistrati2  ($like = null ) {
		$sql ="SELECT distinct Campionato  FROM schedine.RisDiretta where Campionato    limit 30 " ;

	$query = $this->db->query($sql);

	return $query->result_array();


}

}