<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 22-05-2020
# DESCRIPTION  : FUS_CONN_IR_DOC_SIGN

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IR_DOC_SIGN extends DBObject {

 	var $FCIDS_ID;
	var $FCI_ID;
	var $FCIDS_LINK_ID;
	var $FCIDS_FILE_NAME;
	var $FCIDS_API_RESPONSE;
	var $FCIDS_STATUS;
	var $FCIDS_CREATED_BY;
	var $FCIDS_CREATED_ON;
	var $FCIDS_CUST_EMAIL;
	var $FCIDS_ATTRIBUTE1;
	var $FCIDS_ATTRIBUTE2;
	var $FCIDS_ATTRIBUTE3;
	var $FCIDS_ATTRIBUTE4;
	var $FCIDS_ATTRIBUTE5;
        var $FCIDS_REQ_ID;

function FUS_CONN_IR_DOC_SIGN($FCIDS_ID = null) { 

        parent::DBObject("FUS_CONN_IR_DOC_SIGN", array("FCIDS_ID"));
        $result = array();
        if (null != $FCIDS_ID) {
            $this->FCIDS_ID = $FCIDS_ID;
            $result = $this->Load($this->FCIDS_ID);
        }
        return $result;

    }

function Load($FCIDS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIDS_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIDS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIDS_ID);

        return $result;
    }

function Delete($FCIDS_ID = null) {
        if (null != $FCIDS_ID) {
            $result = $this->DeleteByPK(array($FCIDS_ID), $rowsDeleted);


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
	"FCIDS_ID",
	"FCI_ID",
	"FCIDS_LINK_ID",
	"FCIDS_FILE_NAME",
	"FCIDS_API_RESPONSE",
	"FCIDS_STATUS",
	"FCIDS_CUST_EMAIL",
	"FCIDS_CREATED_BY",
	"FCIDS_CREATED_ON",
	"FCIDS_ATTRIBUTE1",
	"FCIDS_ATTRIBUTE2",
	"FCIDS_ATTRIBUTE3",
	"FCIDS_ATTRIBUTE4",
	"FCIDS_ATTRIBUTE5",
        "FCIDS_REQ_ID"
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