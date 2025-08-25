<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : MONDAY, AUGUST 10 2009
# DESCRIPTION  : FUS_WEBFILTER_SERVICE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_WEBFILTER_SERVICE extends DBObject
{

	var $FWS_ID;
	var $FWS_SOW_LOCATIONID;
	var $FWS_SOW_FEASIBILITYID;
	var $FWS_WEBTYPE;
	var $FWS_CONTENT;
	var $FWS_ACTION;
	var $FWS_CREATED_BY;
	var $FWS_CREATED_ON;

	function FUS_WEBFILTER_SERVICE($FWS_ID=null)
	{
		parent::DBObject("FUS_WEBFILTER_SERVICE", array("FWS_ID"));

		if (null != $FWS_ID)
		{
			$this->FWS_ID = $FWS_ID;
			$result = $this->Load($this->FWS_ID);
		}

		return $result;
	}

	function Load($FWS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FWS_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FWS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FWS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FWS_ID);

		return $result;
	}


	function Delete($FWS_ID=null)
	{
		if (null != $FWS_ID)
		{
			$result = $this->DeleteByPK(array($FWS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FWS_ID",
			"FWS_SOW_LOCATIONID",
			"FWS_SOW_FEASIBILITYID",
			"FWS_WEBTYPE",
			"FWS_CONTENT",
			"FWS_ACTION",
			"FWS_CREATED_BY",
			"FWS_CREATED_ON"
			);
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