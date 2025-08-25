<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 30-07-2018
# DESCRIPTION  : FUS_PO_LINKTYPE_ITEMS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_PO_LINKTYPE_ITEMS extends DBObject {

 	var $FPLI_ID;
	var $FPLI_FCCP_ID;
	var $FPLI_LINK_TYPE;
	var $FPLI_DESCRIPTON;
	var $FPLI_SUB_PRODUCT;
	var $FPLI_AMOUNT;
	var $INVENTORY_ITEM_CODE;
	var $LINE_NUMBER;
	var $COMBINATION_ID;

function FUS_PO_LINKTYPE_ITEMS($FPLI_ID = null) { 

        parent::DBObject("FUS_PO_LINKTYPE_ITEMS", array("FPLI_ID"));
        $result = array();
        if (null != $FPLI_ID) {
            $this->FPLI_ID = $FPLI_ID;
            $result = $this->Load($this->FPLI_ID);
        }
        return $result;

    }

function Load($FPLI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPLI_ID)))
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

        $result = $this->UpdateByPK(array($this->FPLI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FPLI_ID);

        return $result;
    }

function Delete($FPLI_ID = null) {
        if (null != $FPLI_ID) {
            $result = $this->DeleteByPK(array($FPLI_ID), $rowsDeleted);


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
	"FPLI_ID",
	"FPLI_FCCP_ID",
	"FPLI_LINK_TYPE",
	"FPLI_DESCRIPTON",
	"FPLI_SUB_PRODUCT",
	"FPLI_AMOUNT", 
	"INVENTORY_ITEM_CODE","LINE_NUMBER","COMBINATION_ID"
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