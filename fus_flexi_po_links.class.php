<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 05-11-2020
# DESCRIPTION  : FUS_FLEXI_PO_LINKS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_FLEXI_PO_LINKS extends DBObject {

 	var $FCIF_ID;
	var $LINK_ID;
	var $ORDER_NO;
	var $PARENT_LINK_ID;
	var $PARENT_ORDER_NO;
	var $PARENT_FCI_ID;
	var $CREATED_BY;
	var $CREATED_ON;
	var $FCIF_MODULE;
	var $FCIF_ACTIVE_STATUS;
	var $MODIFIED_ON;
	var $MODIFIED_BY;
	var $PO_NO;
	var $REASON;
	var $COM_STATUS;

function FUS_FLEXI_PO_LINKS($FCIF_ID = null) { 

        parent::DBObject("FUS_FLEXI_PO_LINKS", array("FCIF_ID"));
        $result = array();
        if (null != $FCIF_ID) {
            $this->FCIF_ID = $FCIF_ID;
            $result = $this->Load($this->FCIF_ID);
        }
        return $result;

    }

function Load($FCIF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIF_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIF_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIF_ID);

        return $result;
    }

function Delete($FCIF_ID = null) {
        if (null != $FCIF_ID) {
            $result = $this->DeleteByPK(array($FCIF_ID), $rowsDeleted);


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
			"FCIF_ID",
			"LINK_ID",
			"ORDER_NO",
			"PARENT_LINK_ID",
			"PARENT_ORDER_NO",
			"PARENT_FCI_ID",
			"CREATED_BY",
			"CREATED_ON",
			"FCIF_MODULE",
			"FCIF_ACTIVE_STATUS",
			"MODIFIED_ON",
			"MODIFIED_BY",
			"PO_NO",
			"REASON",
			"COM_STATUS"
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