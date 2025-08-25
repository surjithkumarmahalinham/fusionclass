<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 10-01-2020
# DESCRIPTION  : FUS_CONN_IMPL_BSO

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_BSO extends DBObject {

 	var $FBW_ID;
	var $FBW_CREATED_ON;
	var $FBW_MODIFIED_ON;
	var $FBW_MODIFIED_BY;
	var $FBW_CREATED_BY;
	var $FBW_ACTIVE_STATUS;
	var $FBW_DPLY_MODE;
	var $FBW_DPLY_TYPE;
	var $FBW_TWR_HEIGHT;
	var $FBW_TWR_PHOTO;
	var $FBW_TWR_DPLY_DATE;
	var $FBW_DELAY_REASONS;
	var $FBW_REMARKS;
	var $FBW_TWR_PHOTO1;
	var $FBW_TWR_PHOTO2;
	var $FBW_LINKID;

function FUS_CONN_IMPL_BSO($FBW_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_BSO", array("FBW_ID"));
        $result = array();
        if (null != $FBW_ID) {
            $this->FBW_ID = $FBW_ID;
            $result = $this->Load($this->FBW_ID);
        }
        return $result;

    }

function Load($FBW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FBW_ID)))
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

        $result = $this->UpdateByPK(array($this->FBW_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FBW_ID);

        return $result;
    }

function Delete($FBW_ID = null) {
        if (null != $FBW_ID) {
            $result = $this->DeleteByPK(array($FBW_ID), $rowsDeleted);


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
	"FBW_ID",
	"FBW_CREATED_ON",
	"FBW_MODIFIED_ON",
	"FBW_MODIFIED_BY",
	"FBW_CREATED_BY",
	"FBW_ACTIVE_STATUS",
	"FBW_DPLY_MODE",
	"FBW_DPLY_TYPE",
	"FBW_TWR_HEIGHT",
	"FBW_TWR_PHOTO",
	"FBW_TWR_DPLY_DATE",
	"FBW_DELAY_REASONS",
	"FBW_REMARKS",
	"FBW_TWR_PHOTO1",
	"FBW_TWR_PHOTO2",
	"FBW_LINKID",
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