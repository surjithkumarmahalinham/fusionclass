<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 02-03-2015
# DESCRIPTION  : FUS_CONN_NMS_PORT
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_NMS_PORT extends DBObject {

 	var $FCNP_ID;
	var $FCNP_FCI_ID;
	var $FCNP_START_TIME;
	var $FCNP_END_TIME;
	var $FCNP_USERNAME;
	var $FCNP_PASSWORD;
	var $FCNP_ENABLED_PASSWORD;
	var $FCNP_HO_NAME;
	var $FCNP_PHONE;
	var $FCNP_EMAIL;
	var $FCNP_L1_NAME;
	var $FCNP_L1_PHONE;
	var $FCNP_L1_EMAIL;
	var $FCNP_HO_SOL_DOC;
	var $FCNP_MANAGED_IP;
	var $FCNP_POLL_IP;
	var $FCNP_SNMP_CONFIG;
	var $FCNP_MAKE;
	var $FCNP_SERIAL_NO;
	var $FCNP_INTERFACE;
	var $FCNP_MANAGED_CUS;
	var $FCNP_CREATED_BY;
	var $FCNP_CREATED_ON;
	var $FCNP_MODIFIED_BY;
	var $FCNP_MODIFIED_ON;
	var $FCNP_ACTIVE_STATUS;
	var $FCNP_NMS_HAND_REM;
	var $FCNP_CONFIG_LOGS;

function FUS_CONN_NMS_PORT($FCNP_ID = null) { 

        parent::DBObject("FUS_CONN_NMS_PORT", array("FCNP_ID"));

        if (null != $FCNP_ID) {
            $this->FCNP_ID = $FCNP_ID;
            $result = $this->Load($this->FCNP_ID);
        }
        return $result;

    }

function Load($FCNP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCNP_ID)))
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

        $result = $this->UpdateByPK(array($this->FCNP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCNP_ID);

        return $result;
    }

function Delete($FCNP_ID = null) {
        if (null != $FCNP_ID) {
            $result = $this->DeleteByPK(array($FCNP_ID), $rowsDeleted);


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
	"FCNP_ID",
	"FCNP_FCI_ID",
	"FCNP_START_TIME",
	"FCNP_END_TIME",
	"FCNP_USERNAME",
	"FCNP_PASSWORD",
	"FCNP_ENABLED_PASSWORD",
	"FCNP_HO_NAME",
	"FCNP_PHONE",
	"FCNP_EMAIL",
	"FCNP_L1_NAME",
	"FCNP_L1_PHONE",
	"FCNP_L1_EMAIL",
	"FCNP_HO_SOL_DOC",
	"FCNP_MANAGED_IP",
	"FCNP_POLL_IP",
	"FCNP_SNMP_CONFIG",
	"FCNP_MAKE",
	"FCNP_SERIAL_NO",
	"FCNP_INTERFACE",
	"FCNP_MANAGED_CUS",
	"FCNP_CREATED_BY",
	"FCNP_CREATED_ON",
	"FCNP_MODIFIED_BY",
	"FCNP_MODIFIED_ON",
	"FCNP_ACTIVE_STATUS",
	"FCNP_NMS_HAND_REM",
	"FCNP_CONFIG_LOGS"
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