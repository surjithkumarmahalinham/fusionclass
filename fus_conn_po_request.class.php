<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 24-07-2015
# DESCRIPTION  : FUS_CONN_PO_REQUEST

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_REQUEST extends DBObject {

 	var $FCPR_ID;
	var $FCI_ID;
	var $FCPR_LINK_ID;
	var $FCPR_TYPE;
	var $FCPR_DOC_NAME;
	var $FCPR_TMP_NAME;
	var $FCPR_DOC_TYPE;
	var $FCPR_DETAILS;
	var $FCPR_CREATED_ON;
	var $FCPR_CREATED_BY;
	var $FCPR_APPROVED_BY;
	var $FCPR_APPROVED_ON;
	var $FCPR_APPRVED_REMARKS;
	var $FCPR_UPDATED_BY;
	var $FCPR_UPDATED_ON;
        var $FCPR_STATUS;

function FUS_CONN_PO_REQUEST($FCPR_ID = null) { 

        parent::DBObject("FUS_CONN_PO_REQUEST", array("FCPR_ID"));
        $result = array();
        if (null != $FCPR_ID) {
            $this->FCPR_ID = $FCPR_ID;
            $result = $this->Load($this->FCPR_ID);
        }
        return $result;

    }

function Load($FCPR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPR_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPR_ID);

        return $result;
    }

function Delete($FCPR_ID = null) {
        if (null != $FCPR_ID) {
            $result = $this->DeleteByPK(array($FCPR_ID), $rowsDeleted);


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
	"FCPR_ID",
	"FCI_ID",
	"FCPR_LINK_ID",
	"FCPR_TYPE",
	"FCPR_DOC_NAME",
	"FCPR_TMP_NAME",
	"FCPR_DOC_TYPE",
	"FCPR_DETAILS",
	"FCPR_CREATED_ON",
	"FCPR_CREATED_BY",
	"FCPR_APPROVED_BY",
	"FCPR_APPROVED_ON",
	"FCPR_APPRVED_REMARKS",
	"FCPR_UPDATED_BY",
	"FCPR_UPDATED_ON",
                "FCPR_STATUS"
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