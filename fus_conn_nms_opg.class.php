<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 10-02-2020
# DESCRIPTION  : FUS_CONN_NMS_OPG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_NMS_OPG extends DBObject {

 	var $FCNO_ID;
	var $FCNO_ACCEPT_HOLD_DATE;
	var $FCNO_REMARKS;
	var $FCNO_CREATED_BY;
	var $FCNO_MODIFIED_BY;
	var $FCNO_CREATED_ON;
	var $FCNO_MODIFIED_ON;
	var $FCNO_FLOW_STATUS;
	var $FCNO_STATUS;
	var $FCNI_ID;
	var $FCNO_BILLING_BY;
	var $FCNO_BILLING_ON;

function FUS_CONN_NMS_OPG($FCNO_ID = null) { 

        parent::DBObject("FUS_CONN_NMS_OPG", array("FCNO_ID"));
        $result = array();
        if (null != $FCNO_ID) {
            $this->FCNO_ID = $FCNO_ID;
            $result = $this->Load($this->FCNO_ID);
        }
        return $result;

    }

function Load($FCNO_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCNO_ID)))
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

        $result = $this->UpdateByPK(array($this->FCNO_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCNO_ID);

        return $result;
    }

function Delete($FCNO_ID = null) {
        if (null != $FCNO_ID) {
            $result = $this->DeleteByPK(array($FCNO_ID), $rowsDeleted);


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
	"FCNO_ID",
	"FCNO_ACCEPT_HOLD_DATE",
	"FCNO_REMARKS",
	"FCNO_CREATED_BY",
	"FCNO_MODIFIED_BY",
	"FCNO_CREATED_ON",
	"FCNO_MODIFIED_ON",
	"FCNO_FLOW_STATUS",
	"FCNO_STATUS",
	"FCNI_ID",
	"FCNO_BILLING_BY",
	"FCNO_BILLING_ON",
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