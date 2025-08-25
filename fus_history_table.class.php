<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Connectivity Post-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *	 File used to store the BGP details.
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 23rd Oct 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

class FUS_HISTORY_TABLE extends DBObject{

	// Declaring the class variables

	var $FHT_ID;
	var $FHT_CREATED_BY;
	var $FHT_CREATED_ON;
	var $FHT_MODIFIED_BY;
	var $FHT_MODIFIED_ON;
	var $FHT_TABLE_NAME;
	var $FHT_TABLE_PRIMARY_ID;
	var $FHT_DELETED_BY;
	var $FHT_COMMENTS;

	/*
	*  Constructor for Mailing PRE ORDER - BASS part class
	*/

	function FUS_HISTORY_TABLE($FHT_ID = null) {

		parent::DBObject("FUS_HISTORY_TABLE",array("FHT_ID"));
		$result = array();

		if($FHT_ID != null){
			$this->FHT_ID = $FHT_ID;
			$result = $this->load($this->FHT_ID);
		}
		return $result;
	}

	/*
	*  Function for loading the Connectivity BGP Details based on the FHT_ID
	*
	* 	Parameter : $FHT_ID
	*/

	function Load($FHT_ID){

		if ($conn_records = $this->LoadByPK(array($FHT_ID))){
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

		$result = $this->UpdateByPK(array($this->FHT_ID), $valuesArray, $rowsUpdated);
		if (!$result) return false;
		$this->Load($this->FHT_ID);

		return $result;
	}


	function Delete($FHT_ID=null)
	{
		if (null != $FHT_ID)
		{
			$result = $this->DeleteByPK(array($FHT_ID),$rowsDeleted);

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
			$this->fieldsArray = array(	"FHT_ID",
			"FHT_CREATED_BY",
			"FHT_CREATED_ON",
			"FHT_MODIFIED_BY",
			"FHT_MODIFIED_ON",
			"FHT_TABLE_NAME",
			"FHT_TABLE_PRIMARY_ID",
			"FHT_DELETED_BY",
			"FHT_COMMENTS");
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