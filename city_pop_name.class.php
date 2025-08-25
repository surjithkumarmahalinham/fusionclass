<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRIYANKKA 
# DATE		   : MONDAY, JULY 08 2024
# DESCRIPTION  : CITY_POP_NAME CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class CITY_POP_NAME extends DBObject
{
	public $CITY_POP_ID;
	public $FEAS_CITY;
	public $FEAS_STATE;
	public $POP_NAME;
	public $POP_ID;
	public $POP_ADDRESS;
	public $POP_STATE;
	public $POP_CITY;
	public $PIN_CODE;

	function __construct($CITY_POP_ID=null)
	{
		parent::DBObject("CITY_POP_NAME", array("CITY_POP_ID"));
		$result = null;
		if (null != $CITY_POP_ID)
		{
			$this->CITY_POP_ID = $CITY_POP_ID;
			$result = $this->Load($this->CITY_POP_ID);
		}

		return $result;
	}

	function Load($CITY_POP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($CITY_POP_ID)))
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
		//		$this->FUS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->CITY_POP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->CITY_POP_ID);

		return $result;
	}


	function Delete($CITY_POP_ID=null)
	{
		if (null != $CITY_POP_ID)
		{
			$result = $this->DeleteByPK(array($CITY_POP_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"CITY_POP_ID",
			"FEAS_CITY",
			"FEAS_STATE",
			"POP_NAME",
			"POP_ID",
			"POP_ADDRESS",
			"POP_STATE",
			"POP_CITY",
			"PIN_CODE");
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

	// function LoadByCity($cityName)
	// {
		
	// 	$query = "SELECT FEAS_CITY FROM CITY_POP_NAME WHERE FEAS_CITY='".$cityName."'";
		
	// 	return DB::ExecuteQuery($query);

	// }

	// function LoadByEditCity($FUS_ID,$cityName)
	// {
		
	// 	$query = "SELECT FEAS_CITY FROM CITY_POP_NAME WHERE FEAS_CITY='".$cityName."' AND CITY_POP_ID !='".$FUS_ID."'"; 
		
	// 	return DB::ExecuteQuery($query);

	// }
	
	
   
	
	function popCityName($stateName,$cityName){
		
		$query  =   "select POP_NAME,POP_ID,POP_ADDRESS,POP_STATE,POP_CITY,PIN_CODE from city_pop_name where UPPER(FEAS_CITY) = UPPER('".$cityName."')  and upper(FEAS_STATE) = upper('".$stateName."')";
       
		$res = DB::ExecuteQuery($query);
		return $res;
	}
	
	
}
?>