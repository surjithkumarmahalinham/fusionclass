<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : CBC_USERS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class CBC_USERS extends DBObject
{
	
	var  $CU_INCID;
	var  $CU_USERID;
	var  $CU_DEPT;
	var  $CU_STATUS;
	var  $CU_UPDATED_BY;
	var  $CU_UPDATED_ON;
	var  $CU_LOCATION;
	var  $CU_REGION;
	var  $CU_UTYPE;
	var  $CU_HO_USER_CHECK;
	var  $CU_CREATED_ON;

	var $FieldList = "CU_INCID,CU_USERID,CU_DEPT, CU_STATUS, CU_UPDATED_BY, CU_UPDATED_ON,CU_LOCATION, CU_REGION,CU_UTYPE,CU_HO_USER_CHECK,CU_CREATED_ON";

	function CBC_USERS($CU_INCID=null)
	{
		parent::DBObject("CBC_USERS", array("CU_INCID"));

		if (null != $CU_INCID)
		{
			$this->CU_INCID = $CU_INCID;
			$result = $this->Load($this->CU_INCID);
		}

		return $result;
	}

	function Load($CU_INCID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($CU_INCID)))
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
		//		$this->CU_INCID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->CU_INCID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->CU_INCID);

		return $result;
	}


	function Delete($CU_INCID=null)
	{
		if (null != $CU_INCID)
		{
			$result = $this->DeleteByPK(array($CU_INCID),$rowsDeleted);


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
			$this->fieldsArray = array("CU_INCID","CU_USERID","CU_DEPT","CU_STATUS","CU_UPDATED_BY","CU_UPDATED_ON","CU_LOCATION", "CU_REGION","CU_UTYPE","CU_HO_USER_CHECK","CU_CREATED_ON");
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