<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_GRP_MOD_USERMAPPING CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_GRP_MOD_USERMAPPING extends DBObject
{


	var $FGMU_ID;
	var $FGMU_GROUP_ID;
	var $FGMU_MODULE_ID;
	var $FGMU_USER_ID;
	var $FGMU_CREATED_BY;
	var $FGMU_CREATED_ON;
	var $FGMU_MODIFIED_BY;
	var $FGMU_MODIFIED_ON;
	var $FGMU_STATUS;
	var $FUA_ID;
	var $FUM_UTID;


	function FUS_GRP_MOD_USERMAPPING($FGMU_ID=null)
	{
		parent::DBObject("FUS_GRP_MOD_USERMAPPING", array("FGMU_ID"));
		$result = null;
		if (null != $FGMU_ID)
		{
			$this->FGMU_ID = $FGMU_ID;
			$result = $this->Load($this->FGMU_ID);
		}

		return $result;
	}

	function Load($FGMU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FGMU_ID)))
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

		//$query = "SELECT (SELECT FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GID = FGMU_GROUP_ID) AS FGM_GNAME,(SELECT FGM_LABEL FROM FUS_GROUP_MASTER WHERE FGM_GID = FGMU_GROUP_ID) AS FGM_LABEL,FGMU_GROUP_ID,(SELECT FMM_MNAME FROM FUS_MODULE_MASTER WHERE FMM_MID = FGMU_MODULE_ID) AS FMM_MNAME ,FGMU_MODULE_ID FROM ".$this->tableName." WHERE ";
//		$query = "SELECT FGMU_GROUP_ID,FGMU_MODULE_ID FROM ".$this->tableName." WHERE ";

		 /* $query = "SELECT DISTINCT FGM_GNAME,FGM_LABEL,FGMU_GROUP_ID,FMM_MNAME,FGMU_MODULE_ID FROM  FUS_GRP_MOD_USERMAPPING MAP ,FUS_MODULE_MASTER M,FUS_GROUP_MASTER G ";
		$query .= " WHERE MAP.FGMU_MODULE_ID = M.FMM_MID AND MAP.FGMU_GROUP_ID = G.FGM_GID AND ";
		$query .= " FGMU_USER_ID ='".$UserId."' AND FGMU_STATUS ='Y'";*/

$query = "SELECT * FROM ( SELECT DISTINCT FGM_GNAME,FGM_LABEL,FGMU_GROUP_ID,FMM_MNAME,FGMU_MODULE_ID 
		 FROM  FUS_GRP_MOD_USERMAPPING MAP ,FUS_MODULE_MASTER M,FUS_GROUP_MASTER G
		 WHERE MAP.FGMU_MODULE_ID = M.FMM_MID AND MAP.FGMU_GROUP_ID = G.FGM_GID AND
		 FGMU_USER_ID ='".$UserId."' AND FGMU_STATUS ='Y' 
		 UNION
		  SELECT DISTINCT FGM_GNAME,FGM_LABEL,FGMU_GROUP_ID,FMM_MNAME,FGMU_MODULE_ID 
		 FROM  FUS_GRP_MOD_USERMAPPING MAP ,FUS_MODULE_MASTER M,FUS_GROUP_MASTER G
		 WHERE MAP.FGMU_MODULE_ID = M.FMM_MID AND MAP.FGMU_GROUP_ID = G.FGM_GID 
		  AND FGMU_STATUS ='Y' AND MAP.FGMU_MODULE_ID in (16,27)) DUAL ORDER BY FGMU_MODULE_ID";



		return   DB::ExecuteQuery($query);
		 
	 

	}
        function LoadByUserId_NEW($UserId= null)
	{
            if (null == $UserId) return false; 
            $MenuResult = DB::ExecuteQuery("SELECT *
                FROM (SELECT DISTINCT FGM_GNAME,
                                      FGM_LABEL,
                                      FGMU_GROUP_ID,
                                      FMM_MNAME,
                                      FGMU_MODULE_ID,
                                      d.fdm_desc,
                                      d.fdm_linkpage,D.FDM_DID,V.FUFL_ID
                        FROM FUS_GRP_MOD_USERMAPPING MAP,
                             FUS_MODULE_MASTER       M,
                             FUS_GROUP_MASTER        G,
                             fus_dashboard_master    D
                             left join fus_user_fav_link V on D.FDM_DID = V.FDM_DID and V.FUFL_CREATED_BY = '$UserId'
                       WHERE MAP.FGMU_MODULE_ID = M.FMM_MID 
                         AND MAP.FGMU_GROUP_ID = G.FGM_GID
                         AND D.FDM_MODULE_ID = m.fmm_mid
                         and d.fdm_group_id = g.fgm_gid
                         and d.fdm_status = 'Y'and  FGMU_USER_ID = '$UserId'
                         AND FGMU_STATUS = 'Y'
                      UNION
                      SELECT DISTINCT FGM_GNAME,
                                      FGM_LABEL,
                                      FGMU_GROUP_ID,
                                      FMM_MNAME,
                                      FGMU_MODULE_ID,
                                      d.fdm_desc,
                                      d.fdm_linkpage,D.FDM_DID,V.FUFL_ID
                        FROM FUS_GRP_MOD_USERMAPPING MAP,
                             FUS_MODULE_MASTER       M,
                             FUS_GROUP_MASTER        G,
                             fus_dashboard_master    D
                             left join fus_user_fav_link V on D.FDM_DID = V.FDM_DID and V.FUFL_CREATED_BY = '$UserId'
                       WHERE MAP.FGMU_MODULE_ID = M.FMM_MID 
                         AND MAP.FGMU_GROUP_ID = G.FGM_GID
                         AND D.FDM_MODULE_ID = m.fmm_mid
                         and d.fdm_group_id = g.fgm_gid
                          and d.fdm_status = 'Y'
                         AND FGMU_STATUS = 'Y'
                         AND MAP.FGMU_MODULE_ID in (16, 27)) DUAL
               ORDER BY FMM_MNAME asc,FGM_LABEL asc,fdm_desc asc");
              $Menu = array();
              foreach ($MenuResult as $result) {
                  $Menu[$result["FGMU_MODULE_ID"]]["Module"] = $result["FMM_MNAME"];
                  $Menu[$result["FGMU_MODULE_ID"]]["group"][$result["FGMU_GROUP_ID"]]["Name"] = $result["FGM_GNAME"];
                  $Menu[$result["FGMU_MODULE_ID"]]["group"][$result["FGMU_GROUP_ID"]]["Label"] = $result["FGM_LABEL"];
                  $Menu[$result["FGMU_MODULE_ID"]]["group"][$result["FGMU_GROUP_ID"]]["List"][] = array("Desc" => $result["FDM_DESC"], "Link" => $result["FDM_LINKPAGE"] ,"FDM_DID" =>$result["FDM_DID"],"FUFL_ID"=>$result["FUFL_ID"]);
              }
              return json_encode($Menu);
	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FGMU_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FGMU_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FGMU_ID);

		return $result;
	}


	function Delete($FGMU_ID=null)
	{
		if (null != $FGMU_ID)
		{
			$result = $this->DeleteByPK(array($FGMU_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FGMU_ID",
			"FGMU_GROUP_ID",
			"FGMU_MODULE_ID",
			"FGMU_USER_ID",
			"FGMU_CREATED_BY",
			"FGMU_CREATED_ON",
			"FGMU_MODIFIED_BY",
			"FGMU_MODIFIED_ON",
			"FGMU_STATUS",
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

	function LoadByGrp()
	{

		$query = "SELECT FGM_GID, FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GSTATUS='Y' ORDER BY FGM_GNAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMod()
	{

		$query = "SELECT FMM_MID, FMM_MNAME  FROM FUS_MODULE_MASTER WHERE FMM_MSTATUS='Y' ORDER BY FMM_MNAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByUsr()
	{

		$query = "SELECT FUA_USERID, FUA_LOGINNAME FROM FUS_USER_APPMASTER  WHERE FUA_STATUS='Y' AND FUA_LOGINNAME !='null' ORDER BY FUA_LOGINNAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMap($grpID, $modID, $usrID)
	{

		$query = "SELECT FGMU_GROUP_ID, FGMU_MODULE_ID, FGMU_USER_ID FROM FUS_GRP_MOD_USERMAPPING WHERE FGMU_GROUP_ID='".$grpID."' AND FGMU_MODULE_ID='".$modID."' AND FGMU_USER_ID='".$usrID."' AND FGMU_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByMapID($grpID, $modID, $usrID, $mapID)
	{

		$query = "SELECT FGMU_GROUP_ID, FGMU_MODULE_ID, FGMU_USER_ID FROM FUS_GRP_MOD_USERMAPPING WHERE FGMU_GROUP_ID='".$grpID."' AND FGMU_MODULE_ID='".$modID."' AND FGMU_USER_ID='".$usrID."' AND FGMU_STATUS='Y' AND FGMU_ID !='".$mapID."'";
		
		return DB::ExecuteQuery($query);

	}
	function DelMapList($grpID, $modID)
	{

		$query = "DELETE FROM FUS_GRP_MOD_USERMAPPING WHERE FGMU_GROUP_ID='".$grpID."' AND FGMU_MODULE_ID='".$modID."'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByGrpModUser($grpName)
	{

		if($grpName !='')
		{
			$query = "SELECT a.FGMU_ID, c.FMM_MNAME, b.FGM_GNAME, d.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a,FUS_GROUP_MASTER b, FUS_MODULE_MASTER c, FUS_USER_APPMASTER d WHERE a.FGMU_GROUP_ID = b.FGM_GID AND a.FGMU_MODULE_ID = c.FMM_MID AND a.FGMU_USER_ID = d.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FMM_MSTATUS='Y' AND d.FUA_STATUS='Y' AND b.FGM_GNAME LIKE '".strtoupper($grpName)."%' ORDER BY FMM_MNAME"; 
		}
		else
		{
			$query = "SELECT a.FGMU_ID, c.FMM_MNAME, b.FGM_GNAME, d.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a,FUS_GROUP_MASTER b, FUS_MODULE_MASTER c, FUS_USER_APPMASTER d WHERE a.FGMU_GROUP_ID = b.FGM_GID AND a.FGMU_MODULE_ID = c.FMM_MID AND a.FGMU_USER_ID = d.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FMM_MSTATUS='Y' AND d.FUA_STATUS='Y' ORDER BY FMM_MNAME"; 
		}
		
		return DB::ExecuteQuery($query);

	}
	function LoadBySelModUsr($mapModID, $mapGrpID)
	{
		$query = "SELECT b.FUA_USERID , b.FUA_LOGINNAME FROM  FUS_GRP_MOD_USERMAPPING a, FUS_USER_APPMASTER b WHERE a.FGMU_USER_ID = b.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FUA_STATUS='Y' AND a.FGMU_MODULE_ID='".$mapModID."' AND a.FGMU_GROUP_ID='".$mapGrpID."'";

		return DB::ExecuteQuery($query);

	}
        
        //Prabu added for getting the group names by module id starts here - [Mar 08 2012]

	function LoadFeedback($userId)
	{

		$query = "SELECT DISTINCT(A.FGMU_MODULE_ID) AS MOD_ID,B.FMM_LABEL FROM FUS_GRP_MOD_USERMAPPING A, FUS_MODULE_MASTER B WHERE A.FGMU_MODULE_ID = B.FMM_MID AND A.FGMU_USER_ID='".$userId."' AND FMM_MSTATUS='Y' ORDER BY B.FMM_LABEL ASC";
		return DB::ExecuteQuery($query);

	}

	function LoadFeedbackGroup($userId,$mid)
	{
		
		$query = "SELECT DISTINCT(A.FGMU_GROUP_ID) AS GRP_ID, B.FGM_LABEL FROM FUS_GRP_MOD_USERMAPPING A, FUS_GROUP_MASTER B WHERE A.FGMU_GROUP_ID = B.FGM_GID AND A.FGMU_USER_ID='".$userId."' AND B.FMM_MID='".$mid."' AND FGM_GSTATUS='Y' ORDER BY B.FGM_LABEL ASC";

		return DB::ExecuteQuery($query);

	}

	//Prabu added for getting the group names by module id ends here - [Mar 08 2012]
	
}
?>