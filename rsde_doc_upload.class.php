<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-03-2017
# DESCRIPTION  : RSDE_DOC_UPLOAD

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class RSDE_DOC_UPLOAD extends DBObject {

 	var $RDU_ID;
	var $RDU_LINK_ID;
	var $RDU_FCI_ID;
	var $RDU_DOCU_TYPE_ID;
	var $RDU_UPLOADED_DOC;
	var $RDU_STATUS;
	var $RDU_CREATED_DATE;
	var $RDU_CREATED_BY;
	var $RDU_MODIFIED_BY;
	var $RDU_MODIFIED_ON;

function RSDE_DOC_UPLOAD($RDU_ID = null) { 

        parent::DBObject("RSDE_DOC_UPLOAD", array("RDU_ID"));
        $result = array();
        if (null != $RDU_ID) {
            $this->RDU_ID = $RDU_ID;
            $result = $this->Load($this->RDU_ID);
        }
        return $result;

    }

function Load($RDU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($RDU_ID)))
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

        $result = $this->UpdateByPK(array($this->RDU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->RDU_ID);

        return $result;
    }

function Delete($RDU_ID = null) {
        if (null != $RDU_ID) {
            $result = $this->DeleteByPK(array($RDU_ID), $rowsDeleted);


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
	"RDU_ID",
	"RDU_LINK_ID",
	"RDU_FCI_ID",
	"RDU_DOCU_TYPE_ID",
	"RDU_UPLOADED_DOC",
	"RDU_STATUS",
	"RDU_CREATED_DATE",
	"RDU_CREATED_BY",
	"RDU_MODIFIED_BY",
	"RDU_MODIFIED_ON",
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