<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 10-07-2014
# DESCRIPTION  : FUS_CONN_IMPL_L2
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_IMPL_L2 extends DBObject {

    var $FCIL_ID;
    var $FCIL_BSTN;
    var $FCIL_QINQ;
    var $FCIL_QINQ_TYPE;
    var $FCIL_QINQ_VLAN;
    var $FCIL_ACTIVE_STATUS;
    var $FCIL_CREATED_BY;
    var $FCIL_CREATED_ON;
    var $FCIL_MODIFIED_BY;
    var $FCIL_MODIFIED_ON;

    function FUS_CONN_IMPL_L2($FCIL_ID = null) {

        parent::DBObject("FUS_CONN_IMPL_L2", array("FCIL_ID"));

        if (null != $FCIL_ID) {
            $this->FCIL_ID = $FCIL_ID;
            $result = $this->Load($this->FCIL_ID);
        }
        return $result;
    }

    function Load($FCIL_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCIL_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCIL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIL_ID);

        return $result;
    }

    function Delete($FCIL_ID = null) {
        if (null != $FCIL_ID) {
            $result = $this->DeleteByPK(array($FCIL_ID), $rowsDeleted);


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
                "FCIL_ID",
                "FCIL_BSTN",
                "FCIL_QINQ",
                "FCIL_QINQ_TYPE",
                "FCIL_QINQ_VLAN",
                "FCIL_ACTIVE_STATUS",
                "FCIL_CREATED_BY",
                "FCIL_CREATED_ON",
                "FCIL_MODIFIED_BY",
                "FCIL_MODIFIED_ON",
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

    function getScenario() {
        if (null == $this->scenario) {
            array(
                'validate' => array('FCIL_BSTN', 'FCIL_QINQ', 'FCIL_QINQ_TYPE', 'FCIL_QINQ_VLAN')
            );
        }
    }

    function validateFields() {
        $error_status = array();
        foreach($this->scenario['validate'] as $field){
            if(empty($this->$field)){
                $error_status[$field] = 'Cannot be blank!';
            }
        }
        if(empty($error_status))
            return true;
        else
            return $error_status;
    }

}
