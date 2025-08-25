 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 03-11-2014
# DESCRIPTION  : FUS_CONN_PO_IR

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_IR extends DBObject {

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

function FUS_CONN_PO_IR($FCPI_ID = null) { 

        parent::DBObject("FUS_CONN_PO_IR", array("FCPI_ID"));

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

        $valuesArrays = array_filter($valuesArray, 'strlen');
        $result = $this->UpdateByPK(array($this->FCPI_ID), $valuesArrays, $rowsUpdated);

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
        "FCPI_CIRCUIT_ID"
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
	"required,FCCP_ID,This field is required",
	"required,FCPI_LINK_ID,This field is required",
	"required,FCCP_CLM_ID,This field is required",
	"required,FCPI_COMMISION_DATE,This field is required",
	"required,FCPI_DOCUMENT_NAME,This field is required",
	"required,FCPI_DOCUMENT_TYPE,This field is required",
	"required,FCPI_TEMP_NAME,This field is required",
	"required,FCPI_CREATED_ON,This field is required",
	"required,FCPI_CREATED_BY,This field is required",
	"required,FCPI_CREATED_REMARKS,This field is required",
	"required,FCPI_STATUS,This field is required",
	"required,FCPI_APPROVED_BY,This field is required",
	"required,FCPI_APPROVED_ON,This field is required",
	"required,FCPI_APPROVED_REMARKS,This field is required",
 );
    }
} 