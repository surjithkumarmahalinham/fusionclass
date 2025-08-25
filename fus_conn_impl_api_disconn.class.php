<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 19-05-2020
# DESCRIPTION  : FUS_CONN_IMPL_API_DISCONN

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_API_DISCONN extends DBObject {
    var $FUS_ID;
 	var $FUS_LINK_ID;
	var $FUS_DIS_STATUS;
	var $FUS_FLOW_STATUS;
	var $FUS_TICKET_NUM;
	var $FUS_DIS_API_MESSAGE;
	var $FUS_DIS_DATE;
	var $FUS_DIS_CRON_STATUS_UPADTED;
	var $FUS_DISCONNECTED_BY;
	var $FUS_DISCONNECTION_TYPE;
    var $FUS_DISCONNECTION_REMARK;
    VAR $FUS_CRONE_DATE;
    var $FUS_ACTIVE_STATUS;
    var $FUS_PEIP;
	var $FUS_PRECHECK_CMD;
	var $FUS_PRECHECK_RESPONSE;
	var $FUS_U_NEXTHOP;
    var $FUS_INST_ID;
	var $SR_STATUS;

function FUS_CONN_IMPL_API_DISCONN($FUS_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_API_DISCONN", array("FUS_ID"));
        $result = array();
        if (null != $FUS_ID) {
            $this->FUS_ID = $FUS_ID;
            $result = $this->Load($this->FUS_ID);
        }
        return $result;

    }

function Load($FUS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUS_ID)))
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

        $result = $this->UpdateByPK(array($this->FUS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUS_ID);

        return $result;
    }

function Delete($FUS_ID = null) {
        if (null != $FUS_ID) {
            $result = $this->DeleteByPK(array($FUS_ID), $rowsDeleted);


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
    "FUS_ID",
	"FUS_LINK_ID",
	"FUS_DIS_STATUS",
	"FUS_FLOW_STATUS",
	"FUS_TICKET_NUM",
	"FUS_DIS_API_MESSAGE",
	"FUS_DIS_DATE",
	"FUS_DIS_CRON_STATUS_UPADTED",
	"FUS_DISCONNECTED_BY",
	"FUS_DISCONNECTION_TYPE",
    "FUS_DISCONNECTION_REMARK",
    "FUS_CRONE_DATE",
    "FUS_ACTIVE_STATUS",
    "FUS_U_NEXTHOP",
    "FUS_PRECHECK_RESPONSE",
    "FUS_PRECHECK_CMD",
    "FUS_PEIP",
    "FUS_INST_ID",
	"SR_STATUS"
	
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