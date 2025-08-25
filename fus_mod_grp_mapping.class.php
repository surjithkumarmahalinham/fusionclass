<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_GRP_MOD_USERMAPPING CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MOD_GRP_MAPPING extends DBObject
{

	var $FMGM_ID;
	var $FMGM_MOD_ID;		
	var $FMGM_GRP_ID;
	var $FMGM_CREATED_BY;
	var $FMGM_CREATED_ON;
	var $FMGM_MODIFIED_BY;
	var $FMGM_MODIFIED_ON;
	var $FMGM_STATUS;
	var $FUA_ID;
	var $FUM_UTID;


	function FUS_MOD_GRP_MAPPING($FMGM_ID=null)
	{
		parent::DBObject("FUS_MOD_GRP_MAPPING", array("FMGM_ID"));

		if (null != $FMGM_ID)
		{
			$this->FMGM_ID = $FMGM_ID;
			$result = $this->Load($this->FMGM_ID);
		}

		return $result;
	}

	function Load($FMGM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMGM_ID)))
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
		//		$this->FMGM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMGM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMGM_ID);

		return $result;
	}


	function Delete($FMGM_ID=null)
	{
		if (null != $FMGM_ID)
		{
			$result = $this->DeleteByPK(array($FMGM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FMGM_ID",
			"FMGM_MOD_ID",
			"FMGM_GRP_ID",
			"FMGM_CREATED_BY",
			"FMGM_CREATED_ON",
			"FMGM_MODIFIED_BY",
			"FMGM_MODIFIED_ON",
			"FMGM_STATUS",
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
	
	
	function LoadByMap($modID, $grpID)
	{

		$query = "SELECT FMGM_MOD_ID, FMGM_GRP_ID FROM FUS_MOD_GRP_MAPPING WHERE FMGM_STATUS='Y' AND FMGM_MOD_ID='".$modID."' AND FMGM_GRP_ID='".$grpID."'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMapID($modID, $grpID, $mapID)
	{

		$query = "SELECT FMGM_MOD_ID, FMGM_GRP_ID FROM FUS_MOD_GRP_MAPPING WHERE FMGM_STATUS='Y' AND  FMGM_MOD_ID='".$modID."' AND FMGM_GRP_ID='".$grpID."' AND FMGM_ID !='".$mapID."'";
		
		return DB::ExecuteQuery($query);

	}
	
	
}
?>