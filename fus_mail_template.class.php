<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 22-05-2018
# DESCRIPTION  : FUS_MAIL_TEMPLATE

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_MAIL_TEMPLATE extends DBObject {

 	var $FUSM_ID;
	var $FUSM_MESSAGE;
	var $FUSM_STATUS;
	var $FUSM_CREATED_ON;
	var $FUSM_CREATED_BY;
	var $FUSM_TITLE;

function FUS_MAIL_TEMPLATE($FUSM_ID = null) { 

        parent::DBObject("FUS_MAIL_TEMPLATE", array("FUSM_ID"));
        $result = array();
        if (null != $FUSM_ID) {
            $this->FUSM_ID = $FUSM_ID;
            $result = $this->Load($this->FUSM_ID);
        }
        return $result;

    }

function Load($FUSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUSM_ID)))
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

        $result = $this->UpdateByPK(array($this->FUSM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUSM_ID);

        return $result;
    }

function Delete($FUSM_ID = null) {
        if (null != $FUSM_ID) {
            $result = $this->DeleteByPK(array($FUSM_ID), $rowsDeleted);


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
	"FUSM_ID",
	"FUSM_MESSAGE",
	"FUSM_STATUS",
	"FUSM_CREATED_ON",
	"FUSM_CREATED_BY",
	"FUSM_TITLE",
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