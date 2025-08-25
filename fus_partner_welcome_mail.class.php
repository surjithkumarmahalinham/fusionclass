<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   	: April 02 2013
# DESCRIPTION  : FUS_PARTNER_WELCOME_MAIL
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_PARTNER_WELCOME_MAIL extends DBObject
{
  var $FPWM_ID;
  var $FPWM_PARTNER_NAME;
  var $FPWM_END_CUSTOMER;
  var $FPWM_DATE;
  var $FPWM_EON;
  var $FPWM_ORDER_REF_NO;
  var $FPWM_OTHER_INFO;
  var $FPWM_CUSTOMER_NAME;
  var $FPWM_CUSTOMER_MAIL_ID;
  var $FPWM_LM_TYPE;
  var $FPWM_LM_BANDWIDTH;
  var $FPWM_LM_INTERFACE;
  var $FPWM_PORT_SIZE;
  var $FPWM_PRI_NNI;
  var $FPWM_SEC_NNI;
  var $FPWM_ENCAP;
  var $FPWM_PROTOCOL;
  var $FPWM_LM_PROVIDER;
  var $FPWM_TOWER_HEIGHT;
  var $FPWM_HW_TYPE;
  var $FPWM_TECH_OTHERS;
  var $FPWM_ACTIVE_STATUS;
  var $FPWM_FLAG;
  var $FPWM_CREATED_BY;
  var $FPWM_CREATED_ON;
  var $FPWM_MODIFIED_BY;
  var $FPWM_MODIFIED_ON;
	
	function FUS_PARTNER_WELCOME_MAIL($FPWM_ID=null)
	{
		parent::DBObject("FUS_PARTNER_WELCOME_MAIL", array("FPWM_ID"));

		if (null != $FPWM_ID)
		{
			$this->FPWM_ID = $FPWM_ID;
			$result = $this->Load($this->FPWM_ID);
		}

		return $result;
	}

	function Load($FPWM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPWM_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FPWM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPWM_ID);

		return $result;
	}


	function Delete($FPWM_ID=null)
	{
		if (null != $FPWM_ID)
		{
			$result = $this->DeleteByPK(array($FPWM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
				"FPWM_ID",
				"FPWM_PARTNER_NAME",
				"FPWM_END_CUSTOMER",
				"FPWM_DATE",
				"FPWM_EON",
				"FPWM_ORDER_REF_NO",
				"FPWM_OTHER_INFO",
				"FPWM_CUSTOMER_NAME",
				"FPWM_CUSTOMER_MAIL_ID",
				"FPWM_LM_TYPE",
				"FPWM_LM_BANDWIDTH",
				"FPWM_LM_INTERFACE",
				"FPWM_PORT_SIZE",
				"FPWM_PRI_NNI",
				"FPWM_SEC_NNI",
				"FPWM_ENCAP",
				"FPWM_PROTOCOL",
				"FPWM_LM_PROVIDER",
				"FPWM_TOWER_HEIGHT",
				"FPWM_HW_TYPE",
				"FPWM_TECH_OTHERS",
				"FPWM_ACTIVE_STATUS",
				"FPWM_FLAG",
				"FPWM_CREATED_BY",
				"FPWM_CREATED_ON",
				"FPWM_MODIFIED_BY",
				"FPWM_MODIFIED_ON"
			);
			//$this->fieldsArray = array("FPWM_ID","FBE_INV_NO");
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