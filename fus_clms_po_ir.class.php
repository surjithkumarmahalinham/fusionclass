<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 26-05-2021
# DESCRIPTION  : FUS_CLMS_PO_IR

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CLMS_PO_IR extends DBObject {

 	var $FCPI_ID;
	var $FCCP_ID;
	var $FCPI_LINK_ID;
	var $FCCP_CLM_ID;
	var $FCPI_COMMISION_DATE;
	var $FCPI_DOCUMENT_NAME;
	var $FCPI_DOCUMENT_TYPE;
	var $FCPI_TEMP_NAME;
	var $FCPI_CREATED_ON;
	var $FCPI_CREATED_BY;
	var $FCPI_CREATED_REMARKS;
	var $FCPI_STATUS;
	var $FCPI_APPROVED_BY;
	var $FCPI_APPROVED_ON;
	var $FCPI_APPROVED_REMARKS;
	var $FCPI_CIRCUIT_ID;
	//var $FCPI_RETAIN_DAYS;
	var $FCPI_GENERATE_DATE; // added by Ayyanar -02-06-2023
	var $UPDATE_FLAG;
	var $FCPI_MODIFIED_ON;
    var $FCPI_MODIFIED_BY;

function FUS_CLMS_PO_IR($FCPI_ID = null) { 

        parent::DBObject("FUS_CLMS_PO_IR", array("FCPI_ID"));
        $result = array();
        if (null != $FCPI_ID) {
            $this->FCPI_ID = $FCPI_ID;
            $result = $this->Load($this->FCPI_ID);
        }
        return $result;

    }

function Load($FCPI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPI_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPI_ID);

        return $result;
    }

function Delete($FCPI_ID = null) {
        if (null != $FCPI_ID) {
            $result = $this->DeleteByPK(array($FCPI_ID), $rowsDeleted);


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
	"FCPI_ID",
	"FCCP_ID",
	"FCPI_LINK_ID",
	"FCCP_CLM_ID",
	"FCPI_COMMISION_DATE",
	"FCPI_DOCUMENT_NAME",
	"FCPI_DOCUMENT_TYPE",
	"FCPI_TEMP_NAME",
	"FCPI_CREATED_ON",
	"FCPI_CREATED_BY",
	"FCPI_CREATED_REMARKS",
	"FCPI_STATUS",
	"FCPI_APPROVED_BY",
	"FCPI_APPROVED_ON",
	"FCPI_APPROVED_REMARKS",
	"FCPI_CIRCUIT_ID",
	//"FCPI_RETAIN_DAYS",
	"FCPI_GENERATE_DATE", // added by Ayyanar -02-06-2023
	"UPDATE_FLAG",
	"FCPI_MODIFIED_ON",
    "FCPI_MODIFIED_BY"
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