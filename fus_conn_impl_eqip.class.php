<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : FRIDAY, JANUARY 08 2010
# DESCRIPTION  : FUS_CONN_IMPL_EQIP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_EQIP extends DBObject
{
	var $FCISE_ID;
    var $FCISE_EQUIP_SLNO;
    var $FCISE_MAK_ADDRESS;
    var $FCISE_RSSI_VALUE;
    var $FCISE_NAME_ADDR_CUST;
    var $FCISE_CREATED_BY;
    var $FCISE_CREATED_ON;
	var $FCIWS_ID;

	function FUS_CONN_IMPL_EQIP($FCISE_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_EQIP", array("FCISE_ID"));

		if (null != $FCISE_ID)
		{
			$this->FCISE_ID = $FCISE_ID;
			$result = $this->Load($this->FCISE_ID);
		}

		return $result;
	}

	function Load($FCISE_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCISE_ID)))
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
		//		$this->FCISE_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCISE_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCISE_ID);

		return $result;
	}


	function Delete($FCISE_ID=null)
	{
		if (null != $FCISE_ID)
		{
			$result = $this->DeleteByPK(array($FCISE_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCISE_ID",
										"FCISE_EQUIP_SLNO",
										"FCISE_MAK_ADDRESS",
										"FCISE_RSSI_VALUE",
										"FCISE_NAME_ADDR_CUST",
										"FCISE_CREATED_BY",
										"FCISE_CREATED_ON",
										"FCIWS_ID");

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