<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE	       : 9/8/2009
# DESCRIPTION  : FUS_CCS_GRPUSR_MAP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CCS_GRPUSR_MAP extends DBObject
{
	var $FCGM_ID;
	var $FCGM_RM_ID;
	var $FCGM_GRP_ID;
	var $FCGM_EMAIL_ID;
	var $FCGM_CREATED_BY;
	var $FCGM_CREATED_ON;
	var $FCGM_MODIFIED_BY;
	var $FCGM_MODIFIED_ON;
	var $FCGM_STATUS;
	

	function FUS_CCS_GRPUSR_MAP($FCGM_ID=null)
	{
		parent::DBObject("FUS_CCS_GRPUSR_MAP", array("FCGM_ID"));
		$result = null;
		if (null != $FCGM_ID)
		{
			$this->FCGM_ID = $FCGM_ID;
			$result = $this->Load($this->FCGM_ID);
		}

		return $result;
	}

	function Load($FCGM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCGM_ID)))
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
		//		$this->FCGM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCGM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCGM_ID);

		return $result;
	}


	function Delete($FCGM_ID=null)
	{
		if (null != $FCGM_ID)
		{
			$result = $this->DeleteByPK(array($FCGM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCGM_ID",
			"FCGM_RM_ID",
			"FCGM_GRP_ID",
			"FCGM_EMAIL_ID",
			"FCGM_CREATED_BY",
			"FCGM_CREATED_ON",
			"FCGM_MODIFIED_BY", 
			"FCGM_MODIFIED_ON",
			"FCGM_STATUS");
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
	
	function DelMapList($GrpID, $rmID)
	{
				
		$query = "DELETE FROM FUS_CCS_GRPUSR_MAP WHERE FCGM_GRP_ID='".$GrpID."' AND FCGM_RM_ID='".$rmID."'"; 

		return DB::ExecuteQuery($query);

	}
	
	function LoadByMap($grpID, $usrID)
	{

		$query = "SELECT FCGM_GRP_ID, FCGM_EMAIL_ID FROM FUS_CCS_GRPUSR_MAP WHERE FCGM_GRP_ID='".$grpID."' AND FCGM_EMAIL_ID='".$usrID."' AND FCGM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadBySelModUsr($rmID,$GrpID)
	{
				
		$query = "SELECT FCGM_EMAIL_ID, FUA_EMAIL FROM FUS_CCS_GRPUSR_MAP, FUS_USER_APPMASTER  WHERE FCGM_EMAIL_ID=FUA_USERID AND FCGM_STATUS='Y' AND FCGM_RM_ID='".$rmID."' AND FCGM_GRP_ID='".$GrpID."'"; 

		return DB::ExecuteQuery($query);

	}

	function LoadByUsr()
	{

		$query = "SELECT FUA_USERID, FUA_EMAIL FROM FUS_USER_APPMASTER  WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' ORDER BY FUA_EMAIL";
		
		return DB::ExecuteQuery($query);

	}
}
?>