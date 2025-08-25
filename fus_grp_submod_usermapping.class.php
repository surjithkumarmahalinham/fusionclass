<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-08-2015
# DESCRIPTION  : FUS_GRP_SUBMOD_USERMAPPING

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_GRP_SUBMOD_USERMAPPING extends DBObject {

 	var $FGSU_ID;
	var $FSM_ID;
	var $FGSU_STATUS;
	var $FGSU_USER_ID;
	var $FGSU_CREATED_ON;
	var $FGSU_UPDATED_ON;
	var $FGSU_CREATED_BY;
	var $FGSU_UPDATED_BY;

function FUS_GRP_SUBMOD_USERMAPPING($FGSU_ID = null) { 

        parent::DBObject("FUS_GRP_SUBMOD_USERMAPPING", array("FGSU_ID"));
        $result = array();
        if (null != $FGSU_ID) {
            $this->FGSU_ID = $FGSU_ID;
            $result = $this->Load($this->FGSU_ID);
        }
        return $result;

    }

function Load($FGSU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FGSU_ID)))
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

        $result = $this->UpdateByPK(array($this->FGSU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FGSU_ID);

        return $result;
    }

function Delete($FGSU_ID = null) {
        if (null != $FGSU_ID) {
            $result = $this->DeleteByPK(array($FGSU_ID), $rowsDeleted);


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
	"FGSU_ID",
	"FSM_ID",
	"FGSU_STATUS",
	"FGSU_USER_ID",
	"FGSU_CREATED_ON",
	"FGSU_UPDATED_ON",
	"FGSU_CREATED_BY",
	"FGSU_UPDATED_BY",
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