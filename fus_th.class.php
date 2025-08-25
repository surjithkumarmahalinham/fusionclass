<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 04-01-2016
# DESCRIPTION  : Basestation Hygiene - Model File
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class FUS_TH extends DBObject {

    var $FT_ID; 
    var $FT_FACILITY_ID;
    var $FT_16_A;
    var $FT_16_B;
    var $FT_16_C; 
    var $FT_16_D;  
    var $FT_16_E;
    var $FT_16_F; 
    var $FT_16_G;
    var $FT_17_A; 
    var $FT_17_B;
    var $FT_17_C; 
    var $FT_17_D;
    var $FT_17_E;
    var $FT_17_F; 
    var $FT_17_G; 
    var $FT_17_H; 
    var $FT_22_A;
    var $FT_22_B;
    var $FT_22_C;
    var $FT_22_D;
    var $FT_22_E;
    var $FT_22_F;
    var $FT_23_A;
    var $FT_23_B;
    var $FT_23_C;
    var $FT_23_D;
    var $FT_23_E;
    var $FT_23_F;
    var $FT_24_A;
    var $FT_24_B;
    var $FT_24_C;
    var $FT_24_D;
    var $FT_24_E;
    var $FT_25_A;
    var $FT_25_B;
    var $FT_26_A;
    var $FT_26_B;
    var $FT_26_D;
    var $FT_27_A;
    var $FT_27_B;
    var $FT_27_C;
    var $FT_28;
    var $FT_28_B;
    var $FT_29;
    var $FT_30; 
    var $FT_31;
    var $FT_32;
    var $FT_WSG; 
    var $FT_WSG_MOBILE;
    var $FT_WSG_MANAGER;    
    var $FT_IS_CM;
    var $FT_CREATED_BY;     
    var $FT_CREATED_ON;
    var $FT_UPDATED_BY;    
    var $FT_UPDATED_ON;
    var $FT_CM_ID;    
    var $FT_CM_DATE;   
    var $FT_1;
    var $FT_3; 
    var $FT_4;  
    var $FT_5;  
    var $FT_6;
    var $FT_7;  
    var $FT_8;  
    var $FT_9; 
    var $FT_10;
    var $FT_11A;
    var $FT_11B;
    var $FT_11C;
    var $FT_11D;
    var $FT_12A;
    var $FT_12B;
    var $FT_13A;
    var $FT_13B;
    var $FT_14A;
    var $FT_14B;
    var $FT_15A;
    var $FT_15B;
    var $FT_16_H;
    var $FT_18_A;
    var $FT_18_B;
    var $FT_18_C;
    var $FT_18_D;
    var $FT_18_E;
    var $FT_18_F;
    var $FT_19_A;
    var $FT_19_B;
    var $FT_19_C;
    var $FT_19_D;
    var $FT_19_E;
    var $FT_19_F;
    var $FT_19_G;
    var $FT_19_H;
    var $FT_20_A;
    var $FT_20_B;
    var $FT_20_C;
    var $FT_20_D;
    var $FT_20_E;
    var $FT_20_F;
    var $FT_21_A;
    var $FT_21_B;
    var $FT_21_C;
    var $FT_21_D;
    var $FT_21_E;
    var $FT_21_F;
    var $FT_24_F;
    var $FT_24_G;
    var $FT_24_H;
    var $FT_24_I;
    var $FT_33;
    var $FT_34;
    var $FT_WSG_MANAGER_APPROVED;
    var $FT_STATUS;
    var $FT_WSG_MANAGER_DATE;
    var $FT_ACTIVITIES_COMP;
    var $FT_27_D;
    var $FT_26_C;
    var $FT_25_C;
    var $FT_23_G;
    var $FT_23_H;
    var $FT_23_I;
    var $FT_23_J;
    var $FT_23_K;
    var $FT_23_L;
    var $FT_23_M;
    var $FT_22_G;
    var $FT_14C;
    var $FT_14D;
    var $FT_14E;
    var $FT_14F;
    var $FT_15C;
    var $FT_15D;
    var $FT_15E;
    var $FT_15F;
    var $FT_35A;
    var $FT_35B;
    var $FT_35C;
    var $FT_35D;
    var $FT_35E;
    var $FT_36A;
    var $FT_36B;
    var $FT_36C;
    var $FT_36D;
    var $FT_36E;
	var $FT_27_E;
	var $FT_27_F;
	var $FT_CHKLIST_FILE;
    var $FT_ACTIVE_STATUS;

    function FUS_TH($FT_ID = null) {

        parent::DBObject("FUS_TH", array("FT_ID"));
        $result = array();
        if (null != $FT_ID) {
            $this->FT_ID = $FT_ID;
            $result = $this->Load($this->FT_ID);
        }
        return $result;
    }

    function Load($FT_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FT_ID))) {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        } else {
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

        $result = $this->UpdateByPK(array($this->FT_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FT_ID);

        return $result;
    }

    function Delete($FT_ID = null) {
        if (null != $FT_ID) {
            $result = $this->DeleteByPK(array($FT_ID), $rowsDeleted);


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

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }

    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FT_ID", 
                "FT_FACILITY_ID",
                "FT_16_A",
                "FT_16_B",
                "FT_16_C", 
                "FT_16_D",  
                "FT_16_E",
                "FT_16_F", 
                "FT_16_G",
                "FT_17_A", 
                "FT_17_B",
                "FT_17_C", 
                "FT_17_D",
                "FT_17_E",
                "FT_17_F", 
                "FT_17_G", 
                "FT_17_H", 
                "FT_22_A",
                "FT_22_B",
                "FT_22_C",
                "FT_22_D",
                "FT_22_E",
                "FT_22_F",
                "FT_23_A",
                "FT_23_B",
                "FT_23_C",
                "FT_23_D",
                "FT_23_E",
                "FT_23_F",
                "FT_24_A",
                "FT_24_B",
                "FT_24_C",
                "FT_24_D",
                "FT_24_E",
                "FT_25_A",
                "FT_25_B",
                "FT_26_A",
                "FT_26_B",
                "FT_26_D",
                "FT_27_A",
                "FT_27_B",
                "FT_27_C",
                "FT_28",
                "FT_28_B",
                "FT_29",
                "FT_30", 
                "FT_31",
                "FT_32",
                "FT_WSG", 
                "FT_WSG_MOBILE",
                "FT_WSG_MANAGER",    
                "FT_IS_CM",
                "FT_CREATED_BY",     
                "FT_CREATED_ON",
                "FT_UPDATED_BY",    
                "FT_UPDATED_ON",
                "FT_CM_ID",    
                "FT_CM_DATE",   
                "FT_1",
                "FT_3", 
                "FT_4",  
                "FT_5",  
                "FT_6",
                "FT_7",  
                "FT_8",  
                "FT_9", 
                "FT_10",
                "FT_11A",
                "FT_11B",
                "FT_11C",
                "FT_11D",
                "FT_12A",
                "FT_12B",
                "FT_13A",
                "FT_13B",
                "FT_14A",
                "FT_14B",
                "FT_15A",
                "FT_15B",
                "FT_16_H",
                "FT_18_A",
                "FT_18_B",
                "FT_18_C",
                "FT_18_D",
                "FT_18_E",
                "FT_18_F",
                "FT_19_A",
                "FT_19_B",
                "FT_19_C",
                "FT_19_D",
                "FT_19_E",
                "FT_19_F",
                "FT_19_G",
                "FT_19_H",
                "FT_20_A",
                "FT_20_B",
                "FT_20_C",
                "FT_20_D",
                "FT_20_E",
                "FT_20_F",
                "FT_21_A",
                "FT_21_B",
                "FT_21_C",
                "FT_21_D",
                "FT_21_E",
                "FT_21_F",
                "FT_24_F",
                "FT_24_G",
                "FT_24_H",
                "FT_24_I",
                "FT_33",
                "FT_34",
                "FT_WSG_MANAGER_APPROVED",
                "FT_STATUS",
                "FT_WSG_MANAGER_DATE",
                "FT_ACTIVITIES_COMP",
                "FT_27_D",
                "FT_26_C",
                "FT_25_C",
                "FT_23_G",
                "FT_23_H",
                "FT_23_I",
                "FT_23_J",
                "FT_23_K",
                "FT_23_L",
                "FT_23_M",
                "FT_22_G",
                "FT_14C",
                "FT_14D",
                "FT_14E",
                "FT_14F",
                "FT_15C",
                "FT_15D",
                "FT_15E",
                "FT_15F",
                "FT_35A",
                "FT_35B",
                "FT_35C",
                "FT_35D",
                "FT_35E",
                "FT_36A",
                "FT_36B",
                "FT_36C",
                "FT_36D",
                "FT_36E",
				"FT_27_E",
				"FT_27_F",
				"FT_CHKLIST_FILE",
                "FT_ACTIVE_STATUS"
            );
        }
    }

    function labels($field = '') {
        $lbls = array(
            "FT_FACILITY_ID" => array('label' => 'Facility ID', 'required' => 'true'),
            "FT_16_A" => array('label' => '', 'required' => 'true', 'required' => 'true'),
            "FT_16_B" => array('label' => '', 'required' => 'true'),
            "FT_16_C" => array('label' => '', 'required' => 'true'),
            "FT_16_D" => array('label' => '', 'required' => 'true'),
            "FT_16_E" => array('label' => '', 'required' => 'true'),
            "FT_16_F" => array('label' => '', 'required' => 'true'),
            "FT_16_G" => array('label' => '', 'required' => 'true'),
            "FT_17_A" => array('label' => '', 'required' => 'true'),
            "FT_17_B" => array('label' => '', 'required' => 'true'),
            "FT_17_C" => array('label' => '', 'required' => 'true'),
            "FT_17_D" => array('label' => '', 'required' => 'true'),
            "FT_17_E" => array('label' => '', 'required' => 'true'),
            "FT_17_F" => array('label' => '', 'required' => 'true'),
            "FT_17_G" => array('label' => '', 'required' => 'true'),
            "FT_17_H" => array('label' => '', 'required' => 'true'),
            "FT_22_A" => array('label' => 'Tower Condition', 'required' => 'true'),
            "FT_22_B" => array('label' => 'STP Cables coming from tower are dressed properly & used standards RJ-45 connectors:', 'required' => 'true'),
            "FT_22_C" => array('label' => 'Separate grounding provided for lighting arrestor and tower?', 'required' => 'true'),
            "FT_22_D" => array('label' => 'Lighting arrestor installed in perfect upright position on top of the tower?', 'required' => 'true'),
            "FT_22_E" => array('label' => 'Are the legs of the tower grounded using copper strip or GI strip?', 'required' => 'true'),
            "FT_22_F" => array('label' => 'Aviation Lamp Working?', 'required' => 'true'),
            "FT_22_G" => array('label' => 'All the metel frames, structure, equipments rack, battery stands are grounded?', 'required' => 'true'),
            "FT_23_A" => array('label' => 'Basestation room condition status', 'required' => 'true'),
            "FT_23_B" => array('label' => 'AC working?', 'required' => 'true'),
            "FT_23_C" => array('label' => 'AC timer working?', 'required' => 'true'),
            "FT_23_D" => array('label' => 'Light working in the room?', 'required' => 'true'),
            "FT_23_E" => array('label' => 'Rack positioned status', 'required' => 'true'),
            "FT_23_F" => array('label' => 'Cable dressed / routed into the rack properly', 'required' => 'true'),
            "FT_23_G" => array('label' => 'Working space is available into the rack', 'required' => 'true'),
            "FT_23_H" => array('label' => 'No dust accumulation on the equipment\'s  devices', 'required' => 'true'),
            "FT_23_I" => array('label' => 'Connected cables, devices & POE are labelled', 'required' => 'true'),
            "FT_23_J" => array('label' => 'POE in the rack are deployed with spacing to avoid over heated', 'required' => 'true'),
            "FT_23_K" => array('label' => 'Positioned Ethernet cable to one side & power cable to the other side', 'required' => 'true'),
            "FT_23_L" => array('label' => 'Media convertors in the rack are placed properly and routed the fiber patch cards without bend', 'required' => 'true'),
            "FT_23_M" => array('label' => 'All the devices in the rack are mounted with screws to avoid unwanted movements', 'required' => 'true'),
            "FT_25_A" => array('label' => 'Phase-Netural', 'required' => 'true'),
            "FT_25_B" => array('label' => 'Phase-Earth', 'required' => 'true'),
            "FT_25_C" => array('label' => 'Earth-netural', 'required' => 'true'),
            "FT_26_A" => array('label' => 'PDU free ports', 'required' => 'true'),
            "FT_26_B" => array('label' => 'Spike free ports', 'required' => 'true'),
            "FT_26_C" => array('label' => 'Switch free ports', 'required' => 'true'),
            "FT_26_D" => array('label' => 'FMS free ports', 'required' => 'true'),
            "FT_27_A" => array('label' => 'EB meter working?', 'required' => 'true'),
            "FT_27_B" => array('label' => 'Rack upgradation required', 'required' => 'true'),
            "FT_27_C" => array('label' => 'If Yes, ASpecify proposed rack size', 'required' => 'true'),
            "FT_27_D" => array('label' => 'When was battery replaced?', 'required' => 'true'),
            "FT_28" => array('label' => '', 'required' => 'true'),
            "FT_29" => array('label' => '', 'required' => 'true'),
            "FT_30" => array('label' => 'Purpose / Activities are planned in the CM', 'required' => 'true'),
            "FT_31" => array('label' => 'Mention if any hardware change with serial numbers', 'required' => 'true'),
            "FT_32" => array('label' => 'Additional information, If any', 'required' => 'true'),
            "FT_RSDE" => array('label' => 'Sify Engineer Name', 'required' => 'true'),
            "FT_RSDE_MOBILE" => array('label' => 'Mobile Number', 'required' => 'true'),
            "FT_WSG_MANAGER" => array('label' => 'Wireless Manager Name', 'required' => 'true'),
            "FT_IS_CM" => array('label' => 'CM activities are verified as planned?', 'required' => 'true')
        );
        if (!empty($field)) {
            return (array_key_exists($field, $lbls)) ? $lbls[$field] : '';
        } else {
            return $lbls;
        }
    }

}
