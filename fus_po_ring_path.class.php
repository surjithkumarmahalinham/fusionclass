<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 06-11-2020
# DESCRIPTION  : FUS_PO_RING_PATH

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_PO_RING_PATH extends DBObject {

 	var $FPR_RING_ID;
	var $FPR_RING_REF;
	var $FPR_LINK_ID;
	var $FPR_ORDER_NO;
	var $FPR_FCI_ID;
	var $FPR_STATUS;
	var $FPR_CREATED_BY;
	var $FPR_CREATED_ON;
	var $FPR_MODIFIED_BY;
	var $FPR_MODIFIED_ON;
	var $FPR_FROM_LOCATION;
	var $FPR_TO_LOCATION;
	var $FPR_FROM_ADDRESS;
	var $FPR_TO_ADDRESS;
	var $FPR_BANDWIDTH;
    var $FPR_VENDOR;
    var $FPR_REF_LINK_ID;
    var $FPR_REF_FCI_ID;
    var $FPR_APPROVEL;
    Var $FPR_APPROVEL_STATUS;

function FUS_PO_RING_PATH($FPR_RING_ID = null) { 

        parent::DBObject("FUS_PO_RING_PATH", array("FPR_RING_ID"));
        $result = array();
        if (null != $FPR_RING_ID) {
            $this->FPR_RING_ID = $FPR_RING_ID;
            $result = $this->Load($this->FPR_RING_ID);
        }
        return $result;

    }

function Load($FPR_RING_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPR_RING_ID)))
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

        $result = $this->UpdateByPK(array($this->FPR_RING_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FPR_RING_ID);

        return $result;
    }

function Delete($FPR_RING_ID = null) {
        if (null != $FPR_RING_ID) {
            $result = $this->DeleteByPK(array($FPR_RING_ID), $rowsDeleted);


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
	"FPR_RING_ID",
	"FPR_RING_REF",
	"FPR_LINK_ID",
	"FPR_ORDER_NO",
	"FPR_FCI_ID",
	"FPR_STATUS",
	"FPR_CREATED_BY",
	"FPR_CREATED_ON",
	"FPR_MODIFIED_BY",
	"FPR_MODIFIED_ON",
	"FPR_FROM_LOCATION",
	"FPR_TO_LOCATION",
	"FPR_FROM_ADDRESS",
	"FPR_TO_ADDRESS",
	"FPR_BANDWIDTH",
    "FPR_VENDOR",
    "FPR_REF_LINK_ID",
    "FPR_REF_FCI_ID",
    "FPR_APPROVEL",
    "FPR_APPROVEL_STATUS",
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