<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 15-03-2016
# DESCRIPTION  : FUS_IMPL_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_IMPL_LOG extends DBObject {

 	var $FIL_ID;
	var $FCI_ID;
	var $FIL_TEAM;
	var $FIL_STATUS;
	var $FIL_CREATED_BY;
	var $FIL_CREATED_ON;
	var $FIL_ACTIVE_STATUS;
	var $FIL_REMARKS;

function FUS_IMPL_LOG($FIL_ID = null) { 

        parent::DBObject("FUS_IMPL_LOG", array("FIL_ID"));
        $result = array();
        if (null != $FIL_ID) {
            $this->FIL_ID = $FIL_ID;
            $result = $this->Load($this->FIL_ID);
        }
        return $result;

    }

function Load($FIL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FIL_ID)))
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

        $result = $this->UpdateByPK(array($this->FIL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FIL_ID);

        return $result;
    }

function Delete($FIL_ID = null) {
        if (null != $FIL_ID) {
            $result = $this->DeleteByPK(array($FIL_ID), $rowsDeleted);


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
			"FIL_ID",
			"FCI_ID",
			"FIL_TEAM",
			"FIL_STATUS",
			"FIL_CREATED_BY",
			"FIL_CREATED_ON",
			"FIL_ACTIVE_STATUS",
			"FIL_REMARKS"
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
	function implLogInsert($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
			//echo $fieldValuesArray['FCI_ID']; exit;
				echo $query = "insert into fus_impl_log (fil_id,fci_id,fil_team,fil_status,fil_created_by,fil_created_on,fil_active_status,fil_remarks,fil_rejected_by)
values(fus_impl_log_seq.nextval,'".$fieldValuesArray['FCI_ID']."','".$fieldValuesArray['TEAM']."','".$fieldValuesArray['STATUS']."','".$fieldValuesArray['CREATED_BY']."','".$fieldValuesArray['CREATED_ON']."','Y','".$fieldValuesArray['REMARKS']."','".$fieldValuesArray['REJECTED_BY']."')";
				$result = DB::ExecuteNonQuery($query);

        }
    }
} 