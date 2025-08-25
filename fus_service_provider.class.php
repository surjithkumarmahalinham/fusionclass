<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SERVICE_PROVIDER extends DBObject
{
	var $FSP_ID;
	var $FSP_SPROVIDER_NAME;
	var $FSP_GCREATED_BY;
	var $FSP_GCREATED_ON;
	var $FSP_GMODIFIED_BY;
	var $FSP_GMODIFIED_ON;
	var $FSP_ABBREVIATION;
	var $FSP_CITY;
	var $FSP_ADDRESS1;
	var $FSP_PINCODE;
	var $FSP_ADDRESS2;
	var $FSP_ADDRESS3;
	var $FSP_STATE;
		

	function FUS_SERVICE_PROVIDER($FSP_ID=null)
	{
		parent::DBObject("FUS_SERVICE_PROVIDER", array("FSP_ID"));

		if (null != $FSP_ID)
		{
			$this->FSP_ID = $FSP_ID;
			$result = $this->Load($this->FSP_ID);
		}

		return $result;
	}

	function Load($FSP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSP_ID)))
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
		//		$this->FSP_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSP_ID);

		return $result;
	}


	function Delete($FSP_ID=null)
	{
		if (null != $FSP_ID)
		{
			$result = $this->DeleteByPK(array($FSP_ID),$rowsDeleted);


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
			"FSP_ID",
			"FSP_SPROVIDER_NAME",
			"FSP_GCREATED_BY",
			"FSP_GCREATED_ON",
			"FSP_GMODIFIED_BY",
			"FSP_GMODIFIED_ON",
			"FSP_ABBREVIATION",
			"FSP_CITY",
			"FSP_ADDRESS1",
			"FSP_ADDRESS2",
			"FSP_ADDRESS3",
			"FSP_PINCODE",			
			"FSP_STATE",			
			"FSP_STATUS"
			);

			//$this->fieldsArray = array("FSP_ID","FBE_INV_NO");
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