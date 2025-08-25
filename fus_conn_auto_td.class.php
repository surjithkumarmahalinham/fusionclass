<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU
# DATE         : 25-05-2018
# DESCRIPTION  : FUS_CONN_AUTO_TD

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_AUTO_TD extends DBObject {

 	var $FCAT_ID;
	var $FCAT_CUS_TRX_ID;
	var $FCAT_CT_REF;
	var $FCAT_TRX_NUMBER;
	var $FCAT_TRX_DATE;
	var $FCAT_STATUS;
	var $FCAT_LINK_ID;
	var $FCAT_DISC_STATUS;
	var $FCAT_REMARKS;
	var $FCAT_ACC_NO;
	var $FCAT_CREATED_BY;
	var $FCAT_CREATED_ON;
	var $FCAT_MODIFIED_BY;
	var $FCAT_MODIFIED_ON;
	var $FCT_ID;

function FUS_CONN_AUTO_TD($FCAT_ID = null) { 

        parent::DBObject("FUS_CONN_AUTO_TD", array("FCAT_ID"));
        $result = array();
        if (null != $FCAT_ID) {
            $this->FCAT_ID = $FCAT_ID;
            $result = $this->Load($this->FCAT_ID);
        }
        return $result;

    }

function Load($FCAT_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCAT_ID)))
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

        $result = $this->UpdateByPK(array($this->FCAT_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCAT_ID);

        return $result;
    }

function Delete($FCAT_ID = null) {
        if (null != $FCAT_ID) {
            $result = $this->DeleteByPK(array($FCAT_ID), $rowsDeleted);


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
				"FCAT_ID",
				"FCAT_CUS_TRX_ID",
				"FCAT_CT_REF",
				"FCAT_TRX_NUMBER",
				"FCAT_TRX_DATE",
				"FCAT_STATUS",
				"FCAT_LINK_ID",
				"FCAT_DISC_STATUS",
				"FCAT_REMARKS",
				"FCAT_ACC_NO",
				"FCAT_CREATED_BY",
				"FCAT_CREATED_ON",
				"FCAT_MODIFIED_BY",
				"FCAT_MODIFIED_ON",
				"FCT_ID"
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