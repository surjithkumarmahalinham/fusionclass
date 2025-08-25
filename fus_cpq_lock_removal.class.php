<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 07-12-2017
# DESCRIPTION  : FUS_CPQ_LOCK_REMOVAL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CPQ_LOCK_REMOVAL extends DBObject {

 	var $FCLM_ID;
	var $REF_ID;
	var $FCLM_UPDATED_BY;
	var $FCLM_UPDATED_ON;

function FUS_CPQ_LOCK_REMOVAL($FCLM_ID = null) { 

        parent::DBObject("FUS_CPQ_LOCK_REMOVAL", array("FCLM_ID"));
        $result = array();
        if (null != $FCLM_ID) {
            $this->FCLM_ID = $FCLM_ID;
            $result = $this->Load($this->FCLM_ID);
        }
        return $result;

    }

function Load($FCLM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCLM_ID)))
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

        $result = $this->UpdateByPK(array($this->FCLM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCLM_ID);

        return $result;
    }

function Delete($FCLM_ID = null) {
        if (null != $FCLM_ID) {
            $result = $this->DeleteByPK(array($FCLM_ID), $rowsDeleted);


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
	"FCLM_ID",
	"REF_ID",
	"FCLM_UPDATED_BY",
	"FCLM_UPDATED_ON"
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
