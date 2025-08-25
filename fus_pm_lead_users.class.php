<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 03-07-2018
# DESCRIPTION  : FUS_PM_LEAD_USERS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_PM_LEAD_USERS extends DBObject {

 	var $FPLU_ID;
	var $FPLU_REGION;
	var $FPLU_PM_LEAD_NAME;
	var $FPLU_PM_USERS;
	var $FPLU_STATUS;
	var $FPLU_CREATED_BY;
	var $FPLU_CREATED_ON;
	var $FPLU_MODIFIED_BY;
	var $FPLU_MODIFIED_ON;

function FUS_PM_LEAD_USERS($FPLU_ID = null) { 

        parent::DBObject("FUS_PM_LEAD_USERS", array("FPLU_ID"));
        $result = array();
        if (null != $FPLU_ID) {
            $this->FPLU_ID = $FPLU_ID;
            $result = $this->Load($this->FPLU_ID);
        }
        return $result;

    }

function Load($FPLU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPLU_ID)))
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

        $result = $this->UpdateByPK(array($this->FPLU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FPLU_ID);

        return $result;
    }

function Delete($FPLU_ID = null) {
        if (null != $FPLU_ID) {
            $result = $this->DeleteByPK(array($FPLU_ID), $rowsDeleted);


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
	"FPLU_ID",
	"FPLU_REGION",
	"FPLU_PM_LEAD_NAME",
	"FPLU_PM_USERS",
	"FPLU_STATUS",
	"FPLU_CREATED_BY",
	"FPLU_CREATED_ON",
	"FPLU_MODIFIED_BY",
	"FPLU_MODIFIED_ON",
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