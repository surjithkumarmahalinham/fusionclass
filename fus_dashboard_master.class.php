<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_DASHBOARD_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DASHBOARD_MASTER extends DBObject
{
	
	 
	var $FDM_DID;
	var $FDM_QUERY_TYPE;
	var $FDM_MUL_JOIN;
	var $FDM_MODULE_ID;
	var $FDM_GROUP_ID;
	var $FDM_DESC;
	var $FDM_TABNAME;
	var $FDM_CONDITION;
	var $FDM_LINKPAGE;
	var $FDM_CREATED_BY;
	var $FDM_CREATED_ON;
	var $FDM_MODIFIED_BY;
	var $FDM_MODIFIED_ON;
	var $FDM_STATUS;
 


	function __construct($FDM_DID = null)
    {
        // Call parent constructor, not a method
        parent::__construct("FUS_DASHBOARD_MASTER", array("FDM_DID"));

        if ($FDM_DID !== null) {
            $this->FDM_DID = $FDM_DID;
            $this->Load($this->FDM_DID);
        }
    }
	
	function FUS_DASHBOARD_MASTER($FDM_DID=null)
	{
		parent::DBObject("FUS_DASHBOARD_MASTER", array("FDM_DID"));

		if (null != $FDM_DID)
		{
			$this->FDM_DID = $FDM_DID;
			$result = $this->Load($this->FDM_DID);
		}

		return $result;
	}

	function Load($FDM_DID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FDM_DID)))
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
		//		$this->FDM_DID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FDM_DID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FDM_DID);

		return $result;
	}


	function Delete($FDM_DID=null)
	{
		if (null != $FDM_DID)
		{
			$result = $this->DeleteByPK(array($FDM_DID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FDM_DID",
										"FDM_QUERY_TYPE",
										"FDM_MUL_JOIN",
										"FDM_MODULE_ID",
										"FDM_GROUP_ID",
										"FDM_DESC",
										"FDM_TABNAME",
										"FDM_CONDITION",
										"FDM_LINKPAGE",
										"FDM_CREATED_BY",
										"FDM_CREATED_ON",
										"FDM_MODIFIED_BY",
										"FDM_MODIFIED_ON",
										"FDM_STATUS"
										);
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
	
	function LoadByDash($desc,$modID,$grpID)
	{
		
		$query = "SELECT FDM_DESC FROM FUS_DASHBOARD_MASTER WHERE FDM_DESC='".$desc."' AND FDM_MODULE_ID='".$modID."' AND FDM_GROUP_ID='".$grpID."' AND FDM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByDashID($desc,$dID,$modID,$grpID)
	{
		
		$query = "SELECT FDM_DESC FROM FUS_DASHBOARD_MASTER WHERE FDM_DESC='".$desc."' AND FDM_MODULE_ID='".$modID."' AND FDM_GROUP_ID='".$grpID."' AND FDM_DID !='".$dID."' AND FDM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByDMGmap($dashDesc)
	{
		if($dashDesc !='')
		{
			$query = "SELECT a.FDM_DID, b.FMM_MNAME, c.FGM_GNAME, a.FDM_DESC, a.FDM_TABNAME, a.FDM_CONDITION, a.FDM_LINKPAGE FROM FUS_DASHBOARD_MASTER a, FUS_MODULE_MASTER b, FUS_GROUP_MASTER c WHERE a.FDM_MODULE_ID=b.FMM_MID AND a.FDM_GROUP_ID=c.FGM_GID AND a.FDM_STATUS='Y' AND b.FMM_MSTATUS='Y' AND c.FGM_GSTATUS='Y' AND UPPER(a.FDM_DESC) LIKE '".strtoupper($dashDesc)."%' ORDER BY FMM_MNAME";
		}
		else  
		{
			$query = "SELECT a.FDM_DID, b.FMM_MNAME, c.FGM_GNAME, a.FDM_DESC, a.FDM_TABNAME, a.FDM_CONDITION, a.FDM_LINKPAGE FROM FUS_DASHBOARD_MASTER a, FUS_MODULE_MASTER b, FUS_GROUP_MASTER c WHERE a.FDM_MODULE_ID=b.FMM_MID AND a.FDM_GROUP_ID=c.FGM_GID AND a.FDM_STATUS='Y' AND b.FMM_MSTATUS='Y' AND c.FGM_GSTATUS='Y' ORDER BY FMM_MNAME";
		}
		
		return DB::ExecuteQuery($query);

	}

	function LoadByTable()
	{
		
		$query = "SELECT table_name FROM TABS WHERE table_name LIKE 'FUS_%' ORDER BY table_name";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByMapGrp($mid)
	{
		
		$query = "SELECT distinct b.FGM_GID, b.FGM_GNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b WHERE a.FGMU_GROUP_ID=b.FGM_GID AND a.FGMU_MODULE_ID='".$mid."' AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	
	function getModId($mid)
	{
		
		$query = "select FMM_MID,FMM_MNAME from FUS_MODULE_MASTER  where FMM_MNAME ='".$mid."' AND FMM_MSTATUS = 'Y'";
		
		return DB::ExecuteQuery($query);

	}
	function GetGrpID($grpName,$modName=null)
	{
		if($modName!=null){				
			$query = "select * from FUS_GROUP_MASTER where FGM_GNAME='".$grpName."' and FMM_MID='".$modName."' and FGM_GSTATUS='Y'";
		}else{
			$query = "select * from FUS_GROUP_MASTER where FGM_GNAME='".$grpName."' and FGM_GSTATUS='Y'";
		}
			
		return DB::ExecuteQuery($query);

	}

	
}
?>