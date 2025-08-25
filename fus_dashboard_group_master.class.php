<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-08-2015
# DESCRIPTION  : FUS_DASHBOARD_GROUP_MASTER

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_DASHBOARD_GROUP_MASTER extends DBObject {

 	var $FCDM_ID;
	var $FMM_MID;
	var $FSM_ID;
	var $FGM_GID;
	var $FCDM_CREATED_ON;
	var $FCDM_CREATED_BY;
	var $FCDM_UPDATED_ON;
	var $FCDM_UPDATED_BY;
	var $FCDM_STATUS;
        var $FDM_DID; 

function FUS_DASHBOARD_GROUP_MASTER($FCDM_ID = null) { 

        parent::DBObject("FUS_DASHBOARD_GROUP_MASTER", array("FCDM_ID"));
        $result = array();
        if (null != $FCDM_ID) {
            $this->FCDM_ID = $FCDM_ID;
            $result = $this->Load($this->FCDM_ID);
        }
        return $result;

    }

function Load($FCDM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCDM_ID)))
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

        $result = $this->UpdateByPK(array($this->FCDM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCDM_ID);

        return $result;
    }

function Delete($FCDM_ID = null) {
        if (null != $FCDM_ID) {
            $result = $this->DeleteByPK(array($FCDM_ID), $rowsDeleted);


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
	"FCDM_ID",
	"FMM_MID",
	"FSM_ID",
	"FGM_GID",
	"FCDM_CREATED_ON",
	"FCDM_CREATED_BY",
	"FCDM_UPDATED_ON",
	"FCDM_UPDATED_BY",
	"FCDM_STATUS","FDM_DID"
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