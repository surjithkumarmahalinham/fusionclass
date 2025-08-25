<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_CLOUD_CL extends DBObject
{
		var $FMCC_ID;
		var $FMCC_BACKUP_IP_ADDR;
		var $FMCC_SAN_REQUEST_FROM;
		var $FMCC_AVAILABLE_HOST;
		var $FMCC_AVAILABLE_STORAGE;
		var $FMCC_PSS;
		var $FMCC_DATA_SHEET;
		//var $FMCC_ISO_IMAGES;
		var $FMCC_SPLA_LICENSE;
		var $FMCC_VLAN_IP_ADDR;
		var $FMI_ID;
		var $FMCC_ACTIVE_STATUS;
		var $FMCC_REMARKS;
		var $FMCC_CREATED_BY;
		var $FMCC_CREATED_ON;
		var $FMCC_MODIFIED_BY;
		var $FMCC_MODIFIED_ON;
		var $FMCC_BSM_TAGGING;
		var $FMCC_PRODUCTION_IP;
		var $FMI_ORDER_NO;

	function FUS_MITSPOST_CLOUD_CL($FMCC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_CLOUD_CL", array("FMCC_ID"));

		if (null != $FMCC_ID)
		{
			$this->FMCC_ID = $FMCC_ID;
			$result = $this->Load($this->FMCC_ID);
		}

		return $result;
	}

	function Load($FMCC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMCC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMCC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMCC_ID);

		return $result;
	}


	function Delete($FMCC_ID=null)
	{
		if (null != $FMCC_ID)
		{
			$result = $this->DeleteByPK(array($FMCC_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
			"FMCC_ID",
			"FMCC_BACKUP_IP_ADDR",
			"FMCC_SAN_REQUEST_FROM",
			"FMCC_AVAILABLE_HOST",
			"FMCC_AVAILABLE_STORAGE",
			"FMCC_PSS",
			"FMCC_DATA_SHEET",
			//"FMCC_ISO_IMAGES",
			"FMCC_SPLA_LICENSE",
			"FMCC_VLAN_IP_ADDR",
			"FMI_ID",
			"FMCC_ACTIVE_STATUS",
			"FMCC_REMARKS",
			"FMCC_CREATED_BY",
			"FMCC_CREATED_ON",
			"FMCC_MODIFIED_BY",
			"FMCC_MODIFIED_ON",
			"FMCC_BSM_TAGGING",
			"FMCC_PRODUCTION_IP",
			"FMI_ORDER_NO"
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
