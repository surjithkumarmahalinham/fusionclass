<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Prabu
# DATE         : 11-10-2018
# DESCRIPTION  : FUS_WLAN_SURVEY_DET

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_WLAN_SURVEY_DET extends DBObject {

 	var $FWSD_ID;
	var $FWSD_FLOOR_NAME;
	var $FWSD_FLOOR_NO;
	var $FWSD_PLAN_FILE1;
	var $FWSD_PLAN_FILE2;
	var $FWSD_PLAN_FILE3;
	var $FWSD_PLAN_FILE4;
	var $FWSD_PLAN_FILE5;
	var $FWSD_AREA_DEP;
	var $FWSD_MF_REMARKS;
	var $FWSD_FLOOR_TOT_AREA;
	var $FWSD_TOT_CONC_USERS;
	var $FWSD_TOT_CONC_DEV;
	var $FWSD_AP_MOD;
	var $FWSD_AP_MOD_DET;
	var $FWSD_COV_REQ;
	var $FWSD_COV_REQ_DET;
	var $FWSD_EXIST_AP;
	var $FWSD_TOT_EXIST_AP;
	var $FWSD_PLAN_AP_FILE1;
	var $FWSD_PLAN_AP_FILE2;
	var $FWSD_PLAN_AP_FILE3;
	var $FWSD_PLAN_AP_FILE4;
	var $FWSD_PLAN_AP_FILE5;
	var $FWSD_PLAN_AP_FILE6;
	var $FWSD_PLAN_AP_FILE7;
	var $FWSD_PLAN_AP_FILE8;
	var $FWSD_TYPE_OF_USAGE;
	var $FWSD_IDS_REQ;
	var $FWSD_HUB_LOC;
	var $FWSD_HUB_LOC_DET;
	var $FWSD_AP_MOUNT;
	var $FWSD_SF_REMARKS;
	var $FWSD_CREATED_BY;
	var $FWSD_CREATED_ON;
	var $FWSD_MODIFIED_BY;
	var $FWSD_MODIFIED_ON;
	var $FWSD_STATUS;
	var $FWSS_ID;
	var $FWSD_BOM_FILE;
	var $FWSD_ADDTIONAL_REMARKS;
	var $FWSD_AP_MODEL_COUNT;
	var $FWSD_TOTAL_NUM_AP;
	var $FWSD_FTO_CREATED_BY;
	var $FWSD_FTO_CREATED_ON;
	var $FWSD_AP_MODEL;
	var $FWSD_FTO_APPROVE;
	var $FWSD_FTO_APPROVE_TEXT;  
	var $FWSD_PREFER_AP_MODEL; 
	var $FWSD_PREFER_AP_MODEL_TEXT;    
	var $FWSD_REACHABLE_LIMIT_REMARK;    
	var $FWSD_FLOOR_APPROVE_FILE;   	
	var $FWSD_FLOOR_PLAN; 
	var $FWSD_APPROX_SWITCH_COUNT; 
	var $FWSD_AP_COUNT; 	 

function FUS_WLAN_SURVEY_DET($FWSD_ID = null) { 

        parent::DBObject("FUS_WLAN_SURVEY_DET", array("FWSD_ID"));
        $result = array();
        if (null != $FWSD_ID) {
            $this->FWSD_ID = $FWSD_ID;
            $result = $this->Load($this->FWSD_ID);
        }
        return $result;

    }

function Load($FWSD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FWSD_ID)))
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

        $result = $this->UpdateByPK(array($this->FWSD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FWSD_ID);

        return $result;
    }

function Delete($FWSD_ID = null) {
        if (null != $FWSD_ID) {
            $result = $this->DeleteByPK(array($FWSD_ID), $rowsDeleted);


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
            $this->fieldsArray = array(	"FWSD_ID",
										"FWSD_FLOOR_NAME",
										"FWSD_FLOOR_NO",
										"FWSD_PLAN_FILE1",
										"FWSD_PLAN_FILE2",
										"FWSD_PLAN_FILE3",
										"FWSD_PLAN_FILE4",
										"FWSD_PLAN_FILE5",
										"FWSD_AREA_DEP",
										"FWSD_MF_REMARKS",
										"FWSD_FLOOR_TOT_AREA",
										"FWSD_TOT_CONC_USERS",
										"FWSD_TOT_CONC_DEV",
										"FWSD_AP_MOD",
										"FWSD_AP_MOD_DET",
										"FWSD_COV_REQ",
										"FWSD_COV_REQ_DET",
										"FWSD_EXIST_AP",
										"FWSD_TOT_EXIST_AP",
										"FWSD_PLAN_AP_FILE1",
										"FWSD_PLAN_AP_FILE2",
										"FWSD_PLAN_AP_FILE3",
										"FWSD_PLAN_AP_FILE4",
										"FWSD_PLAN_AP_FILE5",
										"FWSD_PLAN_AP_FILE6",
										"FWSD_PLAN_AP_FILE7",
										"FWSD_PLAN_AP_FILE8",
										"FWSD_TYPE_OF_USAGE",
										"FWSD_IDS_REQ",
										"FWSD_HUB_LOC",
										"FWSD_HUB_LOC_DET",
										"FWSD_AP_MOUNT",
										"FWSD_SF_REMARKS",
										"FWSD_CREATED_BY",
										"FWSD_CREATED_ON",
										"FWSD_MODIFIED_BY",
										"FWSD_MODIFIED_ON",
										"FWSD_STATUS",
										"FWSS_ID",
										"FWSD_BOM_FILE",
										"FWSD_ADDTIONAL_REMARKS",
										"FWSD_AP_MODEL_COUNT",
										"FWSD_TOTAL_NUM_AP",
										"FWSD_FTO_CREATED_BY",
										"FWSD_FTO_CREATED_ON",
										"FWSD_AP_MODEL",
										"FWSD_FTO_APPROVE",
										"FWSD_FTO_APPROVE_TEXT",    
										"FWSD_PREFER_AP_MODEL",
										"FWSD_PREFER_AP_MODEL_TEXT",
										"FWSD_REACHABLE_LIMIT_REMARK",
										"FWSD_FLOOR_APPROVE_FILE",
										"FWSD_FLOOR_PLAN", 
										"FWSD_APPROX_SWITCH_COUNT",
										"FWSD_AP_COUNT",					 					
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