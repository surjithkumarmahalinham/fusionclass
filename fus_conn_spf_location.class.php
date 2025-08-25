<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : THURSDAY, NOVEMBER 3 2009
# DESCRIPTION  : FUS_CONN_SPF_LOCATION CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_SPF_LOCATION extends DBObject
{
	var $FCS_ID;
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
	var $FCS_LAN_NO_IP;
	var $FCS_WAN_NO_IP;
	var $FCSL_ID;

	function FUS_CONN_SPF_LOCATION($FCS_ID=null)
	{
		parent::DBObject("FUS_CONN_SPF_LOCATION", array("FCS_ID"));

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
			"FCS_LAN_NO_IP",
			"FCS_WAN_NO_IP",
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

	function LoadByFcrcId($fcrc_id= null)
	{

		if (null == $fcrc_id) return false;

		$query = "select A.*,B.FCRC_ID from ".$this->tableName." A,FUS_CONN_SERVICE_LOCATION B where ";

		$query .= "A.FCSL_ID = B.FCSL_ID AND B.FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);
	}

}
?>