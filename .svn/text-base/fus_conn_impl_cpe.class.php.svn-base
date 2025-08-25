<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE	       : 19/10/2009
# UPDATED BY   : PRABU N
# UPDATED ON   : 22-05-2015
# DESCRIPTION  : FUS_CONNECTIVITY_CPE MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_CPE extends DBObject
{
	var $FCIC_ID;
	var $FCIC_WANIP;
	var $FCIC_LOOPBACKIP;
	var $FCIC_L2TP;
	var $FCIC_LNSIP;
	var $FCIC_HYPER_IP;
	var $FCIC_FRAMED_IP;
	var $FCIC_DIALED_ID;
	var $FCIC_DIAL_PWD;
	var $FCIC_TERMIN_PEIP;
	var $FCIC_TERMIN_PEINTER;
	var $FCIC_VLANID;
	var $FCIC_ADDITIONAL_VLANID;
	var $FCIC_VRF;
	var $FCIC_RD;
	var $FCIC_RT;
	var $FCIC_VCID;
	var $FCIC_REMOTE_PEIP;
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
	var $preIPResult;  
	var $FCIC_SSN_ID;
	var $FCIC_SSN_PASSWORD;
	var $FCIC_UPLOAD_FNAME;
	var $FCIC_PARTNER_NETW;
	var $FCIC_PARTNER_ORDER;
	var $FCIC_NNI_PATH;
	var $FCIC_NNI_VALUE;
	var $FCIC_NNI_IP;
	var $FCIC_DLCI_VALUE;
	var $FCIC_PARTNER_IMPORT;
	var $FCIC_PARTNER_EXPORT;
	var $FCIC_CUST_TE_ROUTER;   
	var $FCIC_SIFY_INT_IP;
	var $FCIC_VC_ID;
	var $FCIC_SEC_NNI_PATH;
	var $FCIC_SEC_NNI_VALUE;
	var $FCIC_SEC_NNI_IP;
	var $FCIC_SEC_DLCI_VALUE;
	var $FCIC_TER_NNI_PATH;
	var $FCIC_TER_NNI_VALUE;
	var $FCIC_TER_NNI_IP;
	var $FCIC_TER_DLCI_VALUE;
	var $FCIC_UTMIP;
	var $FCIC_VDOM;
	var $FCIC_PRESHARE;

	// FIELD ADDED MAY 03 2011
	var $FCIC_VSAT_IP;
	var $FCIC_VSAT_ROUTER_IP;
	var $FCIC_VSAT_INTERFACE;
	var $FCIC_OA_MODIFIED_ON;
	var $FCIC_OA_MODIFIED_BY;
        var $FCIC_RSSI_VALUE;

	// Reason For Delay Attr  : 16-02-2013
	var $FCIC_REA_FOR_DELAY;
	var $FCIC_RFD_LINK_CONF;
	// PRABU N : 12 APR 2013
	var $FCIC_PE_IP;
	var $FCIC_L2_PATH;
	var $FCIC_LINK_CONF;
	var $FCIC_LINK_MODEL;
	var $FCIC_ALLOCATE_MAN_IP; // NMS
	var $FCIC_PE_CONFIG_NMS;
	var $FCIC_OVERALL_MOD_BY;
	var $FCIC_OVERALL_MOD_ON;

	var $FCIC_CUSTOMER_LA_NIP;
	var $FCIC_MANAGEMENT_IP;
	function FUS_CONN_IMPL_CPE($FCIC_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_CPE", array("FCIC_ID"));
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
			"FCIC_LOOPBACKIP",
			"FCIC_L2TP",
			"FCIC_LNSIP",
			"FCIC_HYPER_IP",
			"FCIC_FRAMED_IP",
			"FCIC_DIALED_ID",
			"FCIC_DIAL_PWD", 
			"FCIC_TERMIN_PEIP",
			"FCIC_TERMIN_PEINTER",
			"FCIC_VLANID",
			"FCIC_ADDITIONAL_VLANID",
			"FCIC_VRF",
			"FCIC_RD",
			"FCIC_RT",
			"FCIC_VCID",
			"FCIC_REMOTE_PEIP",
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
			"FCIC_PARTNER_NETW",
			"FCIC_PARTNER_ORDER",
			"FCIC_NNI_PATH",
			"FCIC_NNI_VALUE",
			"FCIC_NNI_IP",
			"FCIC_DLCI_VALUE",
			"FCIC_PARTNER_IMPORT",
			"FCIC_PARTNER_EXPORT",
			"FCIC_CUST_TE_ROUTER",  
			"FCIC_SIFY_INT_IP",
			"FCIC_SEC_NNI_PATH",
			"FCIC_SEC_NNI_VALUE",
			"FCIC_SEC_NNI_IP",
			"FCIC_SEC_DLCI_VALUE",
			"FCIC_TER_NNI_PATH",
			"FCIC_TER_NNI_VALUE",
			"FCIC_TER_NNI_IP",
			"FCIC_TER_DLCI_VALUE",    
			"FCIC_UTMIP",
			"FCIC_VDOM",
			"FCIC_PRESHARE",
			"FCIC_VC_ID",
			"FCIC_VSAT_IP",
			"FCIC_VSAT_ROUTER_IP",
			"FCIC_VSAT_INTERFACE",
			"FCIC_OA_MODIFIED_ON",
			"FCIC_OA_MODIFIED_BY",
			"FCIC_REA_FOR_DELAY",
			"FCIC_RFD_LINK_CONF",
			"FCIC_PE_IP",
			"FCIC_L2_PATH",
			"FCIC_LINK_CONF",
			"FCIC_LINK_MODEL",
			"FCIC_ALLOCATE_MAN_IP",
			"FCIC_PE_CONFIG_NMS",
            "FCIC_RSSI_VALUE",
			"FCIC_OVERALL_MOD_BY",
			"FCIC_MANAGEMENT_IP",
			"FCIC_CUSTOMER_LA_NIP",
			"FCIC_OVERALL_MOD_ON");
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
		$query = "SELECT distinct(c.FUA_LOGINNAME) FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-CPELINK' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' order by c.FUA_LOGINNAME";

		return DB::ExecuteQuery($query);
	}
	

	function LoadByCPEPID($fciID)
	{
		$query = "SELECT FCIC_ID FROM FUS_CONN_IMPL_CPE WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	} 

			function LoadByBsoDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FBW_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FBW_CREATED_ON FROM FUS_CONN_IMPL_BSO A WHERE FCI_ID='".$fciID."' AND FBW_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	} 
	
	function LoadByFeaDetail($fciID,$fID=null,$headerID=null)   
	{
		
		if($fID != null)
		{
			   $query = "select m.*,c.*,TO_CHAR(FCI_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_MODIFIED_ON,
								  TO_CHAR(FCI_OVERALL_MOD_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_OVERALL_MOD_ON,
								  TO_CHAR(FCI_LINKACT_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_LINKACT_UPDATEDON,
								  TO_CHAR(FCI_PORTIR_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_PORTIR_UPDATEDON,
								  TO_CHAR(FCI_SUIR_UPLOAD_DATE,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_SUIR_UPLOAD_DATE,
								  TO_CHAR(FCIC_IPALLOC_CREATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCIC_IPALLOC_CREATEDON,
								  TO_CHAR(FCIC_LINKCONF_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCIC_LINKCONF_UPDATEDON,
								  TO_CHAR(FCIC_OVERALL_MOD_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCIC_OVERALL_MOD_ON,
								  TO_CHAR(FCIC_LINK_ASSIGNEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCIC_LINK_ASSIGNEDON
								   from (select t.* from 
											(SELECT 
											   A.*,
											   B.*,
											   D.FCF_FEASIBILITY_ID,
															D.FCFB_MAST_TYPE,
															D.FCFB_MAST_HEIGHT,
															D.FCFB_MAST_MODEL,
															D.FCFB_BUILDING_HEIGHT,
															D.FCFB_STP_LENGTH,
															D.FCFB_FIBRE_LENGTH,
															D.FCFB_SECTOR_REMARKS,
													   max(a.line_id) over(partition by a.link_id) last_line_id
												  FROM FUS_LINK_CONNECTIVITY A,              
													   FUS_CONN_IMPL         B               
													  LEFT  JOIN FUS_CONN_FEASIBILITY F
														ON F.FCF_FEASIBILITY_ID = b.FCI_FEASIBILITY_ID
													   AND F.FCF_STATUS = 'Y'
													  LEFT JOIN FUS_CONN_FTO_BB D
														ON D.FCF_FEASIBILITY_ID =f.FCF_FEASIBILITY_ID
													   AND FCFB_STATUS = 'Y'
												 WHERE A.LINK_ID = B.FCI_LINKID
												   AND A.HEADER_ID = B.FCI_HEADER_ID
												   and b.fci_id = '".$fciID."' 
											) t where line_id = last_line_id 
										) m
							 join FUS_CONN_IMPL_CPE C on m.fci_id = c.fci_id AND C.FCIC_ACTIVE_STATUS = 'Y'
							 where c.fcic_id = '".$fID."'"; //*** FEAS 
			             
		}
		else
		{
			  $query = "select t.*,TO_CHAR(FCI_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_MODIFIED_ON,
						TO_CHAR(FCI_OVERALL_MOD_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_OVERALL_MOD_ON,
						TO_CHAR(FCI_LINKACT_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_LINKACT_UPDATEDON,
						TO_CHAR(FCI_PORTIR_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_PORTIR_UPDATEDON,
						TO_CHAR(FCI_SUIR_UPLOAD_DATE,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_SUIR_UPLOAD_DATE from 
						(SELECT
							A.*,
							B.*,
							/*TO_CHAR(FCI_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_MODIFIED_ON,
							TO_CHAR(FCI_OVERALL_MOD_ON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_OVERALL_MOD_ON,
							TO_CHAR(FCI_LINKACT_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_LINKACT_UPDATEDON,
							TO_CHAR(FCI_PORTIR_UPDATEDON,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_PORTIR_UPDATEDON,
							TO_CHAR(FCI_SUIR_UPLOAD_DATE,'DD-MM-YYYY HH12:MI:SS AM') AS FCI_SUIR_UPLOAD_DATE,*/
							D.FCF_FEASIBILITY_ID,
							D.FCFB_MAST_TYPE,
							D.FCFB_MAST_HEIGHT,
							D.FCFB_MAST_MODEL,
							D.FCFB_BUILDING_HEIGHT,
							D.FCFB_STP_LENGTH,
							D.FCFB_FIBRE_LENGTH,
							D.FCFB_SECTOR_REMARKS,
							max(a.line_id) over(partition by link_id) last_line_id
						FROM
							FUS_LINK_CONNECTIVITY A,
							FUS_CONN_IMPL B
							LEFT JOIN FUS_CONN_FEASIBILITY F ON F.FCF_FEASIBILITY_ID = B.FCI_FEASIBILITY_ID
																AND F.FCF_STATUS = 'Y'
							LEFT JOIN FUS_CONN_FTO_BB D ON D.FCF_FEASIBILITY_ID = F.FCF_FEASIBILITY_ID AND FCFB_STATUS = 'Y'
						WHERE
							A.LINK_ID = B.FCI_LINKID
							AND   A.HEADER_ID = B.FCI_HEADER_ID AND B.FCI_ID='".$fciID."'
							) t where line_id = last_line_id ";   //*** FEAS and b.fci_active_status = 'Y'
		}
		

		return DB::ExecuteQuery($query);
	}

	function LoadByEtherDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIM_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIM_CREATED_ON FROM FUS_CONN_IMPL_METRO A WHERE FCI_ID='".$fciID."' AND FCIM_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	function LoadByFiberDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIF_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIF_CREATED_ON FROM FUS_CONN_IMPL_FIBER A WHERE FCI_ID='".$fciID."' AND FCIF_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	} 

	function LoadBylineDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIL_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIL_CREATED_ON  FROM FUS_CONN_IMPL_LEASEDLINE A WHERE FCI_ID='".$fciID."' AND FCIL_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	} 

	function LoadByWireDetail($fciID)
	{
		$query = "SELECT A.*, TO_CHAR(FCIW_MODIFIED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIW_MODIFIED_ON,TO_CHAR(FCIW_OVERALL_MOD_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIW_OVERALL_MOD_ON  FROM FUS_CONN_IMPL_WIRELESS A WHERE FCI_ID='".$fciID."' AND FCIW_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	function LoadByBSOWireDetail($fciID)
	{
		$query = "SELECT A.*  FROM FUS_CONN_IMPL_BSO A WHERE FCI_ID='".$fciID."' AND FBW_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByIsdnDetail($fciID) 
	{
		$query = "SELECT A.*, TO_CHAR(FCII_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCII_CREATED_ON FROM FUS_CONN_IMPL_ISDN A WHERE FCI_ID='".$fciID."' AND FCII_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByPstnDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCIP_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIP_CREATED_ON FROM FUS_CONN_IMPL_PSTN A WHERE FCI_ID='".$fciID."' AND FCIP_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	function LoadBy3gdataDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCI3G_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCI3G_CREATED_ON FROM FUS_CONN_IMPL_3GDATACARD A WHERE FCI_ID='".$fciID."' AND FCI3G_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByvsatDetail($fciID)  
	{
		$query = "SELECT A.*, TO_CHAR(FCIV_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIV_CREATED_ON FROM FUS_CONN_IMPL_VSAT A WHERE FCI_ID='".$fciID."' AND FCIV_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	
	function updateWireDetail($FCI_ID, $terInf)
	{
		$query = "UPDATE FUS_CONN_IMPL_WIRELESS SET FCIW_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIW_ACTIVE_STATUS='Y'";  

		return DB::ExecuteQuery($query);
	} 

	function updateEthDetail($FCI_ID, $terInf)
	{
		$query = "UPDATE FUS_CONN_IMPL_METRO SET FCIM_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIM_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}
	
	function updateLineDetail($FCI_ID, $terInf)
	{
		 $query = "UPDATE FUS_CONN_IMPL_LEASEDLINE SET FCIL_TERPE_INTERFACE='".$terInf."' WHERE FCI_ID='".$FCI_ID."' AND FCIL_ACTIVE_STATUS='Y'"; 

		return DB::ExecuteQuery($query);
	}
	
	function LoadByRemarkDetail($fciID)
	{		
		$query = "SELECT FCIC_LINKCONF_REMARKS,FCIC_RSSI_VALUE, FCIC_LINK_CONF, FCIC_LNSIP, FCIC_SSN_ID, FCIC_SSN_PASSWORD, FCIC_TERMIN_PEIP, FCIC_TERMIN_PEINTER, FCIC_UPLOAD_FNAME,FCIC_PE_IP,FCIC_L2_PATH,FCIC_LINK_MODEL, FCIC_ROUTING_BRIDGE_LAN, FCIC_OUTER_VLAN, FCIC_INNER_VLAN FROM FUS_CONN_IMPL_CPE WHERE FCI_ID='".$fciID."' AND FCIC_ACTIVE_STATUS='Y'";
		
		return DB::ExecuteQuery($query);
	}
	
	function LoadByPreIPRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_ACTIVE_STATUS='N' AND a.FCI_TRK_STATUS >=31 ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult;

	}

	function LoadByPreConfRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_ACTIVE_STATUS='N' AND a.FCI_TRK_STATUS >=31 ORDER BY b.FCI_ID DESC";

		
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
		$query = "SELECT b.FCIL_TER_PEIP, b.FCIL_TERPE_INTERFACE, c.FCIC_LINKCONF_REMARKS FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_LEASEDLINE b, FUS_CONN_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIL_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult;

	}

	function LoadByPreWireRes($lnkID)
	{
		$query = "SELECT b.FCIW_TER_PEIP, b.FCIW_TERPE_INTERFACE, b.FCIW_SWITCH_PORT_NO, b.FCIW_SWITCH_PORT_IP, c.FCIC_LINKCONF_REMARKS FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_WIRELESS b, FUS_CONN_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIW_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult; 

	}
	
	function LoadByPreEthRes($lnkID)
	{
		$query = "SELECT b.FCIM_TERPE_IP, b.FCIM_TERPE_INTERFACE, c.FCIC_LINKCONF_REMARKS FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_METRO b, FUS_CONN_IMPL_CPE c WHERE a.FCI_ID = b.FCI_ID AND b.FCI_ID = c.FCI_ID AND a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIM_ACTIVE_STATUS='Y' AND c.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{
			 
			$this->preIPResult->{$akey} = $aval;
		}

		return $this->preIPResult; 

	} 

	function LoadByPreFibRes($lnkID)
	{
		$query = "SELECT b.* FROM FUS_CONN_IMPL a, FUS_CONN_IMPL_CPE b WHERE a.FCI_ID = b.FCI_ID AND  a.FCI_LINKID='".$lnkID."' AND a.FCI_TRK_STATUS >=27 AND a.FCI_ACTIVE_STATUS='Y' AND b.FCIC_ACTIVE_STATUS='Y' ORDER BY b.FCI_ID DESC";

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
		$query = "SELECT A.*, TO_CHAR(FCIO_CREATED_ON,'DD-MM-YYYY HH12:MI:SS AM') as FCIO_CREATED_ON FROM FUS_CONN_IMPL_OPG A WHERE FCI_ID='".$fciID."' AND FCIO_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function LoadByFCICID($fciID)  
	{
		$query = "SELECT FCIC_ID,FCIC_LINK_ASSIGNEDNAME,FCIC_LINK_ASSIGN_REMARKS FROM FUS_CONN_IMPL_CPE WHERE FCI_ID='".$fciID."' AND FCIC_ACTIVE_STATUS='Y'";

		return DB::ExecuteQuery($query);
	}

	function UpdateWire($fciID,$PortNo,$PortIP)  
	{
		$query = "UPDATE FUS_CONN_IMPL_WIRELESS SET FCIW_SWITCH_PORT_NO='".$PortNo."', FCIW_SWITCH_PORT_IP='".$PortIP."' WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	} 

	function LoadByRSDE($fciID)   
	{
                 //Query Modified by murali on 01-05-2012
		//$query = "SELECT FCI_CONT_PERSON_NAME,FCI_CONT_PERSON_EMAIL,FCI_CONT_PERSON_PHONE,FCI_CNSE_SUBMIT_REMARKS FROM FUS_CONN_IMPL WHERE FCI_ID='".$fciID."'";
                  $query = "SELECT FCI_CONT_PERSON_NAME,FCI_CONT_PERSON_EMAIL,FCI_CONT_PERSON_PHONE,FCI_CNSE_SUBMIT_REMARKS, FCI_CNSE_REJECTED_STATUS, FCI_CNSE_REJECTED_DATE, FCI_CNSE_REJECTED_BY, REPLACE(FCI_CNSE_REJECTED_REMARKS,'^||^','') AS FCI_CNSE_REJECTED_REMARKS  FROM FUS_CONN_IMPL WHERE FCI_ID='".$fciID."'";

		return DB::ExecuteQuery($query);
	}
	function LoadAllRSDE()
    {
        $query = "SELECT distinct FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' and fua_status = 'Y'";  
       return DB::ExecuteQuery($query);
    }
		
}
?>