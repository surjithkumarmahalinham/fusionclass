<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 10-07-2018
# DESCRIPTION  : FUS_CRACK_USERS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CRACK_USERS extends DBObject {

 	var $FCU_ID;
	var $FCU_USERID;
	var $FCU_REGION;
	var $FCU_STATUS;
	var $FCU_CREATED_BY;
	var $FCU_CREATED_ON;
	var $FCU_UPDATED_BY;
	var $FCU_UPDATED_ON;

function FUS_CRACK_USERS($FCU_ID = null) { 

        parent::DBObject("FUS_CRACK_USERS", array("FCU_ID"));
        $result = array();
        if (null != $FCU_ID) {
            $this->FCU_ID = $FCU_ID;
            $result = $this->Load($this->FCU_ID);
        }
        return $result;

    }

function Load($FCU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCU_ID)))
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

        $result = $this->UpdateByPK(array($this->FCU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCU_ID);

        return $result;
    }

function Delete($FCU_ID = null) {
        if (null != $FCU_ID) {
            $result = $this->DeleteByPK(array($FCU_ID), $rowsDeleted);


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
	"FCU_ID",
	"FCU_USERID",
	"FCU_REGION",
	"FCU_STATUS",
	"FCU_CREATED_BY",
	"FCU_CREATED_ON",
	"FCU_UPDATED_BY",
	"FCU_UPDATED_ON",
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