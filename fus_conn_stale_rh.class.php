<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 05-09-2014
# DESCRIPTION  : FUS_CONN_STALE_RH

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_STALE_RH extends DBObject {

 	var $FCSR_ID;
	var $FCSR_REGION;
	var $FCSR_STATE;
	var $FCSR_EMAIL_ID;
	var $FCSR_ATTR1;
	var $FCSR_ATTR2;
	var $FCSR_ACTIVE_STATUS;
	var $FCSR_CREATED_BY;
	var $FCSR_CREATED_ON;
	var $FCSR_UPDATED_BY;
	var $FCSR_UPDATED_ON;

function FUS_CONN_STALE_RH($FCSR_ID = null) { 

        parent::DBObject("FUS_CONN_STALE_RH", array("FCSR_ID"));

        if (null != $FCSR_ID) {
            $this->FCSR_ID = $FCSR_ID;
            $result = $this->Load($this->FCSR_ID);
        }
        return $result;

    }

function Load($FCSR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSR_ID)))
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

        $result = $this->UpdateByPK(array($this->FCSR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCSR_ID);

        return $result;
    }

function Delete($FCSR_ID = null) {
        if (null != $FCSR_ID) {
            $result = $this->DeleteByPK(array($FCSR_ID), $rowsDeleted);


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
	"FCSR_ID",
	"FCSR_REGION",
	"FCSR_STATE",
	"FCSR_EMAIL_ID",
	"FCSR_ATTR1",
	"FCSR_ATTR2",
	"FCSR_ACTIVE_STATUS",
	"FCSR_CREATED_BY",
	"FCSR_CREATED_ON",
	"FCSR_UPDATED_BY",
	"FCSR_UPDATED_ON",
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

 function validateRules(){
        return array(
	"required,FCSR_REGION,This field is required",
	"required,FCSR_STATE,This field is required",
	"required,FCSR_EMAIL_ID,This field is required",
	"required,FCSR_ATTR1,This field is required",
	"required,FCSR_ATTR2,This field is required",
	"required,FCSR_ACTIVE_STATUS,This field is required",
	"required,FCSR_CREATED_BY,This field is required",
	"required,FCSR_CREATED_ON,This field is required",
	"required,FCSR_UPDATED_BY,This field is required",
	"required,FCSR_UPDATED_ON,This field is required",
 );
    }
} 