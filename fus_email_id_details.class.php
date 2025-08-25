<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 31-03-2016
# DESCRIPTION  : FUS_EMAIL_ID_DETAILS
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_EMAIL_ID_DETAILS extends DBObject {

 	var $FEID_ID;
	var $FEID_MODULE;
	var $FEID_GROUP;
	var $FEID_SENDER;
	var $FEID_RECEIVER;
	var $FEID_FLAG;
	var $FEID_TO;
	var $FEID_CC;
	var $FEID_ACTIVE_STATUS;
	var $FEID_CREATED_BY;
	var $FEID_CREATED_ON;
	var $FEID_REGION;
	var $FEID_BC;

function FUS_EMAIL_ID_DETAILS($FEID_ID = null) { 

        parent::DBObject("FUS_EMAIL_ID_DETAILS", array("FEID_ID"));
        $result = array();
        if (null != $FEID_ID) {
            $this->FEID_ID = $FEID_ID;
            $result = $this->Load($this->FEID_ID);
        }
        return $result;

    }

function Load($FEID_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FEID_ID)))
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

        $result = $this->UpdateByPK(array($this->FEID_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FEID_ID);

        return $result;
    }

function Delete($FEID_ID = null) {
        if (null != $FEID_ID) {
            $result = $this->DeleteByPK(array($FEID_ID), $rowsDeleted);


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
			"FEID_ID",
			"FEID_MODULE",
			"FEID_GROUP",
			"FEID_SENDER",
			"FEID_RECEIVER",
			"FEID_FLAG",
			"FEID_TO",
			"FEID_CC",
			"FEID_ACTIVE_STATUS",
			"FEID_CREATED_BY",
			"FEID_CREATED_ON",
			"FEID_REGION",
			"FEID_BC"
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