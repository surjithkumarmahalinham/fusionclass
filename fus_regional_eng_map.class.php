<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : Thursday, January 21 2010
# DESCRIPTION  : FUS_REGIONAL_ENG_MAP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_REGIONAL_ENG_MAP extends DBObject
{
	var $FREM_ID;
	var $FREM_ENG_NAME;
	var $FREM_MANAGER_NAME;
	var $FREM_STATUS;


	function FUS_REGIONAL_ENG_MAP($FREM_ID=null)
	{
		parent::DBObject("FUS_REGIONAL_ENG_MAP", array("FCIM_ID"));

		if (null != $FREM_ID)
		{
			$this->FCIM_ID = $FREM_ID;
			$result = $this->Load($this->FCIM_ID);
		}

		return $result;
	}

	function Load($FREM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FREM_ID)))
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


	function Delete($FREM_ID=null)
	{
		if (null != $FREM_ID)
		{
			$result = $this->DeleteByPK(array($FREM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FREM_ID",
								 "FREM_ENG_NAME",
								 "FREM_MANAGER_NAME",
								 "FREM_STATUS");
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

		/*$query = "SELECT FUA_USERID, FUA_LOGINNAME FROM FUS_USER_APPMASTER WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' AND  FUA_USERID not in(select frem_eng_name as user_name from FUS_REGIONAL_ENG_MAP where frem_status ='Y' union select FRM_REGN_MANAGER_NAME as user_name from FUS_REGIONAL_MANAGER where FRM_STATUS='Y') ORDER BY FUA_LOGINNAME";*/


		$query = "SELECT FUA_USERID, FUA_LOGINNAME FROM FUS_USER_APPMASTER WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' ORDER BY FUA_LOGINNAME";

		//$query = "SELECT distinct FUA_LOGINNAME FROM FUS_USER_APPMASTER A, FUS_REGIONAL_ENG_MAP B  WHERE  FUA_STATUS= 'Y'  AND  A.FUA_LOGINNAME  != B.frem_eng_name AND B.frem_status ='Y'  ORDER BY FUA_LOGINNAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByRegnHead()
	{
		//$query = "select distinct(FREM_MANAGER_NAME) as FREM_MANAGER_NAME from FUS_REGIONAL_ENG_MAP where FREM_STATUS='Y'";
		$query = "SELECT DISTINCT FUA_USERID, FUA_LOGINNAME FROM FUS_REGIONAL_MANAGER, FUS_USER_APPMASTER  WHERE FUA_USERID=FRM_REGN_MANAGER_NAME AND FRM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);
	}
	
	function LoadByEngineer()
	{
		$query = "select FREM_ENG_NAME from FUS_REGIONAL_ENG_MAP where FREM_STATUS='Y'";
		return DB::ExecuteQuery($query);
	}

	//Added by vetrithilagam - Starts Here
	function LoadByMgrMap($mgrID, $engID)
	{
		$query = "SELECT FREM_ENG_NAME FROM FUS_REGIONAL_ENG_MAP where FREM_ENG_NAME='".$engID."' AND FREM_MANAGER_NAME='".$mgrID."' AND FREM_STATUS='Y'";
		return DB::ExecuteQuery($query);
	}
	function LoadByMgrID($frmID)
	{
		$query = "SELECT FRM_REGN_MANAGER_NAME FROM FUS_REGIONAL_MANAGER where FRM_ID='".$frmID."'";
		return DB::ExecuteQuery($query);
	}

	function DelMgrMap($mgrID)
	{
		$query = "DELETE FROM FUS_REGIONAL_ENG_MAP WHERE FREM_MANAGER_NAME='".$mgrID."'";
		return DB::ExecuteQuery($query);
	}
	function LoadByCCSRM()
	{
		
		$query = "select FUA_USERID, FUA_LOGINNAME FROM FUS_REGIONAL_MANAGER, FUS_USER_APPMASTER  WHERE FUA_USERID=FRM_REGN_MANAGER_NAME AND FRM_STATUS='Y' AND FRM_RM_TYPE='CCS'";
		
		return DB::ExecuteQuery($query);
	}
	//Added by vetrithilagam - Ends Here

	function LoadByEnggRegnHead($frem_manager_name= null)
	{
		if (null == $frem_manager_name) return false;
		$query = "select FREM_ENG_NAME, FUA_LOGINNAME from FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER where FUA_USERID=FREM_ENG_NAME AND FREM_MANAGER_NAME='".$frem_manager_name."' and FREM_STATUS='Y'";
		return DB::ExecuteQuery($query);
	}
	function DelByRegnHead($frem_manager_name= null)
	{
		if (null == $frem_manager_name) return false;
		//$query = "delete from FUS_REGIONAL_ENG_MAP where FREM_MANAGER_NAME='".$frem_manager_name."'";
		$query = "update FUS_REGIONAL_ENG_MAP set FREM_STATUS='N' where FREM_MANAGER_NAME='".$frem_manager_name."'"; 
		return DB::ExecuteQuery($query);
	}
	function DelByEngg($frem_eng_name= null)
	{
		if (null == $frem_eng_name) return false;
		//$query = "delete from FUS_REGIONAL_ENG_MAP where FREM_MANAGER_NAME='".$frem_manager_name."'";
		$query = "update FUS_REGIONAL_ENG_MAP set FREM_STATUS='N' where FREM_ENG_NAME='".$frem_eng_name."'";		
		return DB::ExecuteQuery($query);
	}
}
?>