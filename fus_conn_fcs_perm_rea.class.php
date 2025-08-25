<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 20-08-2015
# DESCRIPTION  : FUS_CONN_FCS_PERM_REA

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_FCS_PERM_REA extends DBObject {

 	var $FCFPR_ID;
	var $FCFPR_VALUE;
	var $FCFPR_ACTIVE_STATUS;
	var $FCFPR_CREATED_ON;
	var $FCFPR_CREATED_BY;
	var $FCFPR_MODIFIED_ON;
	var $FCFPR_MODIFIED_BY;

function FUS_CONN_FCS_PERM_REA($FCFPR_ID = null) { 

        parent::DBObject("FUS_CONN_FCS_PERM_REA", array("FCFPR_ID"));
        $result = array();
        if (null != $FCFPR_ID) {
            $this->FCFPR_ID = $FCFPR_ID;
            $result = $this->Load($this->FCFPR_ID);
        }
        return $result;

    }

function Load($FCFPR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCFPR_ID)))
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

        $result = $this->UpdateByPK(array($this->FCFPR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCFPR_ID);

        return $result;
    }

function Delete($FCFPR_ID = null) {
        if (null != $FCFPR_ID) {
            $result = $this->DeleteByPK(array($FCFPR_ID), $rowsDeleted);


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
			"FCFPR_ID",
			"FCFPR_VALUE",
			"FCFPR_ACTIVE_STATUS",
			"FCFPR_CREATED_ON",
			"FCFPR_CREATED_BY",
			"FCFPR_MODIFIED_ON",
			"FCFPR_MODIFIED_BY",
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