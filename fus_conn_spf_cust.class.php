<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : THURSDAY, NOVEMBER 3 2009
# DESCRIPTION  : FUS_CONN_SPF_CUST CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_SPF_CUST extends DBObject
{
	var $FCS_ID;
	var $FCS_SC_MODEL;
	var $FCS_DC_DR_SETUP;
	var $FCS_DC_DR_PROVIDE;
	var $FCS_HO_HUB_LOC;
	var $FCS_HO_HUB_MENTION;
	var $FCS_REGIONAL_HUB;
	var $FCS_SERVICING_POP;
	var $FCS_MAIL_SERVER;
	var $FCS_VOIP_SERVER;
	var $FCS_SAP_SERVER;
	var $FCS_FTP_SERVER;
	var $FCS_WEB_SERVER;
	var $FCS_OTHER_SERVER;
	var $FCS_SLA;
	var $FCS_SLA_ATTACH;
	var $FCS_SLA_REPORTING;
	var $FCS_SSN_LOGIN_ID;
	var $FCS_SERVICE_AVAIL;
	var $FCS_LINK_UTILIZATION;
	var $FCS_PACKET_LOSS;
	var $FCS_LETENCY_REPORT;
	var $FCS_JITTER;
	var $FCSC_ID;

	function FUS_CONN_SPF_CUST($FCS_ID=null)
	{
		parent::DBObject("FUS_CONN_SPF_CUST", array("FCS_ID"));

		if (null != $FCS_ID)
		{
			$this->FCS_ID = $FCS_ID;
			$result = $this->Load($this->FCS_ID);
		}

		return $result;
	}

	function Load($FCS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCS_ID)))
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
		//		$this->FCS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCS_ID);

		return $result;
	}


	function Delete($FCS_ID=null)
	{
		if (null != $FCS_ID)
		{
			$result = $this->DeleteByPK(array($FCS_ID),$rowsDeleted);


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


			$this->fieldsArray =  array("FCS_ID",
			"FCS_SC_MODEL",
			"FCS_DC_DR_SETUP",
			"FCS_DC_DR_PROVIDE",
			"FCS_HO_HUB_LOC",
			"FCS_HO_HUB_MENTION",
			"FCS_REGIONAL_HUB",
			"FCS_SERVICING_POP",
			"FCS_MAIL_SERVER",
			"FCS_VOIP_SERVER",
			"FCS_SAP_SERVER",
			"FCS_FTP_SERVER",
			"FCS_WEB_SERVER",
			"FCS_OTHER_SERVER",
			"FCS_SLA",
			"FCS_SLA_ATTACH",
			"FCS_SLA_REPORTING",
			"FCS_SSN_LOGIN_ID",
			"FCS_SERVICE_AVAIL",
			"FCS_LINK_UTILIZATION",
			"FCS_PACKET_LOSS",
			"FCS_LETENCY_REPORT",
			"FCS_JITTER",
			"FCSC_ID");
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
	function LoadByFcrcId($fcrc_id= null)
	{

		if (null == $fcrc_id) return false;

		$query = "select A.*,B.FCRC_ID from ".$this->tableName." A,FUS_CONN_SERVICE_CUST B where ";

		$query .= "A.FCSC_ID = B.FCSC_ID AND B.FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}



}
?>