<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 03-09-2014
# DESCRIPTION  : FUS_CONN_STALE_ALPARTNERS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_STALE_ALPARTNERS extends DBObject {

 	var $FCSA_ID;
	var $FCSA_PARTNER_NAME;
	var $FCSA_PARTNER_ID;
	var $FCSA_PERSON_ID;
	var $FCSA_ATTR1;
	var $FCSA_ACTIVE_STATUS;
	var $FCSA_CREATED_BY;
	var $FCSA_CREATED_ON;
	var $FCSA_UPDATED_BY;
	var $FCSA_UPDATED_ON;

function FUS_CONN_STALE_ALPARTNERS($FCSA_ID = null) { 

        parent::DBObject("FUS_CONN_STALE_ALPARTNERS", array("FCSA_ID"));

        if (null != $FCSA_ID) {
            $this->FCSA_ID = $FCSA_ID;
            $result = $this->Load($this->FCSA_ID);
        }
        return $result;

    }

function Load($FCSA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSA_ID)))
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

        $result = $this->UpdateByPK(array($this->FCSA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCSA_ID);

        return $result;
    }

function Delete($FCSA_ID = null) {
        if (null != $FCSA_ID) {
            $result = $this->DeleteByPK(array($FCSA_ID), $rowsDeleted);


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
	"FCSA_ID",
	"FCSA_PARTNER_NAME",
	"FCSA_PARTNER_ID",
	"FCSA_PERSON_ID",
	"FCSA_ATTR1",
	"FCSA_ACTIVE_STATUS",
	"FCSA_CREATED_BY",
	"FCSA_CREATED_ON",
	"FCSA_UPDATED_BY",
	"FCSA_UPDATED_ON",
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
	"required,FCSA_PARTNER_NAME,This field is required",
	"required,FCSA_PARTNER_ID,This field is required",
	"required,FCSA_PERSON_ID,This field is required",
	"required,FCSA_ATTR1,This field is required",
	"required,FCSA_ACTIVE_STATUS,This field is required",
	"required,FCSA_CREATED_BY,This field is required",
	"required,FCSA_CREATED_ON,This field is required",
	"required,FCSA_UPDATED_BY,This field is required",
	"required,FCSA_UPDATED_ON,This field is required",
 );
    }
} 