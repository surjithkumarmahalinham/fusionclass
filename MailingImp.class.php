<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_USERTYPE_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class MailingImp extends DBObject
{ 
	var $FMI_ID;
	var $FMI_ORDER_ID;
	var $FMI_LINK_ID;
	var $FMI_HEADER_ID;
	var $FMI_SOW_ID;
	var $FMI_CUST_NAME;
	var $FMI_CUST_EMAIL;
	var $FMI_CUST_CONTNO;
	var $FMI_RSDM_NAME;
	var $FMI_RSDM_ASSIGN_FTENAME;
	var $FMI_RSDM_ASSIGN_DATE;
	var $FMI_FTE_NAME;
	var $FMI_FTE_EMAIL;
	var $FMI_FTE_CONTNO;
	var $FMI_FTE_COMMENTS;
	var $FMI_FTE_L1_DATE;
	var $FMI_FTE_IRDATE;
	var $FMI_FTE_IRUPLOAD_NAME;
	var $FMI_FTE_PROJDOC_NAME;
	var $FMI_FTE_IRCOMMENTS;
	var $FMI_FTE_L2_DATE;
	var $FMI_MSGTECH_NAME;
	var $FMI_MSGTECH_COMMENTS;
    var $FMI_MSGTECH_UPDATE_DATE;
	var $FMI_OPG_NAME;
	var $FMI_OPG_COMMENTS;
	var $FMI_OPG_UPDATE_DATE;
	//var $FMI_FTE_L1_STATUS;
	//var $FMI_FTE_L2_STATUS;
	//var $FMI_MSGTECH_STATUS;
	//var $FMI_OPG_STATUS;
	var $FMI_IMPL_STATUS;  
	var $FMI_CUST_COMPANYNAME; 
 	

	function MailingImp($FMI_ID=null)
	{
		parent::DBObject("FUS_MAILING_IMP", array("FMI_ID"));

		if (null != $FMI_ID)
		{
			$this->FMI_ID = $FMI_ID;
			$result = $this->Load($this->FMI_ID);
		}

		return $result;
	}

	function Load($FMI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMI_ID)))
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
		//		$this->FMI_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMI_ID);

		return $result;
	}


	function Delete($FMI_ID=null)
	{
		if (null != $FMI_ID)
		{
			$result = $this->DeleteByPK(array($FMI_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FMI_ID",
										"FMI_ORDER_ID",
										"FMI_LINK_ID",
										"FMI_HEADER_ID",
										"FMI_SOW_ID",
										"FMI_CUST_NAME",
										"FMI_CUST_EMAIL",
										"FMI_CUST_CONTNO",
										"FMI_RSDM_NAME",
										"FMI_RSDM_ASSIGN_FTENAME",
										"FMI_RSDM_ASSIGN_DATE",
										"FMI_FTE_NAME",
										"FMI_FTE_EMAIL",
										"FMI_FTE_CONTNO",
										"FMI_FTE_COMMENTS",
										"FMI_FTE_L1_DATE",
										"FMI_FTE_IRDATE",
										"FMI_FTE_IRUPLOAD_NAME",
										"FMI_FTE_PROJDOC_NAME",
										"FMI_FTE_IRCOMMENTS",
										"FMI_FTE_L2_DATE",
										"FMI_MSGTECH_NAME",
										"FMI_MSGTECH_COMMENTS",
										"FMI_MSGTECH_UPDATE_DATE",
										"FMI_OPG_NAME",
										"FMI_OPG_COMMENTS",
										"FMI_OPG_UPDATE_DATE",
										//"FMI_FTE_L1_STATUS",
										//"FMI_FTE_L2_STATUS",
										//"FMI_MSGTECH_STATUS",
										//"FMI_OPG_STATUS",
										"FMI_IMPL_STATUS",
										"FMI_CUST_COMPANYNAME",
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

	function LoadByFTE()
	{
						
		$query = "SELECT c.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='EAS_MAILING_RSDE' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y'";
			
		return DB::ExecuteQuery($query);

	}
	function LoadByLink($lnkID)
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_LINK_ID='".$lnkID."'";
			
		return DB::ExecuteQuery($query);

	}
	function LoadByFTELevel1($usrName)
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS='1' AND FMI_RSDM_ASSIGN_FTENAME='".$usrName."'";
			
		return DB::ExecuteQuery($query);

	} 
	function LoadByFTELevel2($usrName)
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS='3' AND FMI_RSDM_ASSIGN_FTENAME='".$usrName."'";
			
		return DB::ExecuteQuery($query);

	}
	
	function LoadByMSG()
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS='2'";
			
		return DB::ExecuteQuery($query);

	}

	function LoadByID($FMI_ID)
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_ID='".$FMI_ID."'";
			
		return DB::ExecuteQuery($query);

	}
	
	function LoadByTrack()
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS!='5'";
			
		return DB::ExecuteQuery($query);

	} 

	function LoadByClosed()
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS='5'";
			
		return DB::ExecuteQuery($query);

	}

	function LoadByOPG()
	{
						
		$query = "SELECT * FROM FUS_MAILING_IMP WHERE FMI_IMPL_STATUS='4'";
			
		return DB::ExecuteQuery($query);

	}

	function LoadByCMPName($lnkID)
	{
						
		$query = "SELECT * FROM EAS_MAILING_ERP WHERE LINK_ID='".$lnkID."'";
			
		return DB::ExecuteQuery($query);

	}

	function UpdateByLinkID($lnkID)
	{
						
		$query = "UPDATE sify_order_lines_all SET LINK_MOVED_FROM_ERP='Y' WHERE link_id='".$lnkID."'";
			
		return DB::ExecuteQuery($query);

	}

	function GetGrpID($grpName)
	{
						
		$query = "select * from FUS_GROUP_MASTER where FGM_GNAME='".$grpName."' and FGM_GSTATUS='Y'";
			
		return DB::ExecuteQuery($query);

	}

	
}
?>