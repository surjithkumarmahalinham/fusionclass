<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 12-03-2018
# DESCRIPTION  : FUSION_APEX_USER

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUSION_APEX_USER extends DBObject {

 	var $FAU_ID;
	var $USER_NAME;
	var $ACTIVE_STATUS;
	var $CREATED_BY;
	var $CREATED_ON;
	var $MODIFIED_BY;
	var $MODIFIED_ON;

function FUSION_APEX_USER($FAU_ID = null) { 

        parent::DBObject("FUSION_APEX_USER", array("FAU_ID"));
        $result = array();
        if (null != $FAU_ID) {
            $this->FAU_ID = $FAU_ID;
            $result = $this->Load($this->FAU_ID);
        }
        return $result;

    }

function Load($FAU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FAU_ID)))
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

        $result = $this->UpdateByPK(array($this->FAU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FAU_ID);

        return $result;
    }

function Delete($FAU_ID = null) {
        if (null != $FAU_ID) {
            $result = $this->DeleteByPK(array($FAU_ID), $rowsDeleted);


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
	"FAU_ID",
	"USER_NAME",
	"ACTIVE_STATUS",
	"CREATED_BY",
	"CREATED_ON",
	"MODIFIED_BY",
	"MODIFIED_ON",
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