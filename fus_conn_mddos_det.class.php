<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 25-01-2016
# DESCRIPTION  : FUS_CONN_MDDOS_DET

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_MDDOS_DET extends DBObject {

 	var $FCMD_ID;
	var $FCMD_SERVICE_PRO;
	//var $FCMD_MAIL_SENT;
	var $FCMD_DATE;
	var $FCMD_SHARED_ID_PW;
	var $FCMD_CUST_ID;
	var $FCMD_CUST_PASS;
	var $FCMD_ACTIVE_STATUS;
	var $FCMD_CREATED_BY;
	var $FCMD_CREATAED_ON;
	var $FCMD_MODIFIED_BY;
	var $FCMD_MODIFIED_DATE;
	var $FCI_ID;
	var $FCMD_FLAG;
	var $FCMD_NAME_LEVEL1;
	var $FCMD_DESIG_LEVEL1;
	var $FCMD_PHONE_LEVEL1;
	var $FCMD_EMAIL_LEVEL1;
	var $FCMD_NAME_LEVEL2;
	var $FCMD_DESIG_LEVEL2;
	var $FCMD_PHONE_LEVEL2;
	var $FCMD_EMAIL_LEVEL2;
	var $FCMD_NAME_LEVEL3;
	var $FCMD_DESIG_LEVEL3;
	var $FCMD_PHONE_LEVEL3;
	var $FCMD_EMAIL_LEVEL3;
	var $FCMD_ATTACK_INST;
	var $FCMD_UPDATE_ESC_DATE;
	var $FCMD_MAIL_FILE;
	var $FCMD_REMARKS;
	var $FCMD_AM_NAME;
	var $FCMD_AM_EMAIL;
	var $FCMD_AM_CONT;
	var $FCMD_ORDER_NO;

function FUS_CONN_MDDOS_DET($FCMD_ID = null) { 

        parent::DBObject("FUS_CONN_MDDOS_DET", array("FCMD_ID"));
        $result = array();
        if (null != $FCMD_ID) {
            $this->FCMD_ID = $FCMD_ID;
            $result = $this->Load($this->FCMD_ID);
        }
        return $result;

    }

function Load($FCMD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCMD_ID)))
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

        $result = $this->UpdateByPK(array($this->FCMD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCMD_ID);

        return $result;
    }

function Delete($FCMD_ID = null) {
        if (null != $FCMD_ID) {
            $result = $this->DeleteByPK(array($FCMD_ID), $rowsDeleted);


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
			"FCMD_ID",
			"FCMD_SERVICE_PRO",
			//"FCMD_MAIL_SENT",
			"FCMD_DATE",
			"FCMD_SHARED_ID_PW",
			"FCMD_CUST_ID",
			"FCMD_CUST_PASS",
			"FCMD_ACTIVE_STATUS",
			"FCMD_CREATED_BY",
			"FCMD_CREATAED_ON",
			"FCMD_MODIFIED_BY",
			"FCMD_MODIFIED_DATE",
			"FCI_ID",
			"FCMD_FLAG",
			"FCMD_NAME_LEVEL1",
			"FCMD_DESIG_LEVEL1",
			"FCMD_PHONE_LEVEL1",
			"FCMD_EMAIL_LEVEL1",
			"FCMD_NAME_LEVEL2",
			"FCMD_DESIG_LEVEL2",
			"FCMD_PHONE_LEVEL2",
			"FCMD_EMAIL_LEVEL2",
			"FCMD_NAME_LEVEL3",
			"FCMD_DESIG_LEVEL3",
			"FCMD_PHONE_LEVEL3",
			"FCMD_EMAIL_LEVEL3",
			"FCMD_ATTACK_INST",
			"FCMD_UPDATE_ESC_DATE",
			"FCMD_MAIL_FILE",
			"FCMD_REMARKS",
			"FCMD_AM_NAME",
			"FCMD_AM_EMAIL",
			"FCMD_AM_CONT",
			"FCMD_ORDER_NO"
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