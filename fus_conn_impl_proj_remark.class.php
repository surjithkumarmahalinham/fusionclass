<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 28-04-2015
# DESCRIPTION  : PROJECT REMARKS
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_IMPL_PROJ_REMARK extends DBObject {

    var $FRL_ID;
    var $FCI_ID;
    var $FRL_REMARKS;
    var $FRL_ACTIVE_STATUS;
    var $FRL_CREATED_ON;
    var $FRL_CREATED_BY;
    var $FRL_UPDATED_ON;
    var $FRL_UPDATED_BY;

    function FUS_CONN_IMPL_PROJ_REMARK($FRL_ID = null) {

        parent::DBObject("FUS_CONN_IMPL_PROJ_REMARK", array("FRL_ID"));

        if (null != $FRL_ID) {
            $this->FRL_ID = $FRL_ID;
            $result = $this->Load($this->FRL_ID);
        }
        return $result;
    }

    function Load($FRL_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FRL_ID))) {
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
        if (null == $valuesArray) {
            $tmpArray = $this->GetValuesFromFields();
            foreach ($tmpArray as $key => $val) {
                if (!empty($val))
                    $valuesArray[$key] = $val;
            }
        }

        $result = $this->UpdateByPK(array($this->FRL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FRL_ID);

        return $result;
    }

    function Delete($FRL_ID = null) {
        if (null != $FRL_ID) {
            $result = $this->DeleteByPK(array($FRL_ID), $rowsDeleted);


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
                "FRL_ID",
                "FCI_ID",
                "FRL_REMARKS",
                "FRL_ACTIVE_STATUS",
                "FRL_CREATED_ON",
                "FRL_CREATED_BY",
                "FRL_UPDATED_ON",
                "FRL_UPDATED_BY",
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

    function SaveorUpdate($fci_id, $remarks, $by) {
        $frl_fci_id = $this->SelectRows('MAX(FRL_ID) FRL_ID,FCI_ID,FRL_REMARKS', " FCI_ID ='$fci_id'  GROUP BY FRL_ID,FCI_ID,FRL_REMARKS ");
        $this->FRL_REMARKS = $remarks;
        $tot_rem = (string)$frl_fci_id[0]['FRL_REMARKS'].$remarks;
        if (count($frl_fci_id) > 0 && strlen($tot_rem) < 4000) {
            $this->FRL_ID = $frl_fci_id[0]['FRL_ID'];
            $this->FCI_ID = $frl_fci_id[0]['FCI_ID'];
             $this->FRL_REMARKS = $tot_rem;
            $this->FRL_UPDATED_BY = $by;
            $this->FRL_UPDATED_on = $this->sysDate();
            if ($this->Update()) {
                return true;
            } else {
                return false;
            }
        } else {
            $this->FCI_ID = $fci_id;
            $this->FRL_CREATED_BY = $by;
            $this->FRL_ACTIVE_STATUS = 'Y';
            if ($this->Insert()) {
                return true;
            } else {
                return false;
            }
        }
    }
    
    function getRemarks($fci_id){
        $ret_remarks = '';
        $remarks = $this->SelectRows('FRL_REMARKS', " FCI_ID ='$fci_id' AND FRL_ACTIVE_STATUS='Y'");
        
        if(count($remarks) > 0){
            foreach($remarks as $remark){
                $ret_remarks .= (string)$remark['FRL_REMARKS'];
            }
        }
        return $ret_remarks;
    }

}
