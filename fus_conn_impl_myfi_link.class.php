<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 18-02-2020
# DESCRIPTION  : FUS_CONN_IMPL_MYFI_LINK

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_MYFI_LINK extends DBObject {

 	var $FUS_ID;
	var $FUS_LINK_ID;
	var $FUS_MYFI_LINK_ID;
    var $FUS_GENERATED_LINK;
    var $FUS_MYFI_LINK_NMAE;
    var $FUD_NETWORK_DIAGRAM;
    var $FUS_SITE_PHOTOGRAPH;
    var $FUS_MYFI_LINK_IP;
    var $FUS_HARDWARE_MAKE;
    var $FUS_HARDWARE_SLNO;
    var $FUS_HARDWARE_MODEL;
    var $FUS_HARDWARE_TYPE;
    var $FCI_ID;
    var $FUS_CREATED_ON;
    var $FUS_CREATED_BY;

function FUS_CONN_IMPL_MYFI_LINK($FUS_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_MYFI_LINK", array("FUS_ID"));
        $result = array();
        if (null != $FUS_ID) {
            $this->FUS_LINK_ID = $FUS_ID;
            $result = $this->Load($this->FUS_ID);
        }
        return $result;

    }

function Load($FUS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUS_ID)))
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

        $result = $this->UpdateByPK(array($this->FUS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUS_ID);

        return $result;
    }

function Delete($FUS_ID = null) {
        if (null != $FUS_ID) {
            $result = $this->DeleteByPK(array($FUS_ID), $rowsDeleted);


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
	"FUS_ID",
	"FUS_LINK_ID",
	"FUS_MYFI_LINK_ID",
    "FUS_GENERATED_LINK",
    "FUS_MYFI_LINK_NMAE",
    "FUD_NETWORK_DIAGRAM",
    "FUS_SITE_PHOTOGRAPH",
    "FUS_MYFI_LINK_IP",
    "FUS_HARDWARE_MAKE",
    "FUS_HARDWARE_SLNO",
    "FUS_HARDWARE_MODEL",
    "FUS_HARDWARE_TYPE",
    "FCI_ID",
    "FUS_CREATED_ON",
    "FUS_CREATED_BY"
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
    function selectbylinkid($FUS_LINK_ID = null) {
        $query = "SELECT *  FROM FUS_CONN_IMPL_MYFI_LINK WHERE FUS_LINK_ID='".$FUS_LINK_ID."'";
	
		return DB::ExecuteQuery($query);
    }
} 