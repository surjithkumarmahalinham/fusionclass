<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : 24/06/2011
# DESCRIPTION  : FUS_DEMO_POLLING_MAS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_POLLING_MAS extends DBObject
{

	var $FCPM_ID;
	var $FCPM_SNMP;
	//var $FCPM_SUPOLL;
	//var $FCPM_INFPOLL;
	//var $FCPM_CARPOLL;
	//var $FCPM_QOSPOLL;
	//var $FCPM_ICMP_MON;
	var $FCPM_IPPOLL;
	var $FCPM_CNSE_COM;
	var $FCPM_ACTIVE_STATUS;
	var $FCPM_FLOW_STATUS;
	var $FCPM_CREATEDBY;
	var $FCPM_CREATEDON;
	var $FCI_ID;


	function FUS_DEMO_POLLING_MAS($FCPM_ID=null)
	{
		parent::DBObject("FUS_DEMO_POLLING_MAS", array("FCPM_ID"));
		$result = null;
		if (null != $FCPM_ID)
		{
			$this->FCPM_ID = $FCPM_ID;
			$result = $this->Load($this->FCPM_ID);
		}

		return $result;
	}

	function Load($FCPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPM_ID)))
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
		//		$this->FCPM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPM_ID);

		return $result;
	}


	function Delete($FCPM_ID=null)
	{
		if (null != $FCPM_ID)
		{
			$result = $this->DeleteByPK(array($FCPM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCPM_ID",
			"FCPM_SNMP",
			//"FCPM_SUPOLL",
			//"FCPM_INFPOLL",
			//"FCPM_CARPOLL",
			//"FCPM_QOSPOLL",
			//"FCPM_ICMP_MON",
			"FCPM_IPPOLL",
			"FCPM_CNSE_COM",
			"FCPM_ACTIVE_STATUS",
			"FCPM_FLOW_STATUS",
			"FCPM_CREATEDBY",
			"FCPM_CREATEDON",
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

	function LoadByPrePollRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_CONN_IMPL a, FUS_DEMO_POLLING_MAS b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=32 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCPM_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";


		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{

			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult;

	}

	function loadEmailid($region_name){

		$rm_query 	= "SELECT  FUA_LOGINNAME FROM FUS_REGIONAL_MANAGER A,FUS_USER_APPMASTER B WHERE A.FRM_REGN_MANAGER_NAME = B.FUA_USERID AND FUA_STATUS = 'Y' AND FRM_RM_TYPE = 'CCS' AND  FRM_STATUS = 'Y' AND A.FRM_REGION_NAME LIKE '".$region_name."%'";
		$rm_result 	= DB::ExecuteQuery($rm_query);
		$cnt_id 	= count($rm_result);
		$rm_email = array();
		for($i=0;$i<$cnt_id;$i++){

			$rm_email[$i] = $rm_result[$i]['FUA_LOGINNAME'];
		}

		return $rm_email;
	}


}
?>