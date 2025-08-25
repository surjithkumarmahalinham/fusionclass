<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 17-02-2015
# DESCRIPTION  : FUS_USER_LOG
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_USER_LOG extends DBObject {

 	var $FUL_ID;
	var $FUA_USERID;
	var $FUl_LOGIN_IP;
	var $FUl_LOGIN_BROWSER;
	var $FUl_LOGIN_TIME;
	var $FUl_LOGOUT_TIME;
	var $FUl_SESSION_ID;
	var $FUL_ACTIVE_STATUS; 
        var $FUL_SESSION_EXPIRE;

function FUS_USER_LOG($FUL_ID = null) { 

        parent::DBObject("FUS_USER_LOG", array("FUL_ID"));

        if (null != $FUL_ID) {
            $this->FUL_ID = $FUL_ID;
            $result = $this->Load($this->FUL_ID);
        }
        return $result;

    }

function Load($FUL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUL_ID)))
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

        $result = $this->UpdateByPK(array($this->FUL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUL_ID);

        return $result;
    }

function Delete($FUL_ID = null) {
        if (null != $FUL_ID) {
            $result = $this->DeleteByPK(array($FUL_ID), $rowsDeleted);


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
	"FUL_ID",
	"FUA_USERID",
	"FUl_LOGIN_IP",
	"FUl_LOGIN_BROWSER",
	"FUl_LOGIN_TIME",
	"FUl_LOGOUT_TIME",
	"FUl_SESSION_ID",
	"FUL_ACTIVE_STATUS", 
                "FUL_SESSION_EXPIRE"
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
?>