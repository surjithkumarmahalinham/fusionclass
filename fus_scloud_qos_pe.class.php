<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 11TH AUG 2012
# DESCRIPTION  : FUS_SCLOUD_QOS_PE CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_SCLOUD_QOS_PE extends DBObject
{
		var $fsqp_id;
		var $vpdc_id;
		var $fsqp_qos_in;
		var $fsqp_pe_ip;
		var $fsqp_ionin;
		var $fsqp_comments;
		var $fsqp_active_status;
		var $fsqp_created_by;
		var $fsqp_created_on;
		var $fsqp_modified_by;
		var $fsqp_modified_on;
		var $header_id;// ADDED HEADER_ID BY PRABU - 2013 APR 08

	function FUS_SCLOUD_QOS_PE($FSQP_ID=null)
	{
		parent::DBObject("FUS_SCLOUD_QOS_PE", array("FSQP_ID"));

		if (null != $FSQP_ID)
		{
			$this->FSQP_ID = $FSQP_ID;
			$result = $this->Load($this->FSQP_ID);
		}

		return $result;
	}

	function Load($FSQP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSQP_ID)))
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

		$result = $this->UpdateByPK(array($this->FSQP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSQP_ID);

		return $result;
	}


	function Delete($FSQP_ID=null)
	{
		if (null != $FSQP_ID)
		{
			$result = $this->DeleteByPK(array($FSQP_ID),$rowsDeleted);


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
			"FSQP_ID",
			"VPDC_ID",
			"FSQP_QOS_IN",
			"FSQP_PE_IP",
			"FSQP_IONIN",
			"FSQP_COMMENTS",
			"FSQP_ACTIVE_STATUS",
			"FSQP_CREATED_BY",
			"FSQP_CREATED_ON",
			"FSQP_MODIFIED_BY",
			"FSQP_MODIFIED_ON",
			"HEADER_ID"
			);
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
