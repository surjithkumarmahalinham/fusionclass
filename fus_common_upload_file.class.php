<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_WIRELESS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_COMMON_UPLOAD_FILE extends DBObject
{


	var $FCUF_ID;
	var $FCUF_CUS_CODE ;
	var $FCUF_LINK_ID;
	var $FCUF_FILE_DESC;
	var $FCUF_FILE_NAME;
	var $FCUF_REMARKS;
	var $FCUF_CREATED_BY;
	var $FCUF_CREATED_ON;




	function FUS_COMMON_UPLOAD_FILE($FCUF_ID=null)
	{
		parent::DBObject("FUS_COMMON_UPLOAD_FILE", array("FCUF_ID"));

		if (null != $FCUF_ID)
		{
			$this->FCUF_ID = $FCUF_ID;
			$result = $this->Load($this->FCUF_ID);
		}

		return $result;
	}

	function Load($FCUF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCUF_ID)))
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

		$result = $this->UpdateByPK(array($this->FCUF_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCUF_ID);

		return $result;
	}


	function Delete($FCUF_ID=null)
	{
		if (null != $FCUF_ID)
		{
			$result = $this->DeleteByPK(array($FCUF_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCUF_ID",
			"FCUF_CUS_CODE",
			"FCUF_LINK_ID",
			"FCUF_FILE_DESC",
			"FCUF_FILE_NAME",
			"FCUF_REMARKS",
			"FCUF_CREATED_BY",
			"FCUF_CREATED_ON"
			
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