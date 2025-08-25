<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_GROUP_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_GROUP_MASTER extends DBObject
{

	var $FGM_GID;
	var $FGM_GNAME;
	var $FGM_GSTATUS;
	var $FGM_LABEL;
	var $FGM_GCREATED_BY;
	var $FGM_GCREATED_ON;
	var $FGM_GMODIFIED_BY;
	var $FGM_GMODIFIED_ON;
	var $FMM_MID;


	function FUS_GROUP_MASTER($FGM_GID=null)
	{
		parent::DBObject("FUS_GROUP_MASTER", array("FGM_GID"));
		$result = null;
		if (null != $FGM_GID)
		{
			$this->FGM_GID = $FGM_GID;
			$result = $this->Load($this->FGM_GID);
		}

		return $result;
	}

	function Load($FGM_GID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FGM_GID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

	function LoadByGroupId($GroupId= null)
	{
		if (null == $GroupId) return false;
		
		$GId = array();
		
		for($i=0;$i<count($GroupId);$i++){
			
			$GId[] = $GroupId[$i]['FGMU_GROUP_ID'];
			
		}
		$query = "select FGM_GNAME,FGM_LABEL from ".$this->tableName." where ";
		$query .= " FGM_GID IN(".implode(",",$GId).") AND FGM_GSTATUS ='Y'";

		return DB::ExecuteQuery($query);
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FGM_GID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FGM_GID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FGM_GID);

		return $result;
	}


	function Delete($FGM_GID=null)
	{
		if (null != $FGM_GID)
		{
			$result = $this->DeleteByPK(array($FGM_GID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FGM_GID",
			"FGM_GNAME",
			"FGM_GSTATUS",
			"FGM_LABEL",
			"FGM_GCREATED_BY",
			"FGM_GCREATED_ON",
			"FGM_GMODIFIED_BY",
			"FGM_GMODIFIED_ON",
			"FMM_MID");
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
	function LoadByGroupName($grpName= null,$modID = null)
	{
		
		if (null == $grpName && null == $modID) return false;

		$query = "SELECT FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GNAME='".$grpName."' AND FMM_MID='".$modID."' AND FGM_GSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByGroupNameID($grpName= null, $grpID= null,$modID = null)
	{
		
		if (null == $grpName && $grpID == null && null == $modID) return false;

		$query = "SELECT FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GNAME='".$grpName."' AND FMM_MID='".$modID."' AND FGM_GID !='".$grpID."' AND FGM_GSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
}
?>