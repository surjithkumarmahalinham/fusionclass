<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE		   : 21/10/2009
# DESCRIPTION  : FUS_FEA_GRPUSR_MAP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FEA_GRPUSR_MAP extends DBObject
{
	var $FFGM_ID;
	var $FFGM_GRP_ID;
	var $FFGM_EMAIL_ID;
	var $FFGM_CREATED_BY;
	var $FFGM_CREATED_ON;
	var $FFGM_MODIFIED_BY;
	var $FFGM_MODIFIED_ON;
	var $FFGM_STATUS;
	

	function FUS_FEA_GRPUSR_MAP($FFGM_ID=null)
	{
		parent::DBObject("FUS_FEA_GRPUSR_MAP", array("FFGM_ID"));
		$result = null;
		if (null != $FFGM_ID)
		{
			$this->FFGM_ID = $FFGM_ID;
			$result = $this->Load($this->FFGM_ID);
		}

		return $result;
	}

	function Load($FFGM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFGM_ID)))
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

		$query = "SELECT (SELECT FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GID = FGMU_GROUP_ID ) AS FGM_GNAME,(SELECT FGM_LABEL FROM FUS_GROUP_MASTER WHERE FGM_GID = FGMU_GROUP_ID) AS FGM_LABEL,FGMU_GROUP_ID,(SELECT FMM_MNAME FROM FUS_MODULE_MASTER WHERE FMM_MID = FGMU_MODULE_ID) AS FMM_MNAME ,FGMU_MODULE_ID FROM ".$this->tableName." WHERE ";
//		$query = "SELECT FGMU_GROUP_ID,FGMU_MODULE_ID FROM ".$this->tableName." WHERE ";

		$query .= " FGMU_USER_ID ='".$UserId."' AND FGMU_STATUS='Y'";

		return   DB::ExecuteQuery($query);
		 
	 

	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FFGM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FFGM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFGM_ID);

		return $result;
	}


	function Delete($FFGM_ID=null)
	{
		if (null != $FFGM_ID)
		{
			$result = $this->DeleteByPK(array($FFGM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FFGM_ID",
			"FFGM_GRP_ID",
			"FFGM_EMAIL_ID",
			"FFGM_CREATED_BY",
			"FFGM_CREATED_ON",
			"FFGM_MODIFIED_BY",
			"FFGM_MODIFIED_ON",
			"FFGM_STATUS");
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

	function LoadByFeaGrp()
	{

		$query = "SELECT FFGM_GID, FFGM_GNAME FROM FUS_FEA_GRP_MAS WHERE FFGM_GSTATUS='Y' ORDER BY FFGM_GNAME";
		
		return DB::ExecuteQuery($query);

	}
	
	function LoadByUsr()
	{

		$query = "SELECT FUA_USERID, FUA_EMAIL FROM FUS_USER_APPMASTER  WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' ORDER BY FUA_EMAIL";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMap($grpID, $usrID)
	{

		$query = "SELECT FFGM_GRP_ID, FFGM_EMAIL_ID FROM FUS_FEA_GRPUSR_MAP WHERE FFGM_GRP_ID='".$grpID."' AND FFGM_EMAIL_ID='".$usrID."' AND FFGM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMapID($grpID, $usrID, $mapID)
	{

		$query = "SELECT FFGM_GRP_ID, FFGM_EMAIL_ID FROM FUS_FEA_GRPUSR_MAP WHERE FFGM_GRP_ID='".$grpID."' AND FFGM_EMAIL_ID='".$usrID."' AND FFGM_STATUS='Y' AND FFGM_ID !='".$mapID."'"; 
		
		return DB::ExecuteQuery($query);

	}
	function LoadByFeaGrpUser($grpName,$usrName)
{
   
    $safeGroupName = addslashes($grpName);
    $safeusrName = addslashes($usrName); 

    $query = "SELECT b.FFGM_ID, a.FFGM_GNAME, b.FFGM_EMAIL_ID, c.FUA_EMAIL 
              FROM FUS_FEA_GRP_MAS a, FUS_FEA_GRPUSR_MAP b, FUS_USER_APPMASTER c 
              WHERE a.FFGM_GID = b.FFGM_GRP_ID 
                AND b.FFGM_EMAIL_ID = c.FUA_USERID 
                AND a.FFGM_GSTATUS = 'Y' 
                AND b.FFGM_STATUS = 'Y'";

    if (!empty($safeGroupName)) {
        $query .= " AND UPPER(a.FFGM_GNAME) LIKE '".strtoupper($safeGroupName)."%'";
    }

    if (!empty($safeusrName)) {
        $query .= " AND UPPER(c.FUA_EMAIL ) LIKE '".strtoupper($safeusrName)."%'";
    }

    $query .= " ORDER BY a.FFGM_GNAME";
   
    try {
        $result = DB::ExecuteQuery($query);
        return $result;
        
    } catch (Exception $e) {
        
        error_log('Error executing query: ' . $e->getMessage());
        return false; 
    }
}   

	function LoadBySelModUsr($mapGrpID)
	{
				
		$query = "SELECT FFGM_EMAIL_ID, FUA_EMAIL FROM FUS_FEA_GRPUSR_MAP, FUS_USER_APPMASTER  WHERE FFGM_EMAIL_ID=FUA_USERID AND FFGM_STATUS='Y' AND FFGM_GRP_ID='".$mapGrpID."'"; 

		return DB::ExecuteQuery($query);

	}
	function DelMapList($GrpID)
	{
				
		$query = "DELETE FROM FUS_FEA_GRPUSR_MAP WHERE FFGM_GRP_ID='".$GrpID."'"; 

		return DB::ExecuteQuery($query);

	}
	function LoadByCCSGrp()
	{

		$query = "SELECT FCGM_GID, FCGM_GNAME FROM FUS_CCS_GRP_MAS WHERE FCGM_GSTATUS='Y' ORDER BY FCGM_GNAME";
		
		return DB::ExecuteQuery($query);

	}
}
?>