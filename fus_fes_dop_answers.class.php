<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 20.04.2012
# DESCRIPTION  : FUS_FES_DOP_ANSWERS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_FES_DOP_ANSWERS extends DBObject
{
	var $FFDA_ID;
	var $FCF_FEASIBILITY_ID;
	var $FFDQ_ID;
	var $FFDA_ANSWER;
	var $FFDA_CREATED_BY;
	var $FFDA_CREATED_ON;
	var $FFDA_MODIFIED_BY;
	var $FFDA_MODIFIED_ON;
	var $FFDA_STATUS;		

	function FUS_FES_DOP_ANSWERS($FFDA_ID=null)
	{
		parent::DBObject("FUS_FES_DOP_ANSWERS", array("FFDA_ID"));

		if (null != $FFDA_ID)
		{
			$this->FFDA_ID = $FFDA_ID;
			$result = $this->Load($this->FFDA_ID);
		}

		return $result;
	}

	function Load($FFDA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FFDA_ID)))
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

		$result = $this->UpdateByPK(array($this->FFDA_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FFDA_ID);

		return $result;
	}


	function Delete($FFDA_ID=null)
	{
		if (null != $FFDA_ID)
		{
			$result = $this->DeleteByPK(array($FFDA_ID),$rowsDeleted);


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
			"FFDA_ID",
			"FCF_FEASIBILITY_ID",
			"FFDQ_ID",
			"FFDA_ANSWER",
			"FFDA_CREATED_BY",
			"FFDA_CREATED_ON",
			"FFDA_MODIFIED_BY",
			"FFDA_MODIFIED_ON",
			"FFDA_STATUS"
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
	
	function insertDOPAns($arrDOP = array(),$FCF_FEASIBILITY_ID)
	{
		if(count($arrDOP) > 0) {
			foreach ($arrDOP as $key => $answer) {
				$query = "SELECT * FROM FUS_FES_DOP_ANSWERS WHERE FCF_FEASIBILITY_ID = '".$FCF_FEASIBILITY_ID."' AND FFDQ_ID = '".$key."' AND FFDA_STATUS = 'Y'";
				$res = DB::ExecuteQuery($query);
				if(count($res) > 0) {
					DB::ExecuteQuery("UPDATE FUS_FES_DOP_ANSWERS SET FFDA_STATUS = 'N' WHERE FCF_FEASIBILITY_ID = '".$FCF_FEASIBILITY_ID."' AND FFDQ_ID = '".$key."'");
				}
				$this->FCF_FEASIBILITY_ID	=	$FCF_FEASIBILITY_ID;
				$this->FFDQ_ID				=	$key;
				$this->FFDA_ANSWER			=	oracleRemoveSlashes($answer);
				$this->FFDA_STATUS			=	'Y';
				$this->FFDA_CREATED_BY		=	$usersession->UserLogin;
				$this->FFDA_MODIFIED_ON    	=   $this->sysDate();
				if($answer)	$this->Insert();
			}	
		}
	}
	
	function DOP_QA($FCF_FEASIBILITY_ID)	{
		$query="SELECT A.FCF_FEASIBILITY_ID, A.FFDA_ANSWER, Q.FFDQ_QUESTION FROM FUS_FES_DOP_ANSWERS A JOIN FUS_FES_DOP_QUESTIONS Q ON A.FFDQ_ID = Q.FFDQ_ID AND A.FFDA_STATUS = 'Y' AND Q.FFDQ_STATUS = 'Y' WHERE A.Fcf_Feasibility_Id = '".$FCF_FEASIBILITY_ID."'"; 
		return DB::ExecuteQuery($query);
	}
}
?>