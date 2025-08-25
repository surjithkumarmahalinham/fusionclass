<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 15-03-2018
# DESCRIPTION  : FUS_CONN_AMS_IMPL
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_AMS_IMPL extends DBObject {

    var $FCAI_ID;
    var $FCAI_LINKID;
    var $FCAI_RM_NAME;
    var $FCAI_RM_ASSIGNEDON;
    var $FCAI_RSDE_NAME;
    var $FCAI_REGION_ID;
    var $FCAI_ACTIVE_STATUS;
    var $FCAI_RM_REMARKS;
    var $FCAI_RM_STATUS;
    var $FCAI_ORDER_NO;
    var $FCAI_HEADER_ID;
    var $FCAI_SOS_DOC;
    var $FCAI_SOS_TYPE;
    var $FCAI_OPG_STATUS;
    var $FCAI_TRK_STATUS;
    var $FCAI_CREATED_BY;
    var $FCAI_CREATED_ON;
    var $FCAI_MODIFIED_BY;
    var $FCAI_MODIFIED_ON;
    var $FCAI_DC_STATUS;
    var $FCAI_DC_CREATED_BY;
    var $FCAI_DC_CREATED_ON;
    var $FCAI_DC_UPDATED_BY;
    var $FCAI_DC_UPDATED_ON;
    var $FCAI_DC_REMARKS;
    var $FCAI_DC_CHANNEL;
    var $FCAI_RM_SERVICE_CUR_ID;
    var $FCAI_MMR_RACK_NO;
    var $FCAI_PATCH_PANEL;
    var $FCAI_HAND_OFF;
    var $FCAI_RM_CROSS_STATUS;
    var $FCAI_RM_CROSS_CREATED_BY;
    var $FCAI_RM_CROSS_CREATED_ON;
    var $FCAI_RM_CROSS_MODI_BY;
    var $FCAI_RM_CROSS_MODI_ON;
    var $FCAI_AMS_CUST_ID;
    var $FCAI_AMS_CIRCUIT_ID;
    var $FCAI_AMS_CREATED_BY;
    var $FCAI_AMS_CREATED_ON;
    var $FCAI_AMS_MODIFIED_BY;
    var $FCAI_AMS_MODIFIED_ON;
    var $FCAI_AMS_STATUS;
    var $FCAI_AMS_REMARKS;
    var $FCAI_PORT_ASSIGNMENT;
    var $FCAI_CUST_CONTACT_NO;
    var $FCAI_NOC_STATUS;
    var $FCAI_NOC_REMARKS;
    var $FCAI_NOC_CREATED_BY;
    var $FCAI_NOC_CREATED_ON;
    var $FCAI_IR_DOC;
    var $FCAI_IR_DATE;
    var $FCAI_IR_CREATED_BY;
    var $FCAI_IR_CREATED_ON;
    var $FCAI_IR_MODIFIED_BY;
    var $FCAI_IR_MODIFIED_ON;
    var $FCAI_IR_REMARKS;
    var $FCAI_IR_STATUS;
    var $FCAI_NOC_MODIFIED_BY;
    var $FCAI_NOC_MODIFIED_ON;
    var $FCAI_HANDOFF_DETAILS;
    var $FCAI_NOC_TRANS_REMARKS;
    var $FCAI_NOC_TRANS_STATUS;
    var $FCAI_TRANS_ACTIVATED_BY;
    var $FCAI_TRANS_ACTIVATED_DATE;
    var $FCAI_TRANS_MODIFIED_BY;
    var $FCAI_TRANS_MODIFIED_ON;
    var $FCAI_WEST_NETOPS_STATUS;
    var $FCAI_WEST_CONNECT_ID;
    var $FCAI_WEST_NETOPS_REMARKS;
    var $FCAI_WEST_CREATED_BY;
    var $FCAI_WEST_CREATED_ON;
    var $FCAI_WEST_MODIFIED_BY;
    var $FCAI_WEST_MODIFIED_ON;
    var $FCAI_OPG_IR_STATUS;
    var $FCAI_OPG_IR_DATE;
    var $FCAI_OPG_CREATED_BY;
    var $FCAI_OPG_CREATED_ON;
    var $FCAI_OPG_MODIFIED_BY;
    var $FCAI_OPG_MODIFIED_ON;
    var $FCAI_OPG_REMARKS;
    var $FCAI_NOC_TRANS_PO_NO;
    var $FCAI_NOC_TRANS_PO_DATE;
    var $FCAI_NOC_TRANS_PO_CDATE;
    var $FCAI_A_END;
    var $FCAI_B_END;
    var $FCAI_LABEL_NAME;
    var $FCAI_RSDE_REMARKS;
    var $FCAI_RSDE_STATUS;
    var $FCAI_DC_CROSS_CONNECT_ID;
    var $FCAI_DC_CABLING_DATE;
    var $FCAI_RSDE_CREATED_ON;
    var $FCAI_RSDE_CREATED_BY;
    
            

    function FUS_CONN_AMS_IMPL($FCAI_ID = null) {

        parent::DBObject("FUS_CONN_AMS_IMPL", array("FCAI_ID"));
        $result = array();
        if (null != $FCAI_ID) {
            $this->FCAI_ID = $FCAI_ID;
            $result = $this->Load($this->FCAI_ID);
        }
        return $result;
    }

    function Load($FCAI_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCAI_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCAI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCAI_ID);

        return $result;
    }

    function Delete($FCAI_ID = null) {
        if (null != $FCAI_ID) {
            $result = $this->DeleteByPK(array($FCAI_ID), $rowsDeleted);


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
                "FCAI_ID",
                "FCAI_LINKID",
                "FCAI_RM_NAME",
                "FCAI_RM_ASSIGNEDON",
                "FCAI_RSDE_NAME",
                "FCAI_REGION_ID",
                "FCAI_ACTIVE_STATUS",
                "FCAI_RM_REMARKS",
                "FCAI_RM_STATUS",
                "FCAI_ORDER_NO",
                "FCAI_HEADER_ID",
                "FCAI_SOS_DOC",
                "FCAI_SOS_TYPE",
                "FCAI_OPG_STATUS",
                "FCAI_TRK_STATUS",
                "FCAI_CREATED_BY",
                "FCAI_CREATED_ON",
                "FCAI_MODIFIED_BY",
                "FCAI_MODIFIED_ON",
                "FCAI_DC_STATUS",
                "FCAI_DC_CREATED_BY",
                "FCAI_DC_CREATED_ON",
                "FCAI_DC_UPDATED_BY",
                "FCAI_DC_UPDATED_ON",
                "FCAI_DC_REMARKS",
                "FCAI_DC_CHANNEL",
                "FCAI_RM_SERVICE_CUR_ID",
                "FCAI_MMR_RACK_NO",
                "FCAI_PATCH_PANEL",
                "FCAI_HAND_OFF",
                "FCAI_RM_CROSS_STATUS",
                "FCAI_RM_CROSS_CREATED_BY",
                "FCAI_RM_CROSS_CREATED_ON",
                "FCAI_RM_CROSS_MODI_BY",
                "FCAI_RM_CROSS_MODI_ON",
                "FCAI_AMS_CUST_ID",
                "FCAI_AMS_CIRCUIT_ID",
                "FCAI_AMS_CREATED_BY",
                "FCAI_AMS_CREATED_ON",
                "FCAI_AMS_MODIFIED_BY",
                "FCAI_AMS_MODIFIED_ON",
                "FCAI_AMS_STATUS",
                "FCAI_AMS_REMARKS",
                "FCAI_PORT_ASSIGNMENT",
                "FCAI_CUST_CONTACT_NO",
                "FCAI_NOC_STATUS",
                "FCAI_NOC_REMARKS",
                "FCAI_NOC_CREATED_BY",
                "FCAI_NOC_CREATED_ON",
                "FCAI_IR_DOC",
                 "FCAI_IR_DATE",
                "FCAI_IR_CREATED_BY",
                "FCAI_IR_CREATED_ON",
                "FCAI_IR_MODIFIED_BY",
                "FCAI_IR_MODIFIED_ON",
                "FCAI_IR_REMARKS",
                "FCAI_IR_STATUS",
                "FCAI_NOC_MODIFIED_BY",
                "FCAI_NOC_MODIFIED_ON",
                "FCAI_HANDOFF_DETAILS",
                "FCAI_NOC_TRANS_REMARKS",
                "FCAI_NOC_TRANS_STATUS",
                "FCAI_TRANS_ACTIVATED_BY",
                "FCAI_TRANS_ACTIVATED_DATE",
                "FCAI_TRANS_MODIFIED_BY",
                "FCAI_TRANS_MODIFIED_ON",
                "FCAI_WEST_NETOPS_STATUS",
                "FCAI_WEST_CONNECT_ID",
                "FCAI_WEST_NETOPS_REMARKS",
                "FCAI_WEST_CREATED_BY",
                "FCAI_WEST_CREATED_ON",
                "FCAI_WEST_MODIFIED_ON",
                "FCAI_OPG_IR_STATUS",
                "FCAI_OPG_IR_DATE",
                "FCAI_OPG_CREATED_BY",
                "FCAI_OPG_CREATED_ON",
                "FCAI_OPG_MODIFIED_BY",
                "FCAI_OPG_MODIFIED_ON",
                "FCAI_OPG_REMARKS",
                "FCAI_NOC_TRANS_PO_NO",
                "FCAI_NOC_TRANS_PO_DATE",
                "FCAI_NOC_TRANS_PO_CDATE",
                "FCAI_A_END",
                "FCAI_B_END",
                "FCAI_LABEL_NAME",
                "FCAI_RSDE_REMARKS",
                "FCAI_RSDE_STATUS",
                "FCAI_DC_CROSS_CONNECT_ID",
                "FCAI_DC_CABLING_DATE",
                "FCAI_RSDE_CREATED_ON",
                "FCAI_RSDE_CREATED_BY",
               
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
