<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, SEPTEMBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
if (!defined("CONN_CUR_MODULE")) define("CONN_CUR_MODULE",'CONNECTIVITY-IMPL');
class FUS_CONN_IMPL extends DBObject
{

	var $FCI_ID;
	var $FCI_LINKID;
	var $FCI_RM_NAME;
	var $FCI_RM_ASSIGNEDON;
	var $FCI_RSDE_NAME;
	var $FCI_REGION_ID;
	var $FCI_ACTIVE_STATUS;
	var $FCI_FLOW_STATUS;
	var $FCI_RM_REMARKS;
	var $ConnlinkResult;



	function FUS_CONN_IMPL($FCI_LINKID=null)
	{
		parent::DBObject("FUS_CONN_IMPL", array("FCI_LINKID"));

		if (null != $FCI_LINKID)
		{
			$this->FCI_LINKID = $FCI_LINKID;
			$result = $this->Load($this->FCI_LINKID);
		}

		return $result;
	}

	function Load($FCI_LINKID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_LINKID)))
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
		//		$this->FCI_LINKID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCI_LINKID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCI_LINKID);

		return $result;
	}


	function Delete($FCI_LINKID=null)
	{
		if (null != $FCI_LINKID)
		{
			$result = $this->DeleteByPK(array($FCI_LINKID),$rowsDeleted);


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
			$this->fieldsArray = array("FCI_ID",
			"FCI_LINKID",
			"FCI_RM_NAME",
			"FCI_RM_ASSIGNEDON",
			"FCI_RSDE_NAME",
			"FCI_REGION_ID",
			"FCI_ACTIVE_STATUS",
			"FCI_FLOW_STATUS",
			"FCI_RM_REMARKS");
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


	# Getting the RSDE Engineer Details #
	public function LoadByRSDE($regi_id)
	{

		$query = "SELECT c.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-RSDE' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' AND C.FUA_REGION IN('".$regi_id."')";
		return DB::ExecuteQuery($query);
	}

	public function LoadLinkID($type,$link_id){

		if($type == 'Primary'){
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND  LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP IS NULL";
		}else if($type == 'Secondary' ||  $type == 'Tertiary') {
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND PRIMARY_LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP IS NULL";
		}else{
			//SELECT USER ID
			$query 		= "SELECT LINK_ID FROM FUS_LINK_CONNECTIVITY WHERE  PRIMARY_LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP ='Y'";
		}
		$res = DB::ExecuteQuery($query);
		return   $res;
	}

	public function LoadUser($link_id){

		$query 		= "SELECT FCI_RSDE_NAME FROM FUS_CONN_IMPL WHERE  FCI_LINKID='".$link_id."' AND FCI_ACTIVE_STATUS ='Y'";

		$res = DB::ExecuteQuery($query);
		return   $res[0]['FCI_RSDE_NAME'];
	}


	public function VIEW_RESULT($link_id){

		$query 		= "SELECT * FROM FUS_LINK_CONNECTIVITY WHERE  LINK_ID='".$link_id."'";
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {
			$this->ConnlinkResult->{$akey} = $aval;
		}

		return 	$this->ConnlinkResult;
	}

}
?>