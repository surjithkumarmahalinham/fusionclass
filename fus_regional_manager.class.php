<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : Thursday, January 21 2010
# DESCRIPTION  : FUS_REGIONAL_MANAGER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_REGIONAL_MANAGER extends DBObject
{
	var $FRM_ID;
	var $FRM_REGN_MANAGER_NAME;
	var $FRM_REGION_CODE;
	var $FRM_REGION_NAME;
	var $FRM_RM_TYPE;
	var $FRM_STATUS;

	function FUS_REGIONAL_MANAGER($FRM_ID=null)
	{
		parent::DBObject("FUS_REGIONAL_MANAGER", array("FRM_ID"));

		if (null != $FRM_ID)
		{
			$this->FCIM_ID = $FRM_ID;
			$result = $this->Load($this->FCIM_ID);
		}

		return $result;
	}

	function Load($FRM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FRM_ID)))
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
		//		$this->FCIM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIM_ID);

		return $result;
	}


	function Delete($FRM_ID=null)
	{
		if (null != $FRM_ID)
		{
			$result = $this->DeleteByPK(array($FRM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FRM_ID",
								 "FRM_REGN_MANAGER_NAME",
								 "FRM_REGION_CODE",
								 "FRM_REGION_NAME",	
								 "FRM_RM_TYPE",						 
								 "FRM_STATUS");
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
	function LoadByUsr()
	{
		$query = "SELECT FUA_USERID, FUA_LOGINNAME FROM FUS_USER_APPMASTER WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' AND  FUA_LOGINNAME not in(select frem_eng_name as user_name from FUS_REGIONAL_ENG_MAP where frem_status ='Y' union select FRM_REGN_MANAGER_NAME as user_name from FUS_REGIONAL_MANAGER where FRM_STATUS='Y')  ORDER BY FUA_LOGINNAME";

		
		//$query = "SELECT distinct FUA_LOGINNAME FROM FUS_USER_APPMASTER A, FUS_REGIONAL_MANAGER B  WHERE  FUA_STATUS= 'Y'  AND  A.FUA_LOGINNAME  != B.frem_eng_name AND B.frem_status ='Y'  ORDER BY FUA_LOGINNAME";
		//select FRM_REGN_MANAGER_NAME as user_name from FUS_REGIONAL_MANAGER where FRM_STATUS='Y'
		
		return DB::ExecuteQuery($query);
	}
	function LoadRmDetails()
	{
		$query = "SELECT FRM_ID, FUA_LOGINNAME, FRM_REGION_CODE,FRM_REGION_NAME, FRM_RM_TYPE FROM FUS_REGIONAL_MANAGER, FUS_USER_APPMASTER  WHERE FUA_USERID=FRM_REGN_MANAGER_NAME AND FRM_STATUS='Y' ORDER BY FUA_LOGINNAME";		
		return DB::ExecuteQuery($query);
	}
}
?>