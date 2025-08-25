<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : THURSDAY, NOVEMBER 3 2009
# DESCRIPTION  : FUS_CONN_SITECONNECT CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CONN_SITECONNECT extends DBObject
{
	var $FCS_ID;
	var $FCS_SC_MODEL;
	var $FCS_DC_DR_SETUP;
	var $FCS_DC_DR_PROVIDE;
	var $FCS_HO_HUB_LOC;
	var $FCS_HO_HUB_NAME;
	var $FCS_REG_HUB_LOC;
	var $FCS_SERVICING_POP;
	var $FCS_LASTMILE_ENCAP;
	var $FCS_OTHER_ISP;
	var $FCS_ROUTING_INFO;
	var $FCS_ROUTING_PROTOCOL;
	var $FCS_AS_NUMBER;
	var $FCS_ASN;
	var $FCS_WAN_ADDRESSING;
	var $FCS_WAN_CUSTOMER;
	var $FCS_LAN_ADDRESSING;
	var $FCS_LAN_CUSTOMER;
	var $FCS_WAN_NUM_IPS;
	var $FCS_LAN_NUM_IPS;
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
	var $FCSL_ID;



	function FUS_CONN_SITECONNECT($FCS_ID=null)
	{
		parent::DBObject("FUS_CONN_SITECONNECT", array("FCS_ID"));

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
										"FCS_HO_HUB_NAME",
										"FCS_REG_HUB_LOC",
										"FCS_SERVICING_POP",
										"FCS_LASTMILE_ENCAP",
										"FCS_OTHER_ISP",
										"FCS_ROUTING_INFO",
										"FCS_ROUTING_PROTOCOL",
										"FCS_AS_NUMBER",
										"FCS_ASN",
										"FCS_WAN_ADDRESSING",
										"FCS_WAN_CUSTOMER",
										"FCS_LAN_ADDRESSING",
										"FCS_LAN_CUSTOMER",
										"FCS_WAN_NUM_IPS",
										"FCS_LAN_NUM_IPS",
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
										"FCSL_ID");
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

	

}
?>