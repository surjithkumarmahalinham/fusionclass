<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_GRP_MOD_USERMAPPING CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_USR_CITY_MAPPING extends DBObject
{

	var $FUCM_ID;
	var $FUCM_USER_ID;
	var $FUCM_CITY_CODE;
	var $FUCM_CREATED_BY;
	var $FUCM_CREATED_ON;
	var $FUCM_MODIFIED_BY;
	var $FUCM_MODIFIED_ON;
	var $FUCM_STATUS;
	var $FUA_ID;
	var $FUM_UTID;


	function FUS_USR_CITY_MAPPING($FUCM_ID=null)
	{
		parent::DBObject("FUS_USR_CITY_MAPPING", array("FUCM_ID"));

		if (null != $FUCM_ID)
		{
			$this->FUCM_ID = $FUCM_ID;
			$result = $this->Load($this->FUCM_ID);
		}

		return $result;
	}

	function Load($FUCM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUCM_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function LoadByUserId($UserId= null)
	{

		if (null == $UserId) return false;

		$query = "select FGMU_GROUP_ID,FGMU_MODULE_ID from ".$this->tableName." where ";

		$query .= " FGMU_USER_ID =".$UserId;

		return   DB::ExecuteQuery($query);
		 
	 

	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FUCM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FUCM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FUCM_ID);

		return $result;
	}


	function Delete($FUCM_ID=null)
	{
		if (null != $FUCM_ID)
		{
			$result = $this->DeleteByPK(array($FUCM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FUCM_ID",
			"FUCM_USER_ID",
			"FUCM_CITY_CODE",
			"FUCM_CREATED_BY",
			"FUCM_CREATED_ON",
			"FUCM_MODIFIED_BY",
			"FUCM_MODIFIED_ON",
			"FUCM_STATUS",
			"FUA_ID",
			"FUM_UTID");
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
	
	
	function LoadByMap($usrID, $cityCode)
	{

		$query = "SELECT FUCM_USER_ID, FUCM_CITY_CODE FROM FUS_USR_CITY_MAPPING WHERE FUCM_STATUS='Y' AND FUCM_USER_ID='".$usrID."' AND FUCM_CITY_CODE='".$cityCode."'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMapID($usrID, $cityCode, $mapID)
	{

		$query = "SELECT FUCM_USER_ID, FUCM_CITY_CODE FROM FUS_USR_CITY_MAPPING WHERE FUCM_STATUS='Y' AND  FUCM_USER_ID='".$usrID."' AND FUCM_CITY_CODE='".$cityCode."' AND FUCM_ID !='".$mapID."'";
		
		return DB::ExecuteQuery($query);

	}
	
	
}
?>