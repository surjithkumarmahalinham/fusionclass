<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE		   : 4/11/2009
# DESCRIPTION  : FUS_CONN_CCSHANDOVER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_CCSHANDOVER extends DBObject
{

	var $FCC_ID;
	var $FCC_REMARKS;
	var $FCC_ACTIVE_STATUS;
	var $FCC_FLOW_STATUS;
	var $FCC_ACCEPTANCE;
	var $FCC_CATEGORI;
	var $FCC_IMPACT;
	var $FCC_RM_NAME;
	var $FCC_ENG_NAME;
	var $FCC_RM_COMMENTS;
	var $FCC_ASSIGNED_ON;
	var $FCC_CREATEDBY;
	var $FCC_CREATEDON;
	var $FCC_FILE_UPLOAD;
	var $FCI_ID;
	

	function FUS_CONN_CCSHANDOVER($FCC_ID=null)
	{
		parent::DBObject("FUS_CONN_CCSHANDOVER", array("FCC_ID"));
		$result = null;
		if (null != $FCC_ID)
		{
			$this->FCC_ID = $FCC_ID;
			$result = $this->Load($this->FCC_ID);
		}

		return $result;
	}

	function Load($FCC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCC_ID)))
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
		//		$this->FCC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCC_ID);

		return $result;
	}


	function Delete($FCC_ID=null)
	{
		if (null != $FCC_ID)
		{
			$result = $this->DeleteByPK(array($FCC_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCC_ID",
			"FCC_REMARKS",
			"FCC_ACTIVE_STATUS",
			"FCC_FLOW_STATUS",
			"FCC_ACCEPTANCE",
			"FCC_CATEGORI",
			"FCC_IMPACT",
			"FCC_CREATEDBY",
			"FCC_CREATEDON",
			"FCC_RM_NAME",
			"FCC_ENG_NAME",
			"FCC_RM_COMMENTS",
			"FCC_ASSIGNED_ON",
			"FCC_FILE_UPLOAD",
			"FCI_ID");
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

	function LoadByPreCCSRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_CONN_IMPL a, FUS_CONN_CCSHANDOVER b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=31 AND a.FCI_ACTIVE_STATUS='N' AND b.FCC_ACTIVE_STATUS ='Y' ORDER BY b.FCI_ID DESC"; 
						
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preFCSResult->{$akey} = $aval;
		}

		return $this->preFCSResult;

	}

	function LoadByEng($rmID)
	{
		$query = "SELECT FUA_LOGINNAME FROM FUS_CCS_GRPUSR_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FCGM_EMAIL_ID AND FCGM_RM_ID='".$rmID."' AND FCGM_STATUS='Y' AND FUA_STATUS = 'Y'"; 
				
		return DB::ExecuteQuery($query);
		
	} 

	function LoadByFCCID($fciID)
	{
		$query = "SELECT FCC_ID FROM FUS_CONN_CCSHANDOVER WHERE FCI_ID='".$fciID."' AND FCC_ACTIVE_STATUS='Y'"; 
				
		return DB::ExecuteQuery($query);
		
	} 
	
}
?>