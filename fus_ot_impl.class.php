<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 13-05-2016
# DESCRIPTION  : FUS_OT_IMPL
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_OT_IMPL extends DBObject {

 	var $FOI_ID;
	var $FOI_ORDER_NO;
	var $FOI_LINK_ID;
	var $FOI_HEADER_ID;
	var $FOI_REGION;
	var $FOI_RM_NAME;
	var $FOI_RM_ASSIGNED_DATE;
	var $FOI_RM_REMARKS;
        var $FOI_RSDE_REMARKS;
	var $FOI_RSDE_NAME;
	var $FOI_ACTIVITY_TYPE;
	var $FOI_ACTIVITY_COMP;
	var $FOI_IR_FILE;
        var $FOI_IR_DATE;
	var $FOI_IR_UPLOADED_DATE;
	var $FOI_OPG_STATUS;
	var $FOI_OPG_REMARKS;
        var $FOI_OPG_UPDATED_DATE;
	var $FOI_RSDE_STATUS;
	var $FOI_RSDM_STATUS;
	var $FOI_ACTIVE_STATUS;
	var $FOI_RSDE_UPDATED_BY;
	var $FOI_RSDE_UPDATED_ON;
	var $FOI_MODIFIED_BY;
	var $FOI_MODIFIED_ON;
        var $FOI_RSDE_REASON;
        var $FOI_FLOW_STATUS;
	var $FOI_REASSIGNED_BY;
	var $FOI_REASSIGNED_ON;

function FUS_OT_IMPL($FOI_ID = null) { 

        parent::DBObject("FUS_OT_IMPL", array("FOI_ID"));
        $result = array();
        if (null != $FOI_ID) {
            $this->FOI_ID = $FOI_ID;
            $result = $this->Load($this->FOI_ID);
        }
        return $result;

    }

function Load($FOI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FOI_ID)))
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

        $result = $this->UpdateByPK(array($this->FOI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FOI_ID);

        return $result;
    }

function Delete($FOI_ID = null) {
        if (null != $FOI_ID) {
            $result = $this->DeleteByPK(array($FOI_ID), $rowsDeleted);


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
			"FOI_ID",
			"FOI_ORDER_NO",
			"FOI_LINK_ID",
			"FOI_HEADER_ID",
			"FOI_REGION",
			"FOI_RM_NAME",
			"FOI_RM_ASSIGNED_DATE",
			"FOI_RM_REMARKS",
                        "FOI_RSDE_REMARKS",
			"FOI_RSDE_NAME",
			"FOI_ACTIVITY_TYPE",
			"FOI_ACTIVITY_COMP",
			"FOI_IR_FILE",
                        "FOI_IR_DATE",
			"FOI_IR_UPLOADED_DATE",
			"FOI_OPG_STATUS",
			"FOI_OPG_REMARKS",
                        "FOI_OPG_UPDATED_DATE",
			"FOI_RSDE_STATUS",
			"FOI_RSDM_STATUS",
			"FOI_ACTIVE_STATUS",
			"FOI_RSDE_UPDATED_BY",
                        "FOI_RSDE_UPDATED_ON",
                        "FOI_MODIFIED_BY",
                        "FOI_MODIFIED_ON",
                        "FOI_RSDE_REASON",
            "FOI_FLOW_STATUS",
			"FOI_REASSIGNED_ON",
			"FOI_REASSIGNED_BY"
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