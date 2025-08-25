<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 24TH APR 2012
# DESCRIPTION  : FUS_BENCHMARK_LATENCY - CLASS
# MODULE NAME  : BENCHMARK LATENCY
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_BENCHMARK_LATENCY extends DBObject
{
	var $FBL_ID;
	var $FBL_SOURCE_IP;
	var $FBL_DESTINATION_IP;
	var $FBL_TRACE_LOG;
	var $FBL_AVG_LATENCY;
	var $FBL_REVERSE_TRACE;
	var $FBL_LATENCY;
	var $FBL_COMMENTS;
	var $FBL_CREATED_BY;
	var $FBL_CREATED_ON;
	var $FBL_MODIFIED_BY;
	var $FBL_MODIFIED_ON;
	var $FBL_ACTIVE_STATUS;
	var $LINK_ID;
	var $HEADER_ID;
	var $FCI_ID;

	function FUS_BENCHMARK_LATENCY($FBL_ID=null)
	{
		parent::DBObject("FUS_BENCHMARK_LATENCY", array("FBL_ID"));

		if (null != $FBL_ID)
		{
			$this->FBL_ID = $FBL_ID;
			$result = $this->Load($this->FBL_ID);
		}

		return $result;
	}

	function Load($FBL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FBL_ID)))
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

		$result = $this->UpdateByPK(array($this->FBL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FBL_ID);

		return $result;
	}


	function Delete($FBL_ID=null)
	{
		if (null != $FBL_ID)
		{
			$result = $this->DeleteByPK(array($FBL_ID),$rowsDeleted);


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
			"FBL_ID",
			"FBL_SOURCE_IP",
			"FBL_DESTINATION_IP",
			"FBL_TRACE_LOG",
			"FBL_AVG_LATENCY",
			"FBL_REVERSE_TRACE",
			"FBL_LATENCY",
			"FBL_COMMENTS",
			"FBL_CREATED_BY",
			"FBL_CREATED_ON",
			"FBL_MODIFIED_BY",
			"FBL_MODIFIED_ON",
			"FBL_ACTIVE_STATUS",
			"LINK_ID",
			"HEADER_ID",
			"FCI_ID"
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