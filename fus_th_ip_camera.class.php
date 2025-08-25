<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 27-04-2016
# DESCRIPTION  : FUS_TH_IP_CAMERA

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_TH_IP_CAMERA extends DBObject {

 	var $FTIC_ID;
	var $FTIC_FACILITY_ID;
	var $FTIC_CAM_IP;
	var $FTIC_CAM_SNO;
	var $FTIC_UID;
	var $FTIC_PWD;
	var $FTIC_ATTR1;
	var $FTIC_CREATED_BY;
	var $FTIC_CREATED_ON;
	var $FTIC_UPDATED_BY;
	var $FTIC_UPDATED_ON;

function FUS_TH_IP_CAMERA($FTIC_ID = null) { 

        parent::DBObject("FUS_TH_IP_CAMERA", array("FTIC_ID"));
        $result = array();
        if (null != $FTIC_ID) {
            $this->FTIC_ID = $FTIC_ID;
            $result = $this->Load($this->FTIC_ID);
        }
        return $result;

    }

function Load($FTIC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FTIC_ID)))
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

        $result = $this->UpdateByPK(array($this->FTIC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FTIC_ID);

        return $result;
    }

function Delete($FTIC_ID = null) {
        if (null != $FTIC_ID) {
            $result = $this->DeleteByPK(array($FTIC_ID), $rowsDeleted);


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
	"FTIC_ID",
	"FTIC_FACILITY_ID",
	"FTIC_CAM_IP",
	"FTIC_CAM_SNO",
	"FTIC_UID",
	"FTIC_PWD",
	"FTIC_ATTR1",
	"FTIC_CREATED_BY",
	"FTIC_CREATED_ON",
	"FTIC_UPDATED_BY",
	"FTIC_UPDATED_ON",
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