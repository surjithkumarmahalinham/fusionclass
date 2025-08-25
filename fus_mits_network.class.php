<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITS_NETWORK extends DBObject
{
	var $FMN_ID;
	var $FMS_ID;
	var $FMN_BANDWIDTH;
	var $FMN_BANDWIDTH_RANGE;
	var $FMN_SUBNET;
	var $FMN_SUBNET_TYPE;
	var $FMN_NAT;
	var $FMN_CREATED_BY;
	var $FMN_CREATED_ON;
	var $FMN_MODIFIED_BY;
	var $FMN_MODIFIED_ON;
	var $FMN_ACTIVE_STATUS;
	var $FMI_ORDER_NO;
	var $FMN_ITER;

	
	function FUS_MITS_NETWORK($FMN_ID=null)
	{
		parent::DBObject("FUS_MITS_NETWORK", array("FMN_ID"));

		if (null != $FMN_ID)
		{
			$this->FMN_ID = $FMN_ID;
			$result = $this->Load($this->FMN_ID);
		}

		return $result;
	}

	function Load($FMN_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMN_ID)))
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
		//		$this->FMN_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMN_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMN_ID);

		return $result;
	}


	function Delete($FMN_ID=null)
	{
		if (null != $FMN_ID)
		{
			$result = $this->DeleteByPK(array($FMN_ID),$rowsDeleted);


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
				"FMN_ID",
				"FMS_ID",
				"FMN_BANDWIDTH",
				"FMN_BANDWIDTH_RANGE",
				"FMN_SUBNET",
				"FMN_SUBNET_TYPE",
				"FMN_NAT",
				"FMN_CREATED_BY",
				"FMN_CREATED_ON",
				"FMN_MODIFIED_BY",
				"FMN_MODIFIED_ON",
				"FMI_ORDER_NO",
				"FMN_ACTIVE_STATUS",
				"FMN_ITER"
			);

			//$this->fieldsArray = array("FMN_ID","FBE_INV_NO");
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