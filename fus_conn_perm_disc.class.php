<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R Vetrithilagam
# DATE	       : 27/10/2009
# DESCRIPTION  : FUS_CONNECTIVITY_MAIL_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_PERM_DISC extends DBObject
{
	var $FCPD_ID;
	var $FCPD_LINK_ID;
	var $FCPD_INSTANCE_ID;
	var $FCPD_CPE_REMARKS;
	var $FCPD_CPE_USER;
	var $FCPD_CPE_MODIFIED_ON;
	var $FCPD_CPE_STATUS;
	var $FCPD_FTE_REMARKS;
	var $FCPD_FTE_USER;
	var $FCPD_FTE_GROUP;
	var $FCPD_FTE_MODIFIED_ON;
	var $FCPD_FTE_STATUS;
	var $FCPD_CCS_REMARKS;
	var $FCPD_CCS_UPLOAD;
	var $FCPD_CCS_USER;
	var $FCPD_CCS_MODIFIED_ON;
	var $FCPD_CCS_STATUS;
	var $FCPD_ACTIVE_STATUS; 
	var $FCPD_COM_REMARKS;
	var $FCPD_COM_USER;
	var $FCPD_COM_MODIFIED_ON;
	var $FCPD_COM_STATUS;
	var $FCPD_SU_COLLECT;
	var $FCPD_LINK_DISCON;
	var $FCPD_COM_ASSO;
	var $FCPD_RETR_DATE;
	var $FCPD_CLOSED_DATE;
	var $FCPD_DISCON_DATE;
	var $FCPD_BSO_COM;
	var $FCPD_OPG_ADV_NOTE;
	var $FCPH_SU_RET;  
	var $FCPH_COND_SU;  
	var $FCPD_HEADER_ID;
	var $FCPD_NON_RETRIEVABLE;  
	var $FCPD_CPE_COMP_DATE;
	var $FCPD_HOLD_ON;
	/* FOR DEALLOCATED */
	var $FCPD_DEALLOCATED_REMARKS;
	var $FCPD_DEALLOCATED_DATE;
	var $FCPD_DEALLOCATED_BY;
	
	/* FOR POLLING:02-01-13 */
	var $FCPD_POLLING_REMARKS;
	var $FCPD_POLLING_DATE;
	var $FCPD_POLLING_BY;

	/*Automated Polling */
	var $FCPD_CPE_PE_IP;
	var $FCPD_CPE_PE_INTERFACE;
	var $FCPD_REMARKS_NOT_RETR;
	var $FCPD_PENDING_STATUS;
	var $FCPD_TOWER_RET_DATE;
	var $FCPD_TOWER_RET_STATUS;
	var $FCPD_ATTEMPT_DATE;

    var $FCPD_FCS_REMARKS;
    var $FCPD_FCS_UPDATED_ON;
    var $FCPD_FCS_UPDATED_BY;
    var $FCPD_FCS_FLOW_STATUS;
	var $FCPD_SUR_REMARKS;
    var $FCPD_FILE_UPLOAD;
    var $FCPD_VERIFIED_REMARKS;
	var $FCPD_FCS_REASON;
	var $FCPD_CCS_UPDT_REMARKS;

	function FUS_CONN_PERM_DISC($FCPD_ID=null)
	{
		parent::DBObject("FUS_CONN_PERM_DISC", array("FCPD_ID"));
		$result = null;
		if (null != $FCPD_ID)
		{
			$this->FCPD_ID = $FCPD_ID;
			$result = $this->Load($this->FCPD_ID);
		}

		return $result;
	}

	function Load($FCPD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPD_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;
		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FCPD_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCPD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPD_ID);

		return $result;
	}


	function Delete($FCPD_ID=null)
	{
		if (null != $FCPD_ID)
		{
			$result = $this->DeleteByPK(array($FCPD_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array("FCPD_ID",
			"FCPD_LINK_ID",
			"FCPD_INSTANCE_ID",
			"FCPD_CPE_REMARKS",
			"FCPD_CPE_USER",
			"FCPD_CPE_MODIFIED_ON",
			"FCPD_CPE_STATUS",
			"FCPD_FTE_REMARKS",
			"FCPD_FTE_USER",
			"FCPD_FTE_GROUP",
			"FCPD_FTE_MODIFIED_ON",
			"FCPD_FTE_STATUS",
			"FCPD_CCS_REMARKS",
			"FCPD_CCS_UPLOAD",
			"FCPD_CCS_USER",
			"FCPD_CCS_MODIFIED_ON",
			"FCPD_CCS_STATUS",
			"FCPD_COM_REMARKS",
			"FCPD_COM_USER",
			"FCPD_COM_MODIFIED_ON",
			"FCPD_COM_STATUS",
			"FCPD_SU_COLLECT",
			"FCPD_LINK_DISCON",
			"FCPD_COM_ASSO",
			"FCPD_RETR_DATE",
			"FCPD_CLOSED_DATE",
			"FCPD_DISCON_DATE",
			"FCPD_BSO_COM",
			"FCPD_OPG_ADV_NOTE",
			"FCPH_SU_RET",  
			"FCPH_COND_SU",
			"FCPD_HEADER_ID",
			"FCPD_NON_RETRIEVABLE",  
			"FCPD_CPE_COMP_DATE",
			"FCPD_ACTIVE_STATUS",
			"FCPD_HOLD_ON",
			"FCPD_DEALLOCATED_REMARKS",
			"FCPD_DEALLOCATED_DATE",
			"FCPD_DEALLOCATED_BY",
			"FCPD_POLLING_REMARKS",
			"FCPD_POLLING_DATE",
			"FCPD_POLLING_BY",
			"FCPD_CPE_PE_IP",
			"FCPD_CPE_PE_INTERFACE",
			"FCPD_REMARKS_NOT_RETR",
			"FCPD_PENDING_STATUS",
			"FCPD_TOWER_RET_DATE",
			"FCPD_TOWER_RET_STATUS",
			"FCPD_ATTEMPT_DATE",
            "FCPD_FCS_REMARKS",
            "FCPD_FCS_UPDATED_ON",
            "FCPD_FCS_UPDATED_BY",
            "FCPD_FCS_FLOW_STATUS",
			"FCPD_SUR_REMARKS",
            "FCPD_FILE_UPLOAD",
            "FCPD_VERIFIED_REMARKS",
			"FCPD_FCS_REASON",
			"FCPD_CCS_UPDT_REMARKS"
			);
		}
	}

	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}
	function getList($fields,$tables,$contion)
	{
		$query="select $fields from  $tables  where  $contion ";
		return DB::ExecuteQuery($query);
	}

	function updateInstance($instance_id,$link_id)
	{
		$query="update SIFY_ITEM_DISCONNECTION set ATTRIBUTE15='Y' where instance_id='".$instance_id."' and external_reference='".$link_id."' and INSTALLBASE_STATUS='EXPIRED'";
		return DB::ExecuteNonQuery($query);
	}

	function UpdateDelStatus($link_id)
	{
		$query="UPDATE SIFY_ORDER_LINES_ALL SET PMG_ATTRIBUTE1='D' WHERE LINK_ID='".$link_id."'";
		return DB::ExecuteNonQuery($query);

	}

	function UpdateDelStat($link_id)
	{
		
		$delQry="UPDATE FUS_CONN_IMPL SET FCI_ACTIVE_STATUS='D' WHERE FCI_LINKID='".$link_id."'";
		return DB::ExecuteNonQuery($delQry);
	}

	function UpdateShiftPermStat($link_id)
	{
		$query="UPDATE FUS_CONN_IMPL SET FCI_ACTIVE_STATUS='SD' WHERE FCI_LINKID='".$link_id."' AND FCI_ACTIVE_STATUS='SC'";
		return DB::ExecuteNonQuery($query);

	}

	public function VIEW_RESULT($FCPD_ID){

		$query 		= "SELECT * FROM FUS_CONN_PERM_DISC WHERE  FCPD_ID='".$FCPD_ID."'";
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {
			$this->ConnlinkResult->{$akey} = $aval;
		}

		return 	$this->ConnlinkResult;
	}
	function getFCIID($link_id)
	{
		$query="select FCI_ID from FUS_CONN_IMPL where FCI_LINKID='".$link_id."'";

		return DB::ExecuteQuery($query);
//2832
	}
	function getFID($fci_id)
	{
		$query="select FCIC_ID from FUS_CONN_IMPL_CPE where FCI_ID='".$fci_id."'";
		return DB::ExecuteQuery($query);
	}

	function LoadByPermDisInsID($lnkID,$insID)
	{
		$query="SELECT A.*, TO_CHAR(FCPD_CPE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CPE_MODIFIED_ON, TO_CHAR(FCPD_FTE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_FTE_MODIFIED_ON, TO_CHAR(FCPD_CCS_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CCS_MODIFIED_ON, TO_CHAR(FCPD_COM_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_COM_MODIFIED_ON FROM FUS_CONN_PERM_DISC A WHERE FCPD_LINK_ID='".$lnkID."' AND FCPD_ACTIVE_STATUS='Y'";
		// AND FCPD_INSTANCE_ID='".$insID."'
		return DB::ExecuteQuery($query);
	}
	function LoadByPermDisInsID_SLM($lnkID,$insID) // Added by Ayyanar 07-03-2023
	{
		   $query="SELECT A.*, TO_CHAR(FCPD_CPE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CPE_MODIFIED_ON, TO_CHAR(FCPD_FTE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_FTE_MODIFIED_ON, TO_CHAR(FCPD_CCS_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CCS_MODIFIED_ON, TO_CHAR(FCPD_COM_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_COM_MODIFIED_ON FROM FUS_CONN_PERM_DISC A WHERE FCPD_LINK_ID='".$lnkID."' AND FCPD_INSTANCE_ID='".$insID."' AND FCPD_ACTIVE_STATUS='SLM'";
		//die;
		return DB::ExecuteQuery($query);
	}
	function LoadByPermDisLink($lnkID)
	{
		$query="SELECT A.*, TO_CHAR(FCPD_CPE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CPE_MODIFIED_ON, TO_CHAR(FCPD_FTE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_FTE_MODIFIED_ON, TO_CHAR(FCPD_CCS_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CCS_MODIFIED_ON, TO_CHAR(FCPD_COM_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_COM_MODIFIED_ON FROM FUS_CONN_PERM_DISC A WHERE FCPD_LINK_ID='".$lnkID."' AND FCPD_ACTIVE_STATUS='Y'";
		return DB::ExecuteQuery($query);
	}
		
	function LoadByShiftPermDisc($lnkID,$headerID)
	{
		$query="SELECT A.*, TO_CHAR(FCPD_CPE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CPE_MODIFIED_ON, TO_CHAR(FCPD_FTE_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_FTE_MODIFIED_ON, TO_CHAR(FCPD_CCS_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_CCS_MODIFIED_ON, TO_CHAR(FCPD_COM_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCPD_COM_MODIFIED_ON FROM FUS_CONN_PERM_DISC A WHERE FCPD_LINK_ID='".$lnkID."' AND FCPD_HEADER_ID='".$headerID."' AND FCPD_ACTIVE_STATUS='Y'";
		return DB::ExecuteQuery($query);
	}

	
	function getHardDet($headID)
	{
		$query="SELECT distinct(a.CUSTOMER_JOB), a.ORDERED_ITEM, a.ORDERED_QUANTITY, a.UNIT_SELLING_PRICE FROM SIFY_ORDER_LINE_VIEW a, SIFY_ORDER_LINES_ALL b WHERE a.HEADER_ID='".$headID."' AND a.SHIP_FROM in ('SEC','SES') AND a.HEADER_ID=b.HEADER_ID AND b.BUSINESS_LINE='Networking' AND b.OPG_FORM_CONTEXT='Product'";
		return DB::ExecuteQuery($query);
	}
	
	function LoadWsgGrpName($WSG_GRPID)
	{
		$query="SELECT FFGM_GNAME FROM FUS_FEA_GRP_MAS WHERE FFGM_GID='".$WSG_GRPID."' AND FFGM_GSTATUS='Y'";
		return DB::ExecuteQuery($query);
	} 
	
	
	function updateFlexi($link)
	{
		$query = "select FCIF_ID,fcif_link_id from FUS_CONN_IMPL_FLEXI where fcif_link_id like '%".$link."%'";
		$res = DB::ExecuteQuery($query);
		$flexi_id= explode(',',$res[0]['FCIF_LINK_ID']);
		foreach ($flexi_id  as  $val)
		{
			if($link!=$val)
				$update[]=$val;
		}
		$sql="update FUS_CONN_IMPL_FLEXI set fcif_link_id='".implode(",",$update)."' where FCIF_ID='".$res[0]['FCIF_ID']."'";
		$res = DB::ExecuteQuery($sql);
	}
	
}
?>