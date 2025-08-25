<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : MONDAY, NOVEMBER 23 2009
# DESCRIPTION  : FUS_CONN_FTO_FIBER CLASS
############################################################################
class FUS_CONN_FTO_FIBER extends DBObject{

	// Declaring the class variables

	var $FCFF_ID;
	var $FCFF_FIBRE_SELECTION;
	var $FCFF_LINKTYPE;
	var $FCFF_SERVICE_TYPE;
	var $FCFF_TOTAL_KM;
	var $FCFF_SLA_COMM;
	var $FCFF_TOT_OPEX;
	var $FCFF_TOT_CAPEX;
	var $FCFF_SERVICE_PROV;
	var $FCFF_TIMELINE;
	var $FCFF_ISSUES_IDS;
	var $FCFF_REMARKS;
	var $FCFF_CREATED_BY;
	var $FCFF_CREATED_ON;
	var $FCFF_MODIFIED_BY;
	var $FCFF_MODIFIED_ON;
	var $FCFF_STATUS;
	var $FCF_FEASIBILITY_ID;  
	var $FCFF_ATTACHMENT;

	/*
	*  Constructor for Mailing PRE ORDER - BASS part class
	*/

	function FUS_CONN_FTO_FIBER($FCF_FEASIBILITY_ID = null) {

		parent::DBObject("FUS_CONN_FTO_FIBER",array("FCF_FEASIBILITY_ID"));
		$result = array();

		if($FCF_FEASIBILITY_ID != null){
			$this->FCF_FEASIBILITY_ID = $FCF_FEASIBILITY_ID;
			$result = $this->load($this->FCF_FEASIBILITY_ID);
		}
		return $result;
	}

	/*
	*  Function for loading the Connectivity BGP Details based on the FCF_FEASIBILITY_ID
	*
	* 	Parameter : $FCF_FEASIBILITY_ID
	*/

	function Load($FCF_FEASIBILITY_ID){

		if ($conn_records = $this->LoadByPK(array($FCF_FEASIBILITY_ID))){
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

		$result = $this->UpdateByPK(array($this->FCF_FEASIBILITY_ID), $valuesArray, $rowsUpdated);
		if (!$result) return false;
		$this->Load($this->FCF_FEASIBILITY_ID);

		return $result;
	}


	function Delete($FCF_FEASIBILITY_ID=null)
	{
		if (null != $FCF_FEASIBILITY_ID)
		{
			$result = $this->DeleteByPK(array($FCF_FEASIBILITY_ID),$rowsDeleted);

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
			$this->fieldsArray = array("FCFF_ID",
			"FCFF_FIBRE_SELECTION",
			"FCFF_LINKTYPE",
			"FCFF_SERVICE_TYPE",
			"FCFF_TOTAL_KM",
			"FCFF_SLA_COMM",
			"FCFF_TOT_OPEX",
			"FCFF_TOT_CAPEX",
			"FCFF_SERVICE_PROV",
			"FCFF_TIMELINE",
			"FCFF_ISSUES_IDS",
			"FCFF_REMARKS",
			"FCFF_CREATED_BY",
			"FCFF_CREATED_ON",
			"FCFF_MODIFIED_BY",
			"FCFF_MODIFIED_ON",
			"FCFF_STATUS",  
			"FCFF_ATTACHMENT",
			"FCF_FEASIBILITY_ID");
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
}
?>