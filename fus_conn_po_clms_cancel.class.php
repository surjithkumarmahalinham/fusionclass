<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 13-05-2021
# DESCRIPTION  : FUS_CONN_PO_CLMS_CANCEL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_CLMS_CANCEL extends DBObject {

 	var $FCPC_ID;
	var $FCCP_ID;
	var $FCPC_CREATED_BY;
	var $FCPC_CREATED_ON;
	var $FCPC_FCIID;
	var $FCPC_APP_LEV1_BY;
	var $FCPC_APP_LEV1_ON;
	var $FCPC_FLOW;
	var $FCPC_APP_LEV2_BY;
	var $FCPC_APP_LEV2_ON;
	var $FCPC_PO;
	var $FCPC_STATUS;
	var $FCPC_RSDE_REMARK;

function FUS_CONN_PO_CLMS_CANCEL($FCPC_ID = null) { 

        parent::DBObject("FUS_CONN_PO_CLMS_CANCEL", array("FCPC_ID"));
        $result = array();
        if (null != $FCPC_ID) {
            $this->FCPC_ID = $FCPC_ID;
            $result = $this->Load($this->FCPC_ID);
        }
        return $result;

    }

function Load($FCPC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPC_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPC_ID);

        return $result;
    }

function Delete($FCPC_ID = null) {
        if (null != $FCPC_ID) {
            $result = $this->DeleteByPK(array($FCPC_ID), $rowsDeleted);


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
	"FCPC_ID",
	"FCCP_ID",
	"FCPC_CREATED_BY",
	"FCPC_CREATED_ON",
	"FCPC_FCIID",
	"FCPC_APP_LEV1_BY",
	"FCPC_APP_LEV1_ON",
	"FCPC_FLOW",
	"FCPC_APP_LEV2_BY",
	"FCPC_APP_LEV2_ON",
	"FCPC_PO",
	"FCPC_STATUS",
	"FCPC_RSDE_REMARK",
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