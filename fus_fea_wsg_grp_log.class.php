<?php
#####################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED											#
# DEVELOPED BY : PRABU N															#
# DATE		   : 20TH FEB 2014														#
# UPDATED DATE :																	# 
# MODULE NAME  : WIRELESS GROUP RE-ASSIGN.											#		
#####################################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FEA_WSG_GRP_LOG extends DBObject
{
	var $FFWGL_ID;
	var $FFWGL_CREATED_BY;
	var $FFWGL_CREATED_ON;
	var $FFWGL_MODIFIED_BY;
	var $FFWGL_MODIFIED_ON;
	var $FFWGL_REMARKS;
	var $FFWGL_UPDATED_ID;

	function FUS_FEA_WSG_GRP_LOG($FFWGL_ID=null)
	{
		parent::DBObject("FUS_FEA_WSG_GRP_LOG", array("FFWGL_ID"));

		if (null != $FFWGL_ID)
		{
			$this->FFWGL_ID = $FFWGL_ID;
			$result = $this->Load($this->FFWGL_ID);
		}

		return $result;
	}

	function Load($FFWGL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFWGL_ID)))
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

		$result = $this->UpdateByPK(array($this->FFWGL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFWGL_ID);

		return $result;
	}


	function Delete($FFWGL_ID=null)
	{
		if (null != $FFWGL_ID)
		{
			$result = $this->DeleteByPK(array($FFWGL_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FFWGL_ID",
			"FFWGL_CREATED_BY",
			"FFWGL_CREATED_ON",
			"FFWGL_MODIFIED_BY",
			"FFWGL_MODIFIED_ON",
			"FFWGL_REMARKS",
			"FFWGL_UPDATED_ID");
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