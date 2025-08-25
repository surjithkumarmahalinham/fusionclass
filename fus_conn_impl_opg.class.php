<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, NOVEMBER 18 2009
# DESCRIPTION  : FUS_CONN_IMPL_OPG CLASS
############################################################################
class FUS_CONN_IMPL_OPG extends DBObject{

	// Declaring the class variables

	var $FCIO_ID;
	var $FCIO_ACCEPT_HOLD_DATE;
	var $FCIO_REMARKS;
	var $FCIO_CREATED_BY;
	var $FCIO_MODIFIED_BY;
	var $FCIO_CREATED_ON;
	var $FCIO_MODIFIED_ON;
	var $FCIO_FLOW_STATUS;
	var $FCIO_STATUS;
	var $FCI_ID;
	var $FCIO_OPG_SUIR_STATUS;
	var $FCIO_OPG_SUIR_REMARKS;
	var $FCIO_ACCEPT_SUIR_DATE;
	var $FCIO_SUIR_ACCEPTEDON;
	var $FCIO_BILLING_BY;
	var $FCIO_BILLING_ON;

	/*
	*  Constructor for Mailing PRE ORDER - BASS part class
	*/

	function FUS_CONN_IMPL_OPG($FCI_ID = null) {

		parent::DBObject("FUS_CONN_IMPL_OPG",array("FCI_ID"));
		$result = array();

		if($FCI_ID != null){
			$this->FCI_ID = $FCI_ID;
			$result = $this->load($this->FCI_ID);
		}
		return $result;
	}

	/*
	*  Function for loading the Connectivity BGP Details based on the FCI_ID
	*
	* 	Parameter : $FCI_ID
	*/

	function Load($FCI_ID){

		if ($conn_records = $this->LoadByPK(array($FCI_ID))){
			$this->SetValuesToMembers($conn_records[0]);
			return true;
		}
		else{
			return false;
		}
	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		//echo"<pre>";
		//print_r($this->GetValuesFromFields());

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->FEASIBILITYID = $insertedId;

		return $success;
	}

	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCI_ID), $valuesArray, $rowsUpdated);
		if (!$result) return false;
		$this->Load($this->FCI_ID);

		return $result;
	}


	function Delete($FCI_ID=null)
	{
		if (null != $FCI_ID)
		{
			$result = $this->DeleteByPK(array($FCI_ID),$rowsDeleted);

			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}

	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array("FCIO_ID",
			"FCIO_ACCEPT_HOLD_DATE",
			"FCIO_REMARKS",
			"FCIO_CREATED_BY",
			"FCIO_MODIFIED_BY",
			"FCIO_CREATED_ON",
			"FCIO_MODIFIED_ON",
			"FCIO_FLOW_STATUS",
			"FCIO_STATUS",
			"FCIO_OPG_SUIR_STATUS",
			"FCIO_OPG_SUIR_REMARKS",
			"FCIO_ACCEPT_SUIR_DATE",
			"FCIO_SUIR_ACCEPTEDON",
			"FCIO_BILLING_BY",
			"FCIO_BILLING_ON",
			"FCI_ID");
		}
	}

	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}

    function fnGetSpoke($cust_name)
    {
		$sqlDom = "SELECT A.ORDER_NO,A.LINK_ID,A.LINK_LAST_MILE,A.PO_DATE,A.CUSTOMER_PO,A.LINK_SPEED,A.LINK_SPEED_UNIT,B.FCI_PORTIR_DATE,A.SITECODE
                   from FUS_LINK_CONNECTIVITY A,FUS_CONN_IMPL B,FUS_CONN_IMPL_OPG C WHERE A.LINK_ID = B.FCI_LINKID AND A.HEADER_ID = B.FCI_HEADER_ID AND B.FCI_ID = C.FCI_ID AND FCI_FLOW_STATUS = 31 AND FCI_OPG_STATUS = 34 AND B.FCI_ACTIVE_STATUS = 'Y' AND A.CUSTOMER_NAME='THE HINDUSTHAN CO-OPERATIVE BANK LTD-CONNECTIVITY' AND A.HUB_SPOKE_POINT='Any To Any'";
//	    echo $sqlDom;
		$res =  DB::ExecuteQuery($sqlDom);
		return $res ;

	}
	
	function salesEmailID($cust_no)
    {
		$sales_query = "SELECT EMAIL_ADDRESS FROM FUS_SALES_CUST_MAP_MV WHERE ACCOUNT_NO = '".$cust_no."'";
		$res =  DB::ExecuteQuery($sales_query);
		 
		$arr = array();

	       for($i=0;$i<count($res);$i++){
			$email = $res[$i]['EMAIL_ADDRESS'];
			$arr =  explode('@', $email);
			$sales_res[$i] = $arr[0];
			
		}
                $final_arr = array_unique($sales_res);		 
		return implode(",",$final_arr);

	}
}
?>