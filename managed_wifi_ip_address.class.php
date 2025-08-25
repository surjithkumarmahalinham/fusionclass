<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 12-07-2017
# DESCRIPTION  : MANAGED_WIFI_IP_ADDRESS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class MANAGED_WIFI_IP_ADDRESS extends DBObject {

 	var $MWIA_ID;
	var $MWIA_IP_TYPE;
	var $MWIA_WIFI_AP_ID;
	var $MWIA_WIFI_AP_SERIAL;
	var $MWIA_WIFI_AP_NAME;
	var $MWIA_POE_IP;
	var $MWIA_POE_SERIAL;
	var $MWIA_POE_CONN_DETAILS;
	var $MWIA_FCI_ID;
	var $MWIA_CREATED_DATE;
	var $MWIA_CREATED_BY;
	var $MWIA_MODIFIED_DATE;
	var $MWIA_MODIFIED_BY;

function MANAGED_WIFI_IP_ADDRESS($MWIA_ID = null) { 

        parent::DBObject("MANAGED_WIFI_IP_ADDRESS", array("MWIA_ID"));
        $result = array();
        if (null != $MWIA_ID) {
            $this->MWIA_ID = $MWIA_ID;
            $result = $this->Load($this->MWIA_ID);
        }
        return $result;

    }

function Load($MWIA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($MWIA_ID)))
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

        $result = $this->UpdateByPK(array($this->MWIA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->MWIA_ID);

        return $result;
    }

function Delete($MWIA_ID = null) {
        if (null != $MWIA_ID) {
            $result = $this->DeleteByPK(array($MWIA_ID), $rowsDeleted);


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
	"MWIA_ID",
	"MWIA_IP_TYPE",
	"MWIA_WIFI_AP_ID",
	"MWIA_WIFI_AP_SERIAL",
	"MWIA_WIFI_AP_NAME",
	"MWIA_POE_IP",
	"MWIA_POE_SERIAL",
	"MWIA_POE_CONN_DETAILS",
	"MWIA_FCI_ID",
	"MWIA_CREATED_DATE",
	"MWIA_CREATED_BY",
	"MWIA_MODIFIED_DATE",
	"MWIA_MODIFIED_BY"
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