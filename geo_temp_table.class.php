<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 09-02-2021
# DESCRIPTION  : GEO_TEMP_TABLE

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class GEO_TEMP_TABLE extends DBObject {

 	var $GEO_ID;
	var $GEO_CITY;
	var $GEO_STATE;
	var $GEO_REGION;
	var $GEO_NODE;
	var $GEO_ADDRESS;
	var $GEO_LAT;
	var $GEO_LONG;
	var $GEO_MESS;
	var $GEO_DATE;

function GEO_TEMP_TABLE($GEO_ID = null) { 

        parent::DBObject("GEO_TEMP_TABLE", array("GEO_ID"));
        $result = array();
        if (null != $GEO_ID) {
            $this->GEO_ID = $GEO_ID;
            $result = $this->Load($this->GEO_ID);
        }
        return $result;

    }

function Load($GEO_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($GEO_ID)))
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

        $result = $this->UpdateByPK(array($this->GEO_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->GEO_ID);

        return $result;
    }

function Delete($GEO_ID = null) {
        if (null != $GEO_ID) {
            $result = $this->DeleteByPK(array($GEO_ID), $rowsDeleted);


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
	"GEO_ID",
	"GEO_CITY",
	"GEO_STATE",
	"GEO_REGION",
	"GEO_NODE",
	"GEO_ADDRESS",
	"GEO_LAT",
	"GEO_LONG",
	"GEO_MESS",
	"GEO_DATE",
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