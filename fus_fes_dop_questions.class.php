<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 20.04.2012
# DESCRIPTION  : FUS_FES_DOP_QUESTIONS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FES_DOP_QUESTIONS extends DBObject
{
	var $FFDQ_ID;
	var $FFDQ_QUESTION;
	var $FFDQ_CREATED_BY;
	var $FFDQ_CREATED_ON;
	var $FFDQ_MODIFIED_BY;
	var $FFDQ_MODIFIED_ON;
	var $FFDQ_STATUS;		

	function FUS_FES_DOP_QUESTIONS($FFDQ_ID=null)
	{
		parent::DBObject("FUS_FES_DOP_QUESTIONS", array("FFDQ_ID"));

		if (null != $FFDQ_ID)
		{
			$this->FFDQ_ID = $FFDQ_ID;
			$result = $this->Load($this->FFDQ_ID);
		}

		return $result;
	}

	function Load($FFDQ_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFDQ_ID)))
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

		$result = $this->UpdateByPK(array($this->FFDQ_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFDQ_ID);

		return $result;
	}


	function Delete($FFDQ_ID=null)
	{
		if (null != $FFDQ_ID)
		{
			$result = $this->DeleteByPK(array($FFDQ_ID),$rowsDeleted);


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
			"FFDQ_ID",
			"FFDQ_QUESTION",
			"FFDQ_CREATED_BY",
			"FFDQ_CREATED_ON",
			"FFDQ_MODIFIED_BY",
			"FFDQ_MODIFIED_ON",
			"FFDQ_STATUS"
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
	
	function LoadByDOP($name)	{
		$query="SELECT FFDQ_ID,FFDQ_QUESTION FROM FUS_FES_DOP_QUESTIONS WHERE FFDQ_QUESTION LIKE '".$name."%' AND FFDQ_STATUS = 'Y'"; 
		return DB::ExecuteQuery($query);
	}
	
}
?>