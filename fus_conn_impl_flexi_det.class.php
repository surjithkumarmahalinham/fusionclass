<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 17-03-2020
# DESCRIPTION  : FUS_CONN_IMPL_FLEXI_DET

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_FLEXI_DET extends DBObject {

 	var $FCIFD_ID;
	var $FCIFD_LINK_ID_1;
	var $FCIFD_LINK_ID_2;
	var $FCIFD_LINK_ID_3;
	var $FCIFD_LINK_ID_4;
	var $FCIFD_LINK_ID_5;
	var $FCIFD_LINK_ID_6;
	
	var $FCIFD_CREATED_ON;
	var $FCIFD_CREATED_BY;
	var $FCIFD_MODIFIED_ON;
	var $FCIFD_MODIFIED_BY;
	var $FCI_ID;
    var $FCIFD_ACTIVE_STATUS;
	
function FUS_CONN_IMPL_FLEXI_DET($FCIFD_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_FLEXI_DET", array("FCIFD_ID"));
        $result = array();
        if (null != $FCIFD_ID) {
            $this->FCIFD_ID = $FCIFD_ID;
            $result = $this->Load($this->FCIFD_ID);
        }
        return $result;

    }

function Load($FCIFD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIFD_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIFD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIFD_ID);

        return $result;
    }

function Delete($FCIFD_ID = null) {
        if (null != $FCIFD_ID) {
            $result = $this->DeleteByPK(array($FCIFD_ID), $rowsDeleted);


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
	"FCIFD_ID",
	"FCIFD_LINK_ID_1",
	"FCIFD_LINK_ID_2",
	"FCIFD_LINK_ID_3",
	"FCIFD_LINK_ID_4",
	"FCIFD_LINK_ID_5",
	"FCIFD_LINK_ID_6",
	"FCIFD_CREATED_ON",
	"FCIFD_CREATED_BY",
	"FCIFD_MODIFIED_ON",
	"FCIFD_MODIFIED_BY",
	"FCI_ID",
	"FCIFD_ACTIVE_STATUS"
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