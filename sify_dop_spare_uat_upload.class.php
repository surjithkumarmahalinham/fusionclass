 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 25-11-2014
# DESCRIPTION  : SIFY_DOP_SPARE_UAT_UPLOAD

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class SIFY_DOP_SPARE_UAT_UPLOAD extends DBObject {

 	var $SDSU_ID;
	var $SDSU_SITE_CODE;
	var $SDSU_UAT_FILE;
	var $SDSU_CREATED_BY;
	var $SDSU_CREATED_ON;
	var $SDSU_UPDATED_BY;
	var $SDSU_UPDATED_ON;
	var $SDSU_ACTIVE_STATUS;
	var $SDSU_REMARKS;

function SIFY_DOP_SPARE_UAT_UPLOAD($SDSU_ID = null) { 

        parent::DBObject("DOP.SIFY_DOP_SPARE_UAT_UPLOAD", array("SDSU_ID"));

        if (null != $SDSU_ID) {
            $this->SDSU_ID = $SDSU_ID;
            $result = $this->Load($this->SDSU_ID);
        }
        return $result;

    }

function Load($SDSU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($SDSU_ID)))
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

        $result = $this->UpdateByPK(array($this->SDSU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDSU_ID);

        return $result;
    }

function Delete($SDSU_ID = null) {
        if (null != $SDSU_ID) {
            $result = $this->DeleteByPK(array($SDSU_ID), $rowsDeleted);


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
	"SDSU_ID",
	"SDSU_SITE_CODE",
	"SDSU_UAT_FILE",
	"SDSU_CREATED_BY",
	"SDSU_CREATED_ON",
	"SDSU_UPDATED_BY",
	"SDSU_UPDATED_ON",
	"SDSU_ACTIVE_STATUS",
	"SDSU_REMARKS",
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