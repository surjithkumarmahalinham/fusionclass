<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_FIREWALL_SERVICE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_FIREWALL_SERVICE extends DBObject
{



	var $FFS_ID;
	var $FFS_SOW_LOCTIONID;
	var $FFS_SOW_FEASIBILITYID;
	var $FFS_SOURCESUBNET;
	var $FFS_DESTISUBNET;
	var $FFS_APPLIPORT;
	var $FFS_ACTION;
	var $FFS_CREATED_BY;
	var $FFS_CREATED_ON ;


	function FUS_FIREWALL_SERVICE($FFS_ID=null)
	{
		parent::DBObject("FUS_FIREWALL_SERVICE", array("FFS_ID"));

		if (null != $FFS_ID)
		{
			$this->FFS_ID = $FFS_ID;
			$result = $this->Load($this->FFS_ID);
		}

		return $result;
	}

	function Load($FFS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFS_ID)))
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
		//		$this->FFS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FFS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFS_ID);

		return $result;
	}


	function Delete($FFS_ID=null)
	{
		if (null != $FFS_ID)
		{
			$result = $this->DeleteByPK(array($FFS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FFS_ID",
									   "FFS_SOW_LOCTIONID",
									   "FFS_SOW_FEASIBILITYID",
									   "FFS_SOURCESUBNET",
									   "FFS_DESTISUBNET",
									   "FFS_APPLIPORT",
									   "FFS_ACTION",
									   "FFS_CREATED_BY",
									   "FFS_CREATED_ON ");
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