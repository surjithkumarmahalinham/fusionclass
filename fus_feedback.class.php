<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : Mar 01 2012
# MODULE NAME  : FUS_FEEDBACK CLASS
#########################################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FEEDBACK extends DBObject
{
	var $FF_ID;
	var $FF_USERNAME;
	var $FF_EMAIL;
	var $FF_MESSAGE;
	var $FF_CREATED_BY;
	var $FF_CREATED_ON;
	var $FF_MID;
	var $FF_GID;
			

	function __construct($FF_ID=null)
	{
		parent::DBObject("FUS_FEEDBACK", array("FF_ID"));

		if (null != $FF_ID)
		{
			$this->FF_ID = $FF_ID;
			$result = $this->Load($this->FF_ID);
		}

		return $result;
	}

	function Load($FF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FF_ID)))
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
		//		$this->FF_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FF_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FF_ID);

		return $result;
	}


	function Delete($FF_ID=null)
	{
		if (null != $FF_ID)
		{
			$result = $this->DeleteByPK(array($FF_ID),$rowsDeleted);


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
			"FF_ID",
			"FF_USERNAME",
			"FF_EMAIL",
			"FF_MESSAGE",
			"FF_CREATED_BY",
			"FF_CREATED_ON",
			"FF_MID",
			"FF_GID"	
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


	function updateFields()
	{
		echo $this->FF_ID;
	}
}
?>