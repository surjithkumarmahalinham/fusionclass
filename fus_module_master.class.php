<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_MODULE_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MODULE_MASTER extends DBObject
{

	var $FMM_MID;
	var $FMM_MNAME;
	var $FMM_LABEL;
	var $FMM_MSTATUS;
	var $FMM_MCREATED_BY;
	var $FMM_MCREATED_ON;
	var $FMM_MMODIFIED_BY;
	var $FMM_MMODIFIED_ON;

	function __construct($FDM_DID = null)
    {
        // Call parent constructor, not a method
        parent::__construct("FUS_MODULE_MASTER", array("FMM_MID"));
		$result = null;
        if ($FMM_MID !== null) {
            $this->FMM_MID = $FMM_MID;
            $this->Load($this->FMM_MID);
        }
    }

	function FUS_MODULE_MASTER($FMM_MID=null)
	{
		parent::DBObject("FUS_MODULE_MASTER", array("FMM_MID"));
		$result = null;
		if (null != $FMM_MID)
		{
			$this->FMM_MID = $FMM_MID;
			$result = $this->Load($this->FMM_MID);
		}

		return $result;
	}

	function Load($FMM_MID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMM_MID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}
	function LoadByModuleId($ModId= null)
	{
		if (null == $ModId) return false;

		$GId = array();

		for($i=0;$i<count($ModId);$i++){

			$MId[] = $ModId[$i]['FGMU_MODULE_ID'];

		}
		$query = "select FMM_MID,FMM_MNAME,FMM_LABEL from ".$this->tableName." where ";
		$query .= " FMM_MID IN(".implode(",",$MId).") AND FMM_MSTATUS ='Y'";

		return DB::ExecuteQuery($query);
	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FMM_MID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMM_MID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMM_MID);

		return $result;
	}


	function Delete($FMM_MID=null)
	{
		if (null != $FMM_MID)
		{
			$result = $this->DeleteByPK(array($FMM_MID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FMM_MID",
			"FMM_MNAME",
			"FMM_LABEL",
			"FMM_MSTATUS",
			"FMM_MCREATED_BY",
			"FMM_MCREATED_ON",
			"FMM_MMODIFIED_BY",
			"FMM_MMODIFIED_ON");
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
	function LoadByModName($modName= null)
	{
		
		if (null == $modName) return false;

		$query = "SELECT FMM_MNAME,FMM_LABEL FROM FUS_MODULE_MASTER WHERE FMM_MNAME='".$modName."' AND FMM_MSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByModNameID($modName= null, $modID= null)
	{
		
		if (null == $modName) return false;

		$query = "SELECT FMM_MNAME,FMM_LABEL FROM FUS_MODULE_MASTER WHERE FMM_MNAME='".$modName."' AND FMM_MID !='".$modID."'  AND FMM_MSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
}
?>