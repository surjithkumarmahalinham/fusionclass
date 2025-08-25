<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.Vijayanand
# DATE		   : FRIDAY, November 19th 2009
# DESCRIPTION  : FUS_CONN_SERVICE_CUST CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_SERVICE_CUST extends DBObject
{
	var $FCSC_ID;
	var $FCSC_PO_NO;
	var $FCSC_PO_DATE;
	var $FCSC_BILL_ADDRESS1;
	var $FCSC_BILL_ADDRESS2;
	var $FCSC_CITY_NAME;
	var $FCSC_PINCODE;
	var $FCSC_CONTACT_PER_NAME;
	var $FCSC_CUST_DESIGNATION;
	var $FCSC_CUST_EMAILID;
	var $FCSC_CUST_MOBILE;
	var $FCSC_CUST_FAX;
	var $FCSC_TOTAL_NO_LOC;
	var $FCSC_TOTAL_PORT_BW;
	var $FCSC_TOTAL_LL_BW;
	var $FCSC_BILL_PERIOD;
	var $FCSC_CURRENCY;
	var $FCSC_CONTACT_PERIOD;
	var $FCSC_METHOD_PAY;
	var $FCSC_ADVANCE_PAY;
	var $FCSC_CHEQUE_DRAFTNO;
	var $FCSC_BANK;
	var $FCSC_SECIRITY_DEPOSIT;
	var $FCSC_DEPOSIT_AMOUNT;
	var $FCSC_TOTAL_ONETIME_CHARGE;
	var $FCSC_TOTAL_RC_CHARGE;
	var $FCSC_SERVICE_TAX;
	var $FCSC_APPROVAL_REQ;
	var $FCSC_ATTCHMENT_FNAME;
	var $FCSC_REMARKS;
	var $FCSC_PO_TERM_COND;
	var $FCSC_SERVICE_TERM;
	var $FCSC_TAX_REG_NO;
	var $FCSC_HARDWARE_PROVIDE;
	var $FCSC_HARD_AWAIL_DATE;
	var $FCRC_ID;

	function FUS_CONN_SERVICE_CUST($FCSC_ID=null)
	{
		parent::DBObject("FUS_CONN_SERVICE_CUST", array("FCSC_ID"));

		if (null != $FCSC_ID)
		{
			$this->FCSC_ID = $FCSC_ID;
			$result = $this->Load($this->FCSC_ID);
		}

		return $result;
	}

	function Load($FCSC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSC_ID)))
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
		//		$this->FCSC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCSC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCSC_ID);

		return $result;
	}


	function Delete($FCSC_ID=null)
	{
		if (null != $FCSC_ID)
		{
			$result = $this->DeleteByPK(array($FCSC_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCSC_ID",
			"FCSC_PO_NO",
			"FCSC_PO_DATE",
			"FCSC_BILL_ADDRESS1",
			"FCSC_BILL_ADDRESS2",
			"FCSC_CITY_NAME",
			"FCSC_PINCODE",
			"FCSC_CONTACT_PER_NAME",
			"FCSC_CUST_DESIGNATION",
			"FCSC_CUST_EMAILID",
			"FCSC_CUST_MOBILE",
			"FCSC_CUST_FAX",
			"FCSC_TOTAL_NO_LOC",
			"FCSC_TOTAL_PORT_BW",
			"FCSC_TOTAL_LL_BW",
			"FCSC_BILL_PERIOD",
			"FCSC_CURRENCY",
			"FCSC_CONTACT_PERIOD",
			"FCSC_METHOD_PAY",
			"FCSC_ADVANCE_PAY",
			"FCSC_CHEQUE_DRAFTNO",
			"FCSC_BANK",
			"FCSC_SECIRITY_DEPOSIT",
			"FCSC_DEPOSIT_AMOUNT",
			"FCSC_TOTAL_ONETIME_CHARGE",
			"FCSC_TOTAL_RC_CHARGE",
			"FCSC_SERVICE_TAX",
			"FCSC_APPROVAL_REQ",
			"FCSC_ATTCHMENT_FNAME",
			"FCSC_REMARKS",
			"FCSC_PO_TERM_COND",
			"FCSC_SERVICE_TERM",
			"FCSC_TAX_REG_NO",
			"FCSC_HARDWARE_PROVIDE",
			"FCSC_HARD_AWAIL_DATE",
			"FCRC_ID");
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

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}


}
?>