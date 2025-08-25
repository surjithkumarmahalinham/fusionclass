<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 21-08-2019
# DESCRIPTION  : FUS_CONN_PMO_USERS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PMO_USERS extends DBObject {

	var $FCPU_ID;
 	var $FCPU_USERID;
	var $FCPU_ROLE;
	var $FCPU_STATUS;
	var $FCPU_CREATED_BY;
	var $FCPU_CREATED_ON;
	var $FCPU_UPDATED_BY;
	var $FCPU_UPDATED_ON;
	

function FUS_CONN_PMO_USERS($FCPU_ID = null) { 

        parent::DBObject("FUS_CONN_PMO_USERS", array("FCPU_ID"));
        $result = array();
        if (null != $FCPU_ID) {
            $this->FCPU_ID = $FCPU_ID;
            $result = $this->Load($this->FCPU_ID);
        }
        return $result;

    }

function Load($FCPU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPU_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPU_ID);

        return $result;
    }

function Delete($FCPU_ID = null) {
        if (null != $FCPU_ID) {
            $result = $this->DeleteByPK(array($FCPU_ID), $rowsDeleted);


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
	"FCPU_ID",		
	"FCPU_USERID",
	"FCPU_ROLE",
	"FCPU_STATUS",
	"FCPU_CREATED_BY",
	"FCPU_CREATED_ON",
	"FCPU_UPDATED_BY",
	"FCPU_UPDATED_ON"
	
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
	
	function existing_pm_users($userid){
		
		$res = DB::ExecuteQuery("SELECT FCPU_ID,FCPU_USERID,FCPU_ROLE FROM FUS_CONN_PMO_USERS WHERE FCPU_STATUS = 'Y' AND FCPU_USERID = '". strtolower($userid) ."'"); 
		return $res; 
		
	}

	
} 