 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 25-11-2014
# DESCRIPTION  : FUS_CONN_PO_SCHEDULE

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_SCHEDULE extends DBObject {

 	var $FCPS_ID;
	var $FCCP_ID;
	var $CLM_ID;
	var $FCPS_OTC;
	var $FCPS_ARC;
	var $FCPS_HWC;
	var $FCPS_AMOUNT;
	var $FCPS_PAYMENT_TYPES;
	var $FCPS_STATUS;
	var $FCPS_CREATED_BY;
	var $FCPS_CREATED_ON;
	var $FCPS_UPDATED_BY;
	var $FCPS_UPDATED_ON;
	var $FCPS_FROM_DATE;
	var $FCPS_TO_DATE;
	var $FCPS_INVOICE_NUMBER;
	var $FCPS_INVOICE_DATE;
	var $FCPS_SERIAL_NO;
        var $FCPS_APPROVAL_STATUS;
        var $FCPS_AC;
        var $FCPS_INVOICE_TYPE;
        var $FCPS_AP;
        var $FCPS_SCHE_REMARKS;
        var $FCPS_CLM_ID;
        var $FCPS_ADV_PAYMENT_TYPE;
        var $FCPS_OLD_INVOICE_NUMBER;
        var $FCPS_PO_NUMBER;

function FUS_CONN_PO_SCHEDULE($FCPS_ID = null) { 

        parent::DBObject("FUS_CONN_PO_SCHEDULE", array("FCPS_ID"));

        if (null != $FCPS_ID) {
            $this->FCPS_ID = $FCPS_ID;
            $result = $this->Load($this->FCPS_ID);
        }
        return $result;

    }

function Load($FCPS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPS_ID)))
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
        $result = $this->UpdateByPK(array($this->FCPS_ID), $valuesArrays, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPS_ID);

        return $result;
    }

function Delete($FCPS_ID = null) {
        if (null != $FCPS_ID) {
            $result = $this->DeleteByPK(array($FCPS_ID), $rowsDeleted);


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
	"FCPS_ID",
	"FCCP_ID",
	"CLM_ID",
	"FCPS_OTC",
	"FCPS_ARC",
	"FCPS_HWC",
	"FCPS_AMOUNT",
	"FCPS_PAYMENT_TYPES",
	"FCPS_STATUS",
	"FCPS_CREATED_BY",
	"FCPS_CREATED_ON",
	"FCPS_UPDATED_BY",
	"FCPS_UPDATED_ON",
	"FCPS_FROM_DATE",
	"FCPS_TO_DATE",
	"FCPS_INVOICE_NUMBER",
	"FCPS_INVOICE_DATE",
	"FCPS_SERIAL_NO",
        "FCPS_APPROVAL_STATUS",
        "FCPS_AC",
        "FCPS_INVOICE_TYPE",
                "FCPS_AP","FCPS_SCHE_REMARKS","FCPS_CLM_ID","FCPS_ADV_PAYMENT_TYPE",
                "FCPS_OLD_INVOICE_NUMBER","FCPS_PO_NUMBER"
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