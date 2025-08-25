<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE	       : 21/06/2011
# DESCRIPTION  : FUS_CONNECTIVITY_CPE MASTER CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_CPE extends DBObject
{
	var $FCIC_ID;
	var $FCIC_WANIP;
	//var $FCIC_LOOPBACKIP;
	//var $FCIC_L2TP;
	//var $FCIC_LNSIP;
	//var $FCIC_HYPER_IP;
	//var $FCIC_FRAMED_IP;
	//var $FCIC_DIALED_ID;
	//var $FCIC_DIAL_PWD;
	//var $FCIC_TERMIN_PEIP;
	var $FCIC_TERMIN_PEINTER;
	//var $FCIC_VLANID;
	//var $FCIC_ADDITIONAL_VLANID;
	//var $FCIC_VRF;
	//var $FCIC_RD;
	//var $FCIC_RT;
	//var $FCIC_VCID;
	//var $FCIC_REMOTE_PEIP;
	var $FCIC_IPALLOC_REMARKS;
	var $FCIC_LINKCONF_REMARKS;
	var $FCIC_LINKCONF_UPDATEDON;
	var $FCIC_LINK_ASSIGN_REMARKS;
	var $FCIC_IPALLOC_CREATEDON;
	var $FCIC_IPALLOC_CREATEDBY;
	var $FCIC_LINK_ASSIGNEDBY;
	var $FCIC_LINK_ASSIGNEDON;
	var $FCIC_LINK_ASSIGNEDNAME;
	var $FCIC_ACTIVE_STATUS;
	var $FCIC_FLOW_STATUS;
	var $FCI_ID;
	//var $preIPResult;  
	var $FCIC_SSN_ID;
	var $FCIC_SSN_PASSWORD;
	var $FCIC_UPLOAD_FNAME;
	//var $FCIC_PARTNER_NETW;
	//var $FCIC_PARTNER_ORDER;
	//var $FCIC_NNI_PATH;
	//var $FCIC_NNI_VALUE;
	//var $FCIC_NNI_IP;
	//var $FCIC_DLCI_VALUE;
	//var $FCIC_PARTNER_IMPORT;
	//var $FCIC_PARTNER_EXPORT;
	//var $FCIC_CUST_TE_ROUTER;   
	//var $FCIC_SIFY_INT_IP;
	//var $FCIC_VC_ID;
	//var $FCIC_SEC_NNI_PATH;
	//var $FCIC_SEC_NNI_VALUE;
	//var $FCIC_SEC_NNI_IP;
	//var $FCIC_SEC_DLCI_VALUE;
	//var $FCIC_TER_NNI_PATH;
	//var $FCIC_TER_NNI_VALUE;
	//var $FCIC_TER_NNI_IP;
	//var $FCIC_TER_DLCI_VALUE;
	//var $FCIC_UTMIP;
	//var $FCIC_VDOM;
	//var $FCIC_PRESHARE;

	// FIELD ADDED MAY 03 2011
	//var $FCIC_VSAT_IP;
	//var $FCIC_VSAT_ROUTER_IP;
	var $FCIC_LAN_IP_DISP;
	var $FCIC_OA_MODIFIED_ON;
	var $FCIC_OA_MODIFIED_BY;
	var $FCIC_INTERNET_VLAN;		
	var $FCIC_VLAN;			
	var $FCIC_PUBLIC_IP;			
	var $FCIC_PUBLIC_IP_SUBNET;	
	var $FCIC_PRIVATE_IP;		
	var $FCIC_PRIVATE_IP_SUBNET; 
	var $FCIC_VDOM_NAME;			
	var $FCIC_FORTIGATE_IP;		
	var $FCIC_USERNAME;			
	var $FCIC_PWD;				
	var $FCIC_GATEWAY_IP;		
	var $FCIC_RSA_TOKEN_MAP;		
	var $FCIC_PRESHARE_KEY;	

	function FUS_DEMO_IMPL_CPE($FCIC_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_CPE", array("FCIC_ID"));
		$result = null;
		if (null != $FCIC_ID)
		{
			$this->FCIC_ID = $FCIC_ID;
			$result = $this->Load($this->FCIC_ID);
		}

		return $result;
	}

	function Load($FCIC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIC_ID)))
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
		//		$this->FCIC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIC_ID);

		return $result;
	}


	function Delete($FCIC_ID=null)
	{
		if (null != $FCIC_ID)
		{
			$result = $this->DeleteByPK(array($FCIC_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCIC_ID",
			"FCIC_WANIP",
		//	"FCIC_LOOPBACKIP",
		//	"FCIC_L2TP",
		//	"FCIC_LNSIP",
		//	"FCIC_HYPER_IP",
		//	"FCIC_FRAMED_IP",
		//	"FCIC_DIALED_ID",
		//	"FCIC_DIAL_PWD", 
		//	"FCIC_TERMIN_PEIP",
			"FCIC_TERMIN_PEINTER",
		//	"FCIC_VLANID",
		//	"FCIC_ADDITIONAL_VLANID",
		//	"FCIC_VRF",
		//	"FCIC_RD",
		//	"FCIC_RT",
		//	"FCIC_VCID",
		//	"FCIC_REMOTE_PEIP",
			"FCIC_IPALLOC_REMARKS",
			"FCIC_LINKCONF_REMARKS",
			"FCIC_LINKCONF_UPDATEDON",
			"FCIC_LINK_ASSIGN_REMARKS",
			"FCIC_IPALLOC_CREATEDON",
			"FCIC_IPALLOC_CREATEDBY",
			"FCIC_LINK_ASSIGNEDBY",
			"FCIC_LINK_ASSIGNEDON",
			"FCIC_LINK_ASSIGNEDNAME",
			"FCIC_ACTIVE_STATUS",
			"FCIC_FLOW_STATUS",  
			"FCIC_SSN_ID",
			"FCIC_SSN_PASSWORD",
			"FCIC_UPLOAD_FNAME",
			"FCI_ID",
		//	"FCIC_PARTNER_NETW",
		//	"FCIC_PARTNER_ORDER",
		//	"FCIC_NNI_PATH",
		//	"FCIC_NNI_VALUE",
		//	"FCIC_NNI_IP",
		//	"FCIC_DLCI_VALUE",
		//	"FCIC_PARTNER_IMPORT",
		//	"FCIC_PARTNER_EXPORT",
		//	"FCIC_CUST_TE_ROUTER",  
		//	"FCIC_SIFY_INT_IP",
		//	"FCIC_SEC_NNI_PATH",
		//	"FCIC_SEC_NNI_VALUE",
		//	"FCIC_SEC_NNI_IP",
		//	"FCIC_SEC_DLCI_VALUE",
		//	"FCIC_TER_NNI_PATH",
		//	"FCIC_TER_NNI_VALUE",
		//	"FCIC_TER_NNI_IP",
		//	"FCIC_TER_DLCI_VALUE",    
		//	"FCIC_UTMIP",
		//	"FCIC_VDOM",
		//	"FCIC_PRESHARE",
		//	"FCIC_VC_ID",
		//	"FCIC_VSAT_IP",
		//	"FCIC_VSAT_ROUTER_IP",
		//	"FCIC_VSAT_INTERFACE",
			"FCIC_LAN_IP_DISP",
			"FCIC_OA_MODIFIED_ON",
			"FCIC_OA_MODIFIED_BY",
			"FCIC_INTERNET_VLAN",		
			"FCIC_VLAN",			
			"FCIC_PUBLIC_IP",			
			"FCIC_PUBLIC_IP_SUBNET",	
			"FCIC_PRIVATE_IP",		
			"FCIC_PRIVATE_IP_SUBNET", 
			"FCIC_VDOM_NAME",			
			"FCIC_FORTIGATE_IP",		
			"FCIC_USERNAME",			
			"FCIC_PWD",				
			"FCIC_GATEWAY_IP",		
			"FCIC_RSA_TOKEN_MAP",		
			"FCIC_PRESHARE_KEY");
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
	
	function LoadByCPEEng()
	{
		$query = "SELECT distinct(c.FUA_LOGINNAME) FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-CPELINK' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	

	function LoadByCPEPID($fciID)
	{
		$query = "SELECT FCIC_ID FROM FUS_DEMO_IMPL_CPE WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	} 

	
	function LoadByFeaDetail($fciID,$fID=null,$headerID=null)   
	{
		
		if($fID != null)
		{
			 $query = "SELECT A.*, B.*, C.*, TO_CHAR(FCI_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_MODIFIED_ON, TO_CHAR(FCI_LINKACT_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_LINKACT_UPDATEDON, TO_CHAR(FCI_PORTIR_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_PORTIR_UPDATEDON, TO_CHAR(FCI_SUIR_UPLOAD_DATE,'DD-MM-YYYY HH12:MI:SS AM') as FCI_SUIR_UPLOAD_DATE, TO_CHAR(FCIC_IPALLOC_CREATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCIC_IPALLOC_CREATEDON, TO_CHAR(FCIC_LINKCONF_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCIC_LINKCONF_UPDATEDON, TO_CHAR(FCIC_LINK_ASSIGNEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCIC_LINK_ASSIGNEDON FROM OLD_LINK_VIEW A,FUS_DEMO_IMPL B, FUS_DEMO_IMPL_CPE C WHERE A.LINK_ID = B.FCI_LINKID AND A.HEADER_ID =  B.FCI_HEADER_ID AND B.FCI_ID = C.FCI_ID AND C.FCIC_ID='".$fID."'";
		}
		else
		{
			 $query = "SELECT A.*, B.*, TO_CHAR(FCI_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_MODIFIED_ON, TO_CHAR(FCI_LINKACT_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_LINKACT_UPDATEDON, TO_CHAR(FCI_PORTIR_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCI_PORTIR_UPDATEDON, TO_CHAR(FCI_SUIR_UPLOAD_DATE,'DD-MM-YYYY HH12:MI:SS AM') as FCI_SUIR_UPLOAD_DATE  FROM OLD_LINK_VIEW A,FUS_DEMO_IMPL B WHERE A.LINK_ID = B.FCI_LINKID AND A.HEADER_ID =  B.FCI_HEADER_ID AND B.FCI_ID='".$fciID."'";
		}
		

		return DB::ExecuteQuery($query);
	}

	function LoadByEtherDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIM_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIM_CREATED_ON FROM FUS_DEMO_IMPL_METRO A WHERE FCI_ID='".$fciID."' AND FCIM_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	function LoadByFiberDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIF_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIF_CREATED_ON FROM FUS_DEMO_IMPL_FIBER A WHERE FCI_ID='".$fciID."' AND FCIF_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	} 

	function LoadBylineDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIL_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIL_CREATED_ON  FROM FUS_DEMO_IMPL_LEASEDLINE A WHERE FCI_ID='".$fciID."' AND FCIL_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	} 

	function LoadByWireDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIW_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIW_MODIFIED_ON  FROM FUS_DEMO_IMPL_WIRELESS A WHERE FCI_ID='".$fciID."' AND FCIW_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByIsdnDetail($fciID) 
	{
		$query = "SELECT A.*, TO_CHAR(FCII_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCII_CREATED_ON FROM FUS_DEMO_IMPL_ISDN A WHERE FCI_ID='".$fciID."' AND FCII_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByPstnDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCIP_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIP_CREATED_ON FROM FUS_DEMO_IMPL_PSTN A WHERE FCI_ID='".$fciID."' AND FCIP_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	function LoadBy3gdataDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCI3G_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCI3G_CREATED_ON FROM FUS_DEMO_IMPL_3GDATACARD A WHERE FCI_ID='".$fciID."' AND FCI3G_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByvsatDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCIV_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIV_CREATED_ON FROM FUS_DEMO_IMPL_VSAT A WHERE FCI_ID='".$fciID."' AND FCIV_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	
	function updateWireDetail($FCI_ID, $terInf)
	{
		$query = "UPDATE FUS_DEMO_IMPL_WIRELESS SET FCIW_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIW_ACTIVE_STATUS='Y'";  

		return DB::ExecuteQuery($query);
	} 

	function updateEthDetail($FCI_ID, $terInf)
	{
		$query = "UPDATE FUS_DEMO_IMPL_METRO SET FCIM_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIM_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	function updateLineDetail($FCI_ID, $terInf)
	{
		 $query = "UPDATE FUS_DEMO_IMPL_LEASEDLINE SET FCIL_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIL_ACTIVE_STATUS='Y'"; 

		return DB::ExecuteQuery($query);
	}
	
	function LoadByRemarkDetail($fciID)
	{
		$query = "SELECT FCIC_LINKCONF_REMARKS, FCIC_LNSIP, FCIC_SSN_ID, FCIC_SSN_PASSWORD, FCIC_TERMIN_PEIP, FCIC_TERMIN_PEINTER, FCIC_UPLOAD_FNAME FROM FUS_DEMO_IMPL_CPE WHERE FCI_ID='".$fciID."' AND FCIC_ACTIVE_STATUS='Y'";
		
		return DB::ExecuteQuery($query);
	}
	
	function LoadByPreIPRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_ACTIVE_STATUS='N' AND a.FCI_TRK_STATUS >=31 ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult;

	}

	function LoadByPreConfRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_ACTIVE_STATUS='N' AND a.FCI_TRK_STATUS >=31 ORDER BY b.FCI_ID DESC";

		
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preConfResult->{$akey} = $aval;
		}

		return $this->preConfResult;

	}
	
	function LoadByPreLANIPRes($preFcicID)
	{
		$query = "SELECT FCLM_LAN_IP FROM FUS_CONN_LANIP_MAS WHERE FCIC_ID='".$preFcicID."' AND FCLM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);
	}

	function LoadByPreLineRes($lnkID)
	{
		$query = "SELECT b.FCIL_TER_PEIP, b.FCIL_TERPE_INTERFACE, c.FCIC_LINKCONF_REMARKS FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_LEASEDLINE b, FUS_DEMO_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIL_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult;

	}

	function LoadByPreWireRes($lnkID)
	{
		$query = "SELECT b.FCIW_TER_PEIP, b.FCIW_TERPE_INTERFACE, b.FCIW_SWITCH_PORT_NO, b.FCIW_SWITCH_PORT_IP, c.FCIC_LINKCONF_REMARKS FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_WIRELESS b, FUS_DEMO_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIW_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult; 

	}
	
	function LoadByPreEthRes($lnkID)
	{
		$query = "SELECT b.FCIM_TERPE_IP, b.FCIM_TERPE_INTERFACE, c.FCIC_LINKCONF_REMARKS FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_METRO b, FUS_DEMO_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIM_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult; 

	} 

	function LoadByPreFibRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_DEMO_IMPL a, FUS_DEMO_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND  a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult; 

	} 

	function LoadByCCSDetail($fciID)   
	{
		$query = "SELECT A.*, TO_CHAR(FCC_CREATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCC_CREATEDON, TO_CHAR(FCC_ASSIGNED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCC_ASSIGNED_ON FROM FUS_CONN_CCSHANDOVER A WHERE FCI_ID='".$fciID."' AND FCC_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByOPGDetail($fciID)   
	{
		$query = "SELECT A.*, TO_CHAR(FCIO_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIO_CREATED_ON FROM FUS_DEMO_IMPL_OPG A WHERE FCI_ID='".$fciID."' AND FCIO_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByFCICID($fciID)  
	{
		$query = "SELECT FCIC_ID,FCIC_LINK_ASSIGNEDNAME,FCIC_LINK_ASSIGN_REMARKS FROM FUS_DEMO_IMPL_CPE WHERE FCI_ID='".$fciID."' AND FCIC_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function UpdateWire($fciID,$PortNo,$PortIP)  
	{
		$query = "UPDATE FUS_DEMO_IMPL_WIRELESS SET FCIW_SWITCH_PORT_NO='".$PortNo."', FCIW_SWITCH_PORT_IP='".$PortIP."' WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	} 

	function LoadByRSDE($fciID)   
	{
		$query = "SELECT FCI_CONT_PERSON_NAME,FCI_CONT_PERSON_EMAIL,FCI_CONT_PERSON_PHONE,FCI_CNSE_SUBMIT_REMARKS FROM FUS_DEMO_IMPL WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	}
		
}
?>