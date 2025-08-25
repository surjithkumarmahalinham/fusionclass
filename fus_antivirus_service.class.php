<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : MONDAY, AUGUST 10 2009
# DESCRIPTION  : FUS_ANTIVIRUS_SERVICE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_ANTIVIRUS_SERVICE extends DBObject
{



	var $FAS_ID;
	var $FAS_SOW_LOCATIONID;
	var $FAS_SOW_FEASIBILITYID;
	var $FAS_HTTP;
	var $FAS_FTP;
	var $FAS_IMAP;
	var $FAS_POP3;
	var $FAS_SMTP;
	var $FAS_IM;
	var $FAS_CREATED_BY;
	var $FAS_CREATED_ON;



	function FUS_ANTIVIRUS_SERVICE($FAS_ID=null)
	{
		parent::DBObject("FUS_ANTIVIRUS_SERVICE", array("FAS_ID"));

		if (null != $FAS_ID)
		{
			$this->FAS_ID = $FAS_ID;
			$result = $this->Load($this->FAS_ID);
		}

		return $result;
	}

	function Load($FAS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FAS_ID)))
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
		//		$this->FAS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FAS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FAS_ID);

		return $result;
	}


	function Delete($FAS_ID=null)
	{
		if (null != $FAS_ID)
		{
			$result = $this->DeleteByPK(array($FAS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FAS_ID",
			"FAS_SOW_LOCATIONID",
			"FAS_SOW_FEASIBILITYID",
			"FAS_HTTP",
			"FAS_FTP",
			"FAS_IMAP",
			"FAS_POP3",
			"FAS_SMTP",
			"FAS_IM",
			"FAS_CREATED_BY",
			"FAS_CREATED_ON" 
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