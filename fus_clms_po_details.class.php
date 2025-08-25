<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 29-10-2020
# DESCRIPTION  : FUS_CLMS_PO_DETAILS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CLMS_PO_DETAILS extends DBObject {

 	var $FCI_ID;
	var $FCI_ITEM_TYPE;
	var $FCI_USER_ITEM_DESCRIPTION;
	var $FCI_UOM;
	var $FCI_QUANTITYP;
	var $FCI_RATE;
	var $FCI_PO_NUMBER;
	var $FCI_PO_STATUS;
	var $FCI_REVISION_NUM;
	var $FCI_PO_LINE_NO;
	var $FCI_PO_LINE_STATUS;
	var $FCI_BULKID;
    var $FCI_LINK_ID;
    var $FCI_ITEM_CODE;

function FUS_CLMS_PO_DETAILS($FCI_ID = null) { 

        parent::DBObject("FUS_CLMS_PO_DETAILS", array("FCI_ID"));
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
	"FCI_ITEM_TYPE",
	"FCI_USER_ITEM_DESCRIPTION",
	"FCI_UOM",
	"FCI_QUANTITYP",
	"FCI_RATE",
	"FCI_PO_NUMBER",
	"FCI_PO_STATUS",
	"FCI_REVISION_NUM",
	"FCI_PO_LINE_NO",
	"FCI_PO_LINE_STATUS",
	"FCI_BULKID",
    "FCI_LINK_ID",
    "FCI_ITEM_CODE",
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