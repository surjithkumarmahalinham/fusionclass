<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 12-06-2019
# DESCRIPTION  : FUS_CONN_NNA_POINT

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_NNA_POINT extends DBObject {

 	var $FCNP_ID;
	var $FCNP_NNA_POINT_NAME;
	var $FCNP_NNA_POINT_ADDRESS;
	var $FCNP_STATUS;
	var $FCNP_CREATED_BY;
	var $FCNP_CREATED_ON;
	var $FCNP_UPDATED_BY;
	var $FCNP_UPDATED_ON;

function FUS_CONN_NNA_POINT($FCNP_ID = null) { 

        parent::DBObject("FUS_CONN_NNA_POINT", array("FCNP_ID"));
        $result = array();
        if (null != $FCNP_ID) {
            $this->FCNP_ID = $FCNP_ID;
            $result = $this->Load($this->FCNP_ID);
        }
        return $result;

    }

function Load($FCNP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCNP_ID)))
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

        $result = $this->UpdateByPK(array($this->FCNP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCNP_ID);

        return $result;
    }

function Delete($FCNP_ID = null) {
        if (null != $FCNP_ID) {
            $result = $this->DeleteByPK(array($FCNP_ID), $rowsDeleted);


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
	"FCNP_ID",
	"FCNP_NNA_POINT_NAME",
	"FCNP_NNA_POINT_ADDRESS",
	"FCNP_STATUS",
	"FCNP_CREATED_BY",
	"FCNP_CREATED_ON",
	"FCNP_UPDATED_BY",
	"FCNP_UPDATED_ON",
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
	
	function getnnaPonit(){
		$query = "SELECT FCNP_ID,FCNP_NNA_POINT_NAME,FCNP_NNA_POINT_ADDRESS FROM FUS_CONN_NNA_POINT WHERE FCNP_STATUS = 'Y'";
		return DB::ExecuteQuery($query);
			
	}
	
	function LoadByNNA($nnaName){
		$query = "SELECT FCNP_ID,FCNP_NNA_POINT_NAME,FCNP_NNA_POINT_ADDRESS FROM FUS_CONN_NNA_POINT WHERE FCNP_STATUS = 'Y' AND FCNP_NNA_POINT_NAME = '".$nnaName."'";
		return DB::ExecuteQuery($query);
		
	}
	
	function LoadByEditNNA($FCNP_ID,$nnaName){
		$query = "SELECT FCNP_NNA_POINT_NAME FROM FUS_CONN_NNA_POINT WHERE FCNP_STATUS = 'Y' AND FCNP_NNA_POINT_NAME = '".$nnaName."' and FCNP_ID!= '".$FCNP_ID."'";
		return DB::ExecuteQuery($query);
		
	}
	
	
} 