<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE	       : May 18th, 2011
# DESCRIPTION  : FUS_PINCODE_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_PINCODE_MASTER extends DBObject
{

	public $FPM_ID;
	public $FPM_PINCODE;
	public $FPM_STATE;
	public $FPM_STATUS;
	

	function FUS_PINCODE_MASTER($FPM_ID=null)
	{
		parent::DBObject("FUS_PINCODE_MASTER", array("FPM_ID"));

		if (null != $FPM_ID)
		{
			$this->FPM_ID = $FPM_ID;
			$result = $this->Load($this->FPM_ID);
		}

		return $result;
	}

	function Load($FPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPM_ID)))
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

		$result = $this->UpdateByPK(array($this->FPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPM_ID);

		return $result;
	}

	function Delete($FPM_ID=null)
	{
		if (null != $FPM_ID)
		{
			$result = $this->DeleteByPK(array($FPM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FPM_ID",
			"FPM_PINCODE",
			"FPM_STATE",
			"FPM_STATUS"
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

	function listPincode($pin,$state){ //list pincode from master
		
                $query  =   "select state,pincode,pin_flag from TAPCITY_PINCODE_MASTER where upper(state) = upper('$state') and pincode = '".trim($pin)."'";
                return DB::ExecuteQuery($query);
	} 
        
        function getStateCnt($state){
            $query  =   "SELECT DISTINCT
                                a.FUS_STATE as TM_S,b.STATE as TPM_S
                            FROM
                                FUS_CITY_STATE_REGION a
                                LEFT JOIN tapcity_pincode_master b ON a.FUS_STATE = b.state
                            WHERE
								a.FUS_STATUS = 'Y'
                                AND upper(a.FUS_STATE) = upper('$state')";
                return DB::ExecuteQuery($query);
        } 

}


?>