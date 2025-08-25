<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-07-2015
# DESCRIPTION  : SIFY_DOP_LINK_CLOSURE
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class SIFY_DOP_LINK_CLOSURE extends DBObject {

    var $SDLC_ID;
    var $SDLC_SITE_CODE;
    var $SDLC_PO_INI_DATE;
    var $SDLC_TERM_DATE;
    var $SDLC_DOC;
    var $SDLC_REMARKS;
    var $SDLC_ACTIVE_STATUS;
    var $SDLC_CREATED_BY;
    var $SDLC_CREATED_ON;
    var $SDLC_UPDATED_BY;
    var $SDLC_UPDATED_ON;
    var $SDLC_BLLNG;
    var $SDLC_BLLNG_APPROVED_BY;
    var $SDLC_BLLNG_APPROVED_ON;
    var $SDLC_FTE;
    var $SDLC_FTE_UPDATED_BY;
    var $SDLC_FTE_UPDATED_ON;

    function SIFY_DOP_LINK_CLOSURE($SDLC_ID = null) {

        parent::DBObject("DOP.SIFY_DOP_LINK_CLOSURE", array("SDLC_ID"));
        $result = array();
        if (null != $SDLC_ID) {
            $this->SDLC_ID = $SDLC_ID;
            $result = $this->Load($this->SDLC_ID);
        }
        return $result;
    }

    function Load($SDLC_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SDLC_ID))) {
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
        $result = $this->UpdateByPK(array($this->SDLC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDLC_ID);

        return $result;
    }

    function Delete($SDLC_ID = null) {
        if (null != $SDLC_ID) {
            $result = $this->DeleteByPK(array($SDLC_ID), $rowsDeleted);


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
                "SDLC_ID",
                "SDLC_SITE_CODE",
                "SDLC_PO_INI_DATE",
                "SDLC_TERM_DATE",
                "SDLC_DOC",
                "SDLC_REMARKS",
                "SDLC_ACTIVE_STATUS",
                "SDLC_CREATED_BY",
                "SDLC_CREATED_ON",
                "SDLC_UPDATED_BY",
                "SDLC_UPDATED_ON",
                "SDLC_BLLNG",
                "SDLC_BLLNG_APPROVED_BY",
                "SDLC_BLLNG_APPROVED_ON",
                "SDLC_FTE",
                "SDLC_FTE_UPDATED_BY",
                "SDLC_FTE_UPDATED_ON",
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
