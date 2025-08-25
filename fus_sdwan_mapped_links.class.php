<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 11-10-2018
# DESCRIPTION  : FUS_SDWAN_MAPPED_LINKS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_SDWAN_MAPPED_LINKS extends DBObject {

 	var $FSML_ID;
	var $FSML_LINK_ID;
	var $FSML_LINK_TYPE;
	var $FSML_INTERFACE_NAME;
	var $FSML_PROVIDER_NAME;
	var $FSML_CIRCUIT_ID;
	var $FSML_MANAGED_SERVICE;
	var $FSML_WAN_TYPE;
	var $FSML_LASTMILE_TYPE;
	var $FSML_WAN_IP;
	var $FSML_WAN_GATEWAY;
	var $FSML_TERMINATED_IP;
    var $FSML_OVERALL_MOD; 
    var $FSML_OVERALL_MOD_BY;
    var $FSML_OVERALL_MOD_DATE; 
	var $FSML_ORDER_NUMBER; 
	var $FSML_HEADER_ID;

function FUS_SDWAN_MAPPED_LINKS($FSML_ID = null) { 

        parent::DBObject("FUS_SDWAN_MAPPED_LINKS", array("FSML_ID"));
        $result = array();
        if (null != $FSML_ID) {
            $this->FSML_ID = $FSML_ID;
            $result = $this->Load($this->FSML_ID);
        }
        return $result;

    }

function Load($FSML_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSML_ID)))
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
/* echo "<pre>"; 
echo "insert function"; 
var_dump($success);      
exit;  */  
        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FSML_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FSML_ID);

        return $result;
    }

function Delete($FSML_ID = null) {
        if (null != $FSML_ID) {
            $result = $this->DeleteByPK(array($FSML_ID), $rowsDeleted);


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
	"FSML_ID",
	"FSML_LINK_ID",
	"FSML_LINK_TYPE",
	"FSML_INTERFACE_NAME",
	"FSML_PROVIDER_NAME",
	"FSML_CIRCUIT_ID",
	"FSML_MANAGED_SERVICE",
	"FSML_WAN_TYPE",
	"FSML_LASTMILE_TYPE",
	"FSML_WAN_IP",
	"FSML_WAN_GATEWAY",
	"FSML_TERMINATED_IP",
    "FSML_OVERALL_MOD",
    "FSML_OVERALL_MOD_BY",
    "FSML_OVERALL_MOD_DATE",
	"FSML_ORDER_NUMBER",
	"FSML_HEADER_ID"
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