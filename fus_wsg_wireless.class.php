<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 13-12-2019
# DESCRIPTION  : FUS_WSG_WIRELESS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_WSG_WIRELESS extends DBObject {

 	var $FWW_ID;
	var $FWW_VISIT_DATE;
	var $FWW_BASE_DATE;
	var $FWW_DEPLOYEMENT_DATE;
	var $FWW_READ_BY;
	var $FWW_REASON;
	var $FWW_REMARKS;
	var $FWW_MODIFIED_ON;
	var $FWW_MODIFIED_BY;
	var $FWW_CREATED_ON;
	var $FWW_CREATED_BY;
	var $FWW_FCI_ID;
        var $FWW_LEVEL;
        var $FWW_LINK_ID;

function FUS_WSG_WIRELESS($FWW_ID = null) { 

        parent::DBObject("FUS_WSG_WIRELESS", array("FWW_ID"));
        $result = array();
        if (null != $FWW_ID) {
            $this->FWW_ID = $FWW_ID;
            $result = $this->Load($this->FWW_ID);
        }
        return $result;

    }

function Load($FWW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FWW_ID)))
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

        $result = $this->UpdateByPK(array($this->FWW_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FWW_ID);

        return $result;
    }

function Delete($FWW_ID = null) {
        if (null != $FWW_ID) {
            $result = $this->DeleteByPK(array($FWW_ID), $rowsDeleted);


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
	"FWW_ID",
	"FWW_VISIT_DATE",
	"FWW_BASE_DATE",
	"FWW_DEPLOYEMENT_DATE",
	"FWW_READ_BY",
	"FWW_REASON",
	"FWW_REMARKS",
	"FWW_MODIFIED_ON",
	"FWW_MODIFIED_BY",
	"FWW_CREATED_ON",
	"FWW_CREATED_BY",
	"FWW_FCI_ID",
          FWW_LEVEL,
        FWW_LINK_ID,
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