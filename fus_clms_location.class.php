<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 26-05-2021
# DESCRIPTION  : FUS_CLMS_LOCATION

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CLMS_LOCATION extends DBObject {

 	var $FCI_ID;
	var $SHIP_TO;
	var $BILL_TO;
	var $SUPPLIER_NAME;
	var $SUPPLIER_SITE;
	var $FCI_BULKID;
	var $FCI_LINK_ID;
	var $REF_ID;
	var $CREATED_BY;
	var $CREATED_ON;
	var $PO_NUMBER;
	var $INFRA_CLM_ID;
	var $PO_DATE;
	var $INFRA__PO_HDR_ID;
    var $HOLD_FLAG;
    var $RETAIN_DOC;
    var $RETAIN_FLAG;


function FUS_CLMS_LOCATION($FCI_ID = null) { 

        parent::DBObject("FUS_CLMS_LOCATION", array("FCI_ID"));
        $result = array();
        if (null != $FCI_ID) {
            $this->FCI_ID = $FCI_ID;
            $result = $this->Load($this->FCI_ID);
        }
        return $result;

    }

function Load($FCI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_ID)))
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

        $result = $this->UpdateByPK(array($this->FCI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCI_ID);

        return $result;
    }

function Delete($FCI_ID = null) {
        if (null != $FCI_ID) {
            $result = $this->DeleteByPK(array($FCI_ID), $rowsDeleted);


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
	"FCI_ID",
	"SHIP_TO",
	"BILL_TO",
	"SUPPLIER_NAME",
	"SUPPLIER_SITE",
	"FCI_BULKID",
	"FCI_LINK_ID",
	"REF_ID",
	"CREATED_BY",
	"CREATED_ON",
	"PO_NUMBER",
	"INFRA_CLM_ID",
	"PO_DATE",
	"INFRA__PO_HDR_ID",
    "HOLD_FLAG",
    "RETAIN_DOC",
    "RETAIN_FLAG"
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