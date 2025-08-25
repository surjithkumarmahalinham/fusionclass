<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 22-08-2017
# DESCRIPTION  : FUS_CONN_TELECOM_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_TELECOM_LOG extends DBObject {

 	var $FCTL_ID;
	var $FCTL_FCT_ID;
	var $FCTL_FCI_ID;
	var $FCTL_LINK_ID;
	var $FCTL_LINE_ID;
	var $FCTL_LINE_TYPE_ID;
	var $FCTL_HEADER_ID;
	var $FCTL_FEASIBILITY_ID;
	var $FCTL_ORDER_NUMBER;
	var $FCTL_BUCKET_STATUS;
	var $FCTL_STALE_STATUS;
	var $FCTL_TYPE;
	var $FCTL_REMARKS;
	var $FCTL_PREVIOUS_LM;
	var $FCTL_NEW_LM;
	var $FCTL_CREATED_ON;
	var $FCTL_CREATED_BY;

function FUS_CONN_TELECOM_LOG($FCTL_ID = null) { 

        parent::DBObject("FUS_CONN_TELECOM_LOG", array("FCTL_ID"));
        $result = array();
        if (null != $FCTL_ID) {
            $this->FCTL_ID = $FCTL_ID;
            $result = $this->Load($this->FCTL_ID);
        }
        return $result;

    }

function Load($FCTL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCTL_ID)))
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

        $result = $this->UpdateByPK(array($this->FCTL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCTL_ID);

        return $result;
    }

function Delete($FCTL_ID = null) {
        if (null != $FCTL_ID) {
            $result = $this->DeleteByPK(array($FCTL_ID), $rowsDeleted);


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
	"FCTL_ID",
	"FCTL_FCT_ID",
	"FCTL_FCI_ID",
	"FCTL_LINK_ID",
	"FCTL_LINE_ID",
	"FCTL_LINE_TYPE_ID",
	"FCTL_HEADER_ID",
	"FCTL_FEASIBILITY_ID",
	"FCTL_ORDER_NUMBER",
	"FCTL_BUCKET_STATUS",
	"FCTL_STALE_STATUS",
	"FCTL_TYPE",
	"FCTL_REMARKS",
	"FCTL_PREVIOUS_LM",
	"FCTL_NEW_LM",
	"FCTL_CREATED_ON",
	"FCTL_CREATED_BY",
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