<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.VETRITHILAGAM
# DATE		   : 8/12/2009
# DESCRIPTION  : FUS_CONN_SERVICE_REQ CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_SERVICE_REQ extends DBObject
{

	var $FCSR_ID;
	var $FCSR_SERV_POP;
	var $FCSR_OTHER_ISP;
	var $FCSR_ROUT_INFO;
	var $FCSR_ROUT_PRO;
	var $FCSR_AS_NO;
	var $FCSR_ASN;
	var $FCSR_IP_ADD;
	var $FCSR_APNIC_ALO;
	var $FCSR_DESC;
	var $FCSR_SLA_REP;
	var $FCSR_SSN_LOG_ID;
	var $FCSR_LINK_UTIL;
	var $FCSR_SERV_AVAIL;
	var $FCSR_PACK_LOSS_REP;
	var $FCSR_LAT_REP;
	var $FCRC_ID;
	var $FCF_FEASIBILITY_ID;


	function FUS_CONN_SERVICE_REQ($FCF_FEASIBILITY_ID=null)
	{
		parent::DBObject("FUS_CONN_SERVICE_REQ", array("FCF_FEASIBILITY_ID"));

		if (null != $FCF_FEASIBILITY_ID)
		{
			$this->FCF_FEASIBILITY_ID = $FCF_FEASIBILITY_ID;
			$result = $this->Load($this->FCF_FEASIBILITY_ID);
		}

		return $result;
	}

	function Load($FCF_FEASIBILITY_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCF_FEASIBILITY_ID)))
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
		//		$this->FCF_FEASIBILITY_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCF_FEASIBILITY_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCF_FEASIBILITY_ID);

		return $result;
	}


	function Delete($FCF_FEASIBILITY_ID=null)
	{
		if (null != $FCF_FEASIBILITY_ID)
		{
			$result = $this->DeleteByPK(array($FCF_FEASIBILITY_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCSR_ID",
			"FCSR_SERV_POP",
			"FCSR_OTHER_ISP",
			"FCSR_ROUT_INFO",
			"FCSR_ROUT_PRO",
			"FCSR_AS_NO",
			"FCSR_ASN",
			"FCSR_IP_ADD",
			"FCSR_APNIC_ALO",
			"FCSR_DESC",
			"FCSR_SLA_REP",
			"FCSR_SSN_LOG_ID",
			"FCSR_LINK_UTIL",
			"FCSR_SERV_AVAIL",
			"FCSR_PACK_LOSS_REP",
			"FCSR_LAT_REP",
			"FCRC_ID",
			"FCF_FEASIBILITY_ID");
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

	function LoadServReqDetail($FCRC_ID, $fea_ID)
	{
		$query = "SELECT * FROM FUS_CONN_SERVICE_REQ WHERE FCRC_ID='".$FCRC_ID."' AND FCF_FEASIBILITY_ID='".$fea_ID."'";

		return DB::ExecuteQuery($query);
	}
}
?>