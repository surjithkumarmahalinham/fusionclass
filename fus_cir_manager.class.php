<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE		   : 8TH FEB 2013
# DESCRIPTION  : FUS_CIR_MANAGER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CIR_MANAGER extends DBObject
{

	var $FCM_ID;
	var $FCM_CIRCLE_MANAGER_ID;
	var $FCM_CIRCLE_ID;
	var $FCM_STATUS;	
	var $FCM_CREATED_BY;
	var $FCM_MODIFIED_BY;
	var $FCM_CREATED_ON;
	var $FCM_MODIFIED_ON;
	var $FCM_ZONAL_MANAGER_NAME;

	function FUS_CIR_MANAGER($FCM_ID=null)
	{
		parent::DBObject("FUS_CIR_MANAGER", array("FCM_ID"));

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
		
		return $this->deleteRow($this->tableName, "FCM_CIRCLE_MANAGER_ID = '".$circleManagerID."'");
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
	
	function loadCirManagerDetails($circleManagerName) {
		$circleList = '';
		$query  	= "SELECT FCM.FCM_CIRCLE_MANAGER_ID AS CIR_MANAGER_ID, FUSER.FUA_LOGINNAME AS CIR_MANAGER_NAME, FCIR.FCIM_CIRCLE AS CIRCLE FROM FUS_CIR_MANAGER FCM JOIN FUS_USER_APPMASTER FUSER ON FUSER.FUA_USERID = FCM.FCM_CIRCLE_MANAGER_ID JOIN FUS_CIRCLE_MASTER FCIR ON FCIR.FCIM_ID = FCM.FCM_CIRCLE_ID WHERE FUSER.FUA_LOGINNAME = '".$circleManagerName."'";
		$resArr 	= DB::ExecuteQuery($query);
		
		foreach($resArr as $val) {
			$circleList .= $val['CIRCLE'].',';
		}
		return rtrim($circleList,',');
	}
	
	function loadCirManagerEnggDetails($circleManagerName) {
	
		$query = "SELECT FCEM.FCEM_ID, MANAGERDET.FUA_USERID AS CIR_MANAGER_USERID, MANAGERDET.FUA_LOGINNAME  AS CIRCLE_MANAGER ,ENGGDET.FUA_USERID AS CIR_ENGG_USERID, ENGGDET.FUA_LOGINNAME AS CIRCLE_ENGG FROM FUS_CIR_ENG_MAP FCEM INNER JOIN FUS_USER_APPMASTER MANAGERDET ON ( FCEM.FCEM_MANAGER_ID = MANAGERDET.FUA_USERID ) LEFT JOIN FUS_USER_APPMASTER ENGGDET ON ( FCEM.FCEM_ENG_ID = ENGGDET.FUA_USERID ) WHERE MANAGERDET.FUA_LOGINNAME = '".$circleManagerName."'";
		return DB::ExecuteQuery($query);
		foreach($resArr as $val) {
			$circleList .= $val['CIRCLE'].',';
		}
		return rtrim($circleList,',');
	}
	
	function loadCircleManagerByUserId($cirManagerId) {
	
		$query = "SELECT FCM.FCM_ID AS FCM_ID, FCM.FCM_CIRCLE_MANAGER_ID AS CIR_MAN_ID, FCM.FCM_CIRCLE_ID AS CIR_ID, FCIR.FCIM_CIRCLE AS CIRCLE_NAME,  FCM.FCM_ZONAL_MANAGER_NAME AS ZONAL_NAME FROM FUS_CIR_MANAGER FCM JOIN FUS_CIRCLE_MASTER FCIR ON FCIR.FCIM_ID = FCM.FCM_CIRCLE_ID WHERE FCM.FCM_STATUS = 'Y' AND FCM.FCM_CIRCLE_MANAGER_ID = '".$cirManagerId."'";
		return DB::ExecuteQuery($query);
	}
	
	function loadCircleManager () {
	
		$query = "SELECT DISTINCT(FUA.FUA_USERID) AS FUA_USERID, FUA.FUA_LOGINNAME AS FUA_LOGINNAME, FCM.FCM_ZONAL_MANAGER_NAME AS ZONAL_MANAGER_NAME FROM FUS_USER_APPMASTER FUA JOIN FUS_CIR_MANAGER FCM ON FCM.FCM_CIRCLE_MANAGER_ID = FUA.FUA_USERID AND FCM.FCM_STATUS = 'Y' WHERE FUA.FUA_STATUS = 'Y' ORDER BY FUA.FUA_LOGINNAME";
		return DB::ExecuteQuery($query);
	}
	
	function loadUserMasters () {
	
		$query = "SELECT FUA.FUA_USERID AS FUA_USERID, FUA.FUA_LOGINNAME AS FUA_LOGINNAME FROM FUS_USER_APPMASTER FUA WHERE FUA.FUA_STATUS = 'Y' ORDER BY FUA.FUA_LOGINNAME";
		return DB::ExecuteQuery($query);
	}
	
	function updateUserMasters ($tableName, $valuesArray, $whereCondition) {
	
		$query = "update ".$tableName." set";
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
	
	function loadCircleMasters () {
		
		$query = "SELECT FCM.FCIM_ID AS CIR_ID, FCM.FCIM_CIRCLE AS CIR_NAME FROM FUS_CIRCLE_MASTER FCM WHERE FCM.FCIM_STATUS = 'Y' ORDER BY FCM.FCIM_CIRCLE";
		return DB::ExecuteQuery($query);
	}
	
	function loadCircleListUserMaster() {
	
		$query = "SELECT FCM.FCM_ID AS CIR_MAP_ID, FCM.FCM_CIRCLE_MANAGER_ID AS CIR_MANAGER_ID, FUA.FUA_LOGINNAME AS CIRCLE_MANAGER_NAME, FCIR.FCIM_CIRCLE AS CIRCLE_NAME FROM FUS_CIR_MANAGER FCM JOIN FUS_USER_APPMASTER FUA ON FUA.FUA_USERID = FCM.FCM_CIRCLE_MANAGER_ID JOIN FUS_CIRCLE_MASTER FCIR ON FCIR.FCIM_ID = FCM.FCM_CIRCLE_ID WHERE FCM.FCM_STATUS = 'Y' ORDER BY FUA.FUA_LOGINNAME";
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
										"FCM_ID",
										"FCM_CIRCLE_MANAGER_ID",
										"FCM_CIRCLE_ID",
										"FCM_STATUS",
										"FCM_CREATED_BY",
										"FCM_MODIFIED_BY",
										"FCM_CREATED_ON",
										"FCM_MODIFIED_ON",
										"FCM_ZONAL_MANAGER_NAME"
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