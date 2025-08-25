<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 16-10-2020
# DESCRIPTION  : FUS_BULK_PO_MAPPING

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_BULK_PO_MAPPING extends DBObject {

 	var $BULK_ID;
 	var $CUSTOMER;
 	var $BULK_REF;
	var $LINK_ID;
	var $FCI_ID;
	var $STATUS;
	var $CREATED_BY;
	var $CREATED_ON;
	var $MODIFIED_BY;
    var $MODIFIED_ON;
    var $CIRCUIT_ID;
    var $DONGLE_NO;
    var $SIM_NO;

function FUS_BULK_PO_MAPPING($BULK_ID = null) { 

        parent::DBObject("FUS_BULK_PO_MAPPING", array("BULK_ID"));
        $result = array();
        if (null != $BULK_ID) {
            $this->BULK_ID = $BULK_ID;
            $result = $this->Load($this->BULK_ID);
        }
        return $result;

    }

function Load($BULK_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($BULK_ID)))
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
		//print_r($this->GetValuesFromFields());
        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->BULK_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->BULK_ID);

        return $result;
    }

function Delete($BULK_ID = null) {
        if (null != $BULK_ID) {
            $result = $this->DeleteByPK(array($BULK_ID), $rowsDeleted);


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
	"BULK_ID",
	"CUSTOMER",
	"BULK_REF",
	"LINK_ID",
	"FCI_ID",
	"STATUS",
	"CREATED_BY",
	"CREATED_ON",
	"MODIFIED_BY",
    "MODIFIED_ON",
    "SIM_NO",
    "DONGLE_NO",
    "CIRCUIT_ID",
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