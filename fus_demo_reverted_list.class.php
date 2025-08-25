<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 26-04-2017
# DESCRIPTION  : FUS_DEMO_REVERTED_LIST

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_DEMO_REVERTED_LIST extends DBObject {

 	var $FDRL_ID;
	var $FDRL_COO_APPROVAL_FILE;
	var $FDRL_PRE_END_DATE;
	var $FDRL_NEW_END_DATE;
	var $FDRL_REMARKS;
	var $FDRL_CREATED_BY;
	var $FDRL_CREATED_ON;
	var $FDRL_DEMO_ID;

function FUS_DEMO_REVERTED_LIST($FDRL_ID = null) { 

        parent::DBObject("FUS_DEMO_REVERTED_LIST", array("FDRL_ID"));
        $result = array();
        if (null != $FDRL_ID) {
            $this->FDRL_ID = $FDRL_ID;
            $result = $this->Load($this->FDRL_ID);
        }
        return $result;

    }

function Load($FDRL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FDRL_ID)))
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

        $result = $this->UpdateByPK(array($this->FDRL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FDRL_ID);

        return $result;
    }

function Delete($FDRL_ID = null) {
        if (null != $FDRL_ID) {
            $result = $this->DeleteByPK(array($FDRL_ID), $rowsDeleted);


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
	"FDRL_ID",
	"FDRL_COO_APPROVAL_FILE",
	"FDRL_PRE_END_DATE",
	"FDRL_NEW_END_DATE",
	"FDRL_REMARKS",
	"FDRL_CREATED_BY",
	"FDRL_CREATED_ON",
	"FDRL_DEMO_ID",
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