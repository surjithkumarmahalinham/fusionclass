<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_FEA_GRP_MAS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FEA_GRP_MAS extends DBObject
{

	var $FFGM_GID;
	var $FFGM_GNAME;
	var $FFGM_GSTATUS;
	var $FFGM_GCREATED_BY;
	var $FFGM_GCREATED_ON;
	var $FFGM_GMODIFIED_BY;
	var $FFGM_GMODIFIED_ON;


	function FUS_FEA_GRP_MAS($FFGM_GID=null)
	{
		parent::DBObject("FUS_FEA_GRP_MAS", array("FFGM_GID"));
		$result = null;
		if (null != $FFGM_GID)
		{
			$this->FFGM_GID = $FFGM_GID;
			$result = $this->Load($this->FFGM_GID);
		}

		return $result;
	}

	function Load($FFGM_GID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFGM_GID)))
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
		$query = "select FFGM_GNAME from ".$this->tableName." where ";
		$query .= " FFGM_GID IN(".implode(",",$GId).") AND FFGM_GSTATUS ='Y'";

		return DB::ExecuteQuery($query);
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FFGM_GID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FFGM_GID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFGM_GID);

		return $result;
	}


	function Delete($FFGM_GID=null)
	{
		if (null != $FFGM_GID)
		{
			$result = $this->DeleteByPK(array($FFGM_GID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FFGM_GID",
			"FFGM_GNAME",
			"FFGM_GSTATUS",
			"FFGM_GCREATED_BY",
			"FFGM_GCREATED_ON",
			"FFGM_GMODIFIED_BY",
			"FFGM_GMODIFIED_ON");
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
	function LoadByGrpName($grpName= null)
	{
		
		if (null == $grpName) return false;

		$query = "SELECT FFGM_GNAME FROM FUS_FEA_GRP_MAS WHERE FFGM_GNAME='".$grpName."' AND FFGM_GSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByGrpNameID($grpName= null, $grpID= null)
	{
		
		if (null == $grpName) return false;

		$query = "SELECT FFGM_GNAME FROM FUS_FEA_GRP_MAS WHERE FFGM_GNAME='".$grpName."' AND FFGM_GID !='".$grpID."' AND FFGM_GSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
                 function GroupNameByGrpID($grpID= null) 
	{
		
		if (null == $grpID) return false;

		$query = "SELECT FFGM_GNAME FROM FUS_FEA_GRP_MAS WHERE FFGM_GID ='".$grpID."' AND FFGM_GSTATUS='Y'"; 
		
		return DB::ExecuteQuery($query);    

	} 
}
?>