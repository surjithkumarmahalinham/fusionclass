<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 23-03-2018
# DESCRIPTION  : TAPCITY_PINCODE_MASTER

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class TAPCITY_PINCODE_MASTER extends DBObject {

 	
	var $TPM_ID;
	var $STATE;
	var $PINCODE;
	var $PIN_FLAG;


function TAPCITY_PINCODE_MASTER($TPM_ID = null) { 

        parent::DBObject("TAPCITY_PINCODE_MASTER", array("TPM_ID"));
        $result = array();
        if (null != $TPM_ID) {
            $this->TPM_ID = $TPM_ID;
            $result = $this->Load($this->TPM_ID);
        }
        return $result;

    }

function Load($TPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($TPM_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->TPM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->TPM_ID);

        return $result;
    }

function Delete($TPM_ID = null) {
        if (null != $TPM_ID) {
            $result = $this->DeleteByPK(array($TPM_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
	"TPM_ID",
	"STATE",
	"PINCODE",
	"PIN_FLAG"
           );
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
    
    function listPincode($state,$pincode){
        $query  =   "select STATE,PINCODE,PIN_FLAG from TAPCITY_PINCODE_MASTER where state = '". strtoupper($state)."' and PINCODE = '".trim($pincode)."'";
        $res = DB::ExecuteQuery($query);
        return $res;
        
    }
    
    function getStateCnt($state){
            $query  =   "SELECT DISTINCT
                                a.FUS_STATE as TM_S,b.STATE as TPM_S
                            FROM
                                FUS_CITY_STATE_REGION a
                                LEFT JOIN tapcity_pincode_master b ON a.FUS_STATE = b.state
                            WHERE
                                a.FUS_STATE = '". strtoupper($state)."' AND a.FUS_STATUS = 'Y'";
                return DB::ExecuteQuery($query);
        }
		// Added on 29-10-2018 //
	
	function LoadByPin($pincode)
	{
		
		$query = "SELECT PINCODE FROM TAPCITY_PINCODE_MASTER WHERE PINCODE='".$pincode."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByEditPin($TPM_ID,$pincode)
	{
		
		$query = "SELECT PINCODE FROM TAPCITY_PINCODE_MASTER WHERE PINCODE='".$pincode."' AND TPM_ID !='".$TPM_ID."'"; 
		
		return DB::ExecuteQuery($query);

	}

		//***************End***************//

		
} 