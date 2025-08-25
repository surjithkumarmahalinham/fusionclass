<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 22-05-2020
# DESCRIPTION  : FUS_CONN_IR_API_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IR_API_LOG extends DBObject {

 	var $FCIAL_ID;
	var $FCI_ID;
	var $FCIAL_LINK_ID;
	var $FCIAL_API_RESPONSE;
	var $FCIAL_CREATED_BY;
	var $FCIAL_CREATED_ON;
	var $FCIAL_REMARKS;
        var $FCIAL_REQ_ID;

function FUS_CONN_IR_API_LOG($FCIAL_ID = null) { 

        parent::DBObject("FUS_CONN_IR_API_LOG", array("FCIAL_ID"));
        $result = array();
        if (null != $FCIAL_ID) {
            $this->FCIAL_ID = $FCIAL_ID;
            $result = $this->Load($this->FCIAL_ID);
        }
        return $result;

    }

function Load($FCIAL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIAL_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIAL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIAL_ID);

        return $result;
    }

function Delete($FCIAL_ID = null) {
        if (null != $FCIAL_ID) {
            $result = $this->DeleteByPK(array($FCIAL_ID), $rowsDeleted);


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
	"FCIAL_ID",
	"FCI_ID",
	"FCIAL_LINK_ID",
	"FCIAL_API_RESPONSE",
	"FCIAL_CREATED_BY",
	"FCIAL_CREATED_ON",
	"FCIAL_REMARKS",
        "FCIAL_REQ_ID"  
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
} 