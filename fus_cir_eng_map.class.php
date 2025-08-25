<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE		   : 9TH FEB 2013
# DESCRIPTION  : FUS_CIR_ENG_MAP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CIR_ENG_MAP extends DBObject
{
	var $FCEM_ID;
	var $FCEM_MANAGER_ID;
	var $FCEM_ENG_ID;
	var $FCEM_STATUS;
	var $FCEM_CREATED_BY;
	var $FCEM_MODIFIED_BY;
	var $FCEM_CREATED_ON;
	var $FCEM_MODIFIED_ON;

	function FUS_CIR_ENG_MAP($FCM_ID=null)
	{
		parent::DBObject("FUS_CIR_ENG_MAP", array("FCM_ID"));

		if (null != $FCM_ID)
		{
			$this->FCM_ID = $FCM_ID;
			$result = $this->Load($this->FCM_ID);
		}

		return $result;
	}

	function Load($FCM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCM_ID)))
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
		//		$this->FCM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCM_ID);

		return $result;
	}


	function Delete($FCM_ID=null)
	{
		if (null != $FCM_ID)
		{
			$result = $this->DeleteByPK(array($FCM_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}
	
	function DeleteByCircleManagerId($circleManagerID) {
		
		return $this->deleteRow($this->tableName, "FCEM_MANAGER_ID = '".$circleManagerID."'");
	}
	
	function updateByCircleManagerID($valuesArray=null, $whereCondition = '')
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
		$query = "update ".$this->tableName." set";
		$idx=0;
		foreach($valuesArray as $key=>$value)
		{
			$query .= ($idx++ > 0 ? "," : "")." ".$key."='".DB::EscapeString($value)."'";
		}
		$query .= " where ".$whereCondition;		
		
		$result = DB::ExecuteNonQuery($query);

		if (!$result) return false;

		return true;
	}
	
	function loadCircleManagerByUserId($cirManagerId) {
	
		$query = "SELECT FCEM.FCEM_ID AS FCEM_ID, FCEM.FCEM_MANAGER_ID AS CIR_MANANGER_ID, FCEM.FCEM_ENG_ID AS CIR_ENG_ID FROM FUS_CIR_ENG_MAP FCEM WHERE FCEM.FCEM_MANAGER_ID = '".$cirManagerId."'";
		return DB::ExecuteQuery($query);
	}
	
	function loadUserMasters () {
	
		$query = "SELECT FUA.FUA_USERID AS FUA_USERID, FUA.FUA_LOGINNAME AS FUA_LOGINNAME FROM FUS_USER_APPMASTER FUA WHERE FUA.FUA_STATUS = 'Y' ORDER BY FUA.FUA_LOGINNAME";
		return DB::ExecuteQuery($query);
	}
	
	function loadCircleMasters () {
		
		$query = "SELECT FCM.FCIM_ID AS CIR_ID, FCM.FCIM_CIRCLE AS CIR_NAME FROM FUS_CIRCLE_MASTER FCM WHERE FCM.FCIM_STATUS = 'Y' ORDER BY FCM.FCIM_CIRCLE";
		return DB::ExecuteQuery($query);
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
										"FCEM_ID",
										"FCEM_MANAGER_ID",
										"FCEM_ENG_ID",
										"FCEM_STATUS",
										"FCEM_CREATED_BY",
										"FCEM_MODIFIED_BY",
										"FCEM_CREATED_ON",
										"FCEM_MODIFIED_ON"
			);
			//$this->fieldsArray = array("FCM_ID","FBE_INV_NO");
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