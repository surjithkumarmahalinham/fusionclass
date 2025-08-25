<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MYTHILY M
# DATE		   : JAN 29 2014
# DESCRIPTION  : FUS_VRF_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_VRF_IMPL extends DBObject
{
	var $FVI_ID;
	var $FVI_CUSTOMER_NAME;
	var $FVI_VRF;
	var $FVI_RD;
	var $FVI_RT;
	var $FVI_FUSION_ID;
	var $FVI_CREATED_BY;
	var $FVI_MODIFIED_BY;
	var $FVI_CREATED_ON;
	var $FVI_MODIFIED_ON;
	var $FVI_ACTIVE_STATUS;
			

	function FUS_VRF_IMPL($FVI_ID=null)
	{
		parent::DBObject("FUS_VRF_IMPL", array("FVI_ID"));

		if (null != $FVI_ID)
		{
			$this->FVI_ID = $FVI_ID;
			$result = $this->Load($this->FVI_ID);
		}

		return $result;
	}

	function Load($FVI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FVI_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FVI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FVI_ID);

		return $result;
	}


	function Delete($FVI_ID=null)
	{
		if (null != $FVI_ID)
		{
			$result = $this->DeleteByPK(array($FVI_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
			"FVI_ID",
			"FVI_CUSTOMER_NAME",
			"FVI_VRF",
			"FVI_RD",
			"FVI_RT",
			"FVI_FUSION_ID",
			"FVI_CREATED_BY",
			"FVI_MODIFIED_BY",
			"FVI_CREATED_ON",
			"FVI_MODIFIED_ON",
			"FVI_ACTIVE_STATUS"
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