



<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan.R
# DATE		   : Friday, 01 Jul 2016
# DESCRIPTION  : OSC Related CLASS
############################################################################
//ini_set("display_errors","On");
//ini_set("error_reporting",E_ALL);
include_once(ROOTPATH."db/oracledbobject.class.php");
class OSC_CPQ extends DBObject
{
    var $UserSession; 
    var $OscWS;
    var $OPPO_ID;
    var $SALES_ID;
    var $PARTY_NAME;
    var $OSC_PARTY_ID;
    var $SFA_PARTY_ID;
    var $IS_PARTY;
    var $PARTY_NUMBER;    
    var $FOCM;
    var $Msg;
    var $UserId;
    var $OPPO_NO;
    public function __construct() {
        $this->UserSession = HttpRequest::GetSessionParm('USER_SESSION'); 
        $this->OscWS = 'https://ws.sify.net/';
        $this->FOCM = new FUS_OSC_CUST_MASTER();
        $this->UserId =$this->UserSession->UserLogin;
    }
	
	function OSCOppoCops($accManager)
    {
        
       // die('test');
        
		$accManager= str_replace('_', '.', $accManager);
		
			$url = $this->OscWS."client/osc_fndopp3.php?am_id=" . strtoupper($accManager); 
			$curl = curl_init();
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_HEADER, false);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			$data = curl_exec($curl);
			curl_close($curl);
			$custName = json_decode($data, true);  
			$datas = array();
			foreach($custName as $d=>$k ) 
			{
				if($k["Opportunity Id"] != null || $k["Opportunity Id"] !='')
				{ 
					$datas[] = $k;
				}
			} 
				
        return $datas;
    }
	
    function OSCOpppo()
    {
        if($this->UserId == "")
		{
            $this->UserId = strtoupper($this->UserSession->UserLogin);
        }
		if(strtoupper($this->UserId) == 'AJAY.RAWAT') {  
			$datas = array();        
			$datas[] = array( "S.No" => "65","Opportunity Id"=>"300000015113503",
				"Opportunity No" =>"165488",
				"Opportunity Name"=>"O-Zone_Internet Q3",
				"Creation Date" => "2017-02-13T13:16:29.0Z",
				"Created By" => "YOGESH.MOHANANI",
				"Party Id" => "100000000975343",
				"Party Name" => "O-ZONE NETWORKS PVT LTD-CONNECTIVITY", 
				"Status" => "OPEN",
				"Owner Id" => "100000000289529", 
				"Owner Name" => "YOGESH MOHANANI");
					   
		}elseif(strtoupper($this->UserId) == 'PRABU.NARAYANASAMY') {  
			$datas = array();        
			$datas[] = array( "S.No" => "1","Opportunity Id"=>"300000649949089",
				"Opportunity No" =>"414504",
				"Opportunity Name"=>"Asset Movement for Bharat Bijli",
				"Creation Date" => "2022-12-08T12:26:57.872Z",
				"Created By" => "SURYAPRAKASH.SHARMA",
				"Party Id" => "100000000750310",
				"Party Name" => "SIFY TECHNOLOGIES LIMITED", 
				"Status" => "OPEN",
				"Owner Id" => "100000000307151", 
				"Owner Name" => "SURYAPRAKASH SHARMA");
					   
		}else {
			$UserId= str_replace('_', '.', $this->UserId);
			$url = $this->OscWS."client/osc_fndopp3.php?am_id=" . strtoupper($UserId); 
			$curl = curl_init();
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_HEADER, false);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			$data = curl_exec($curl);
			curl_close($curl);
			$custName = json_decode($data, true);  
			$datas = array();
			foreach($custName as $d=>$k ) 
			{
				if($k["Opportunity Id"] != null || $k["Opportunity Id"] !='')
				{ 
					$datas[] = $k;
				}
			}
		}		
        return $datas;
    }
    function Cust_Master($OPPO_ID,$OSC_PARTY_ID,$PARTY_NAME,$OPPO_NO,$SALES_ID,$PARTNER_ID = 'N')
    {
        $this->OPPO_ID = $OPPO_ID;
        $this->OSC_PARTY_ID = $OSC_PARTY_ID;
        $this->PARTY_NAME = $PARTY_NAME; 
        $this->SALES_ID = $SALES_ID;
        $this->IS_PARTY  =$PARTNER_ID;
        $this->OPPO_NO = $OPPO_NO;
        if($this->OPPO_ID !="" && $this->OSC_PARTY_ID !="")
        {
           $V_OPPO_Id = $this->VerifyOPT();
            if($V_OPPO_Id !="" && $V_OPPO_Id !=0)
            {               
               // return $this->OSCpartyvlidation();
			   return $this->SFAPartyDetails();
            }else
            {
                $V_PARTY_ID = $this->VerifyPartyid();
                   //return $this->OSCpartyvlidation();
                   return $this->SFAPartyDetails();
//                if($V_PARTY_ID !="" && $V_PARTY_ID !=0)
//                {
//                   return $this->FetchCustMaster();
//                }else
//                {
//                   return $this->OSCpartyvlidation();
//                } 
            }
        }else
        {
            return 1;
        }        
    }
    function GetSFAPartyID($OSCParty_id){
          /*$url = $this->OscWS."client/osc_fndpartyid.php?partyId=" . $OSCParty_id; 
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($curl);
        curl_close($curl);*/
		 $SfaParty = DB::ExecuteQuery("SELECT party_id, party_number, party_name
            FROM APPS.HZ_PARTIES@fusion2sfa
            where party_type = 'ORGANIZATION'
              AND status = 'A' and  ATTRIBUTE17 = '".$OSCParty_id."'  
            ORDER BY party_name");
        return $this->PARTY_NUMBER =  isset($SfaParty[0]["PARTY_NUMBER"])?$SfaParty[0]["PARTY_NUMBER"]:'';
 /*$this->SFA_PARTY_ID =  isset($SfaParty[0]["PARTY_ID"])?$SfaParty[0]["PARTY_ID"]:'';
        if(trim($data) !="" && trim($data) !="null")
        { 
            $SfaParty = DB::ExecuteQuery("SELECT party_id, party_number, party_name
            FROM APPS.HZ_PARTIES@fusion2sfa
            where party_type = 'ORGANIZATION'
              AND status = 'A' and  party_id='$data'   
            ORDER BY party_name");
            return isset($SfaParty[0]["PARTY_NUMBER"])?$SfaParty[0]["PARTY_NUMBER"]:'';
        }else
        {
            return '';
        }*/
    }
    function OSCpartyvlidation()
    {
        $url = $this->OscWS."client/osc_fndpartyid.php?partyId=" . $this->OSC_PARTY_ID; 
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($curl);
        curl_close($curl);
        if(trim($data) !="" && trim($data) !="null")
        {
            $this->SFA_PARTY_ID = $data;
            $this->SFAPartyDetails();             
        }  else {
            return 2;
        }
        return $data;
    }
    function SFAPartyDetails()
    { 
        $SfaParty = DB::ExecuteQuery("SELECT party_id, party_number, party_name
            FROM APPS.HZ_PARTIES@fusion2sfa
            where party_type = 'ORGANIZATION'
              AND status = 'A' and  ATTRIBUTE17 = '".$this->OSC_PARTY_ID."'  
            ORDER BY party_name");
        $this->PARTY_NUMBER =  isset($SfaParty[0]["PARTY_NUMBER"])?$SfaParty[0]["PARTY_NUMBER"]:'';
$this->SFA_PARTY_ID =  isset($SfaParty[0]["PARTY_ID"])?$SfaParty[0]["PARTY_ID"]:'';
        return $this->Createmaster();
    }
	function SFAPartyDetailsSurvey()
    { 					
		$SfaParty = DB::ExecuteQuery("SELECT party_id, party_number, party_name
          FROM fus_osc_cust_master ORDER BY party_name"); 
        return $SfaParty;
    }
    function FetchCustMaster()
    {
        $CustMaster = DB::ExecuteQuery("select party_id, party_number from fus_osc_cust_master where osc_party_id ='$this->OSC_PARTY_ID'");
        $this->SFA_PARTY_ID = isset($CustMaster[0]["PARTY_ID"])?$CustMaster[0]["PARTY_ID"]:'';
        $this->PARTY_NUMBER = isset($CustMaster[0]["PARTY_NUMBER"])?$CustMaster[0]["PARTY_NUMBER"]:'';
        return $this->Createmaster();
    }
    function VerifyPartyid()
    {
        if($this->OSC_PARTY_ID !="")
        {
            $SfaParty = DB::ExecuteQuery("select count(sales_id) as Total from fus_osc_cust_master ss where ss.osc_party_id ='$this->OSC_PARTY_ID'");
            return isset($SfaParty[0]["TOTAL"])?$SfaParty[0]["TOTAL"]:"";
        }else
        {
            return "0";
        }
    }
    function VerifyOPT()
    {
        if($this->OPPO_ID !="")
        {
            $SfaParty = DB::ExecuteQuery("select count(OPPO_ID) as Total from fus_osc_cust_master ss where ss.sales_id is not null and ss.OPPO_ID ='$this->OPPO_ID'");
            return isset($SfaParty[0]["TOTAL"])?$SfaParty[0]["TOTAL"]:"";
        }else
        {
            return "0";
        }
    }
    function Createmaster()
    {
       $Id = $this->VerifyOPT();
        if($Id== "" || $Id =="0")
        {
            if($this->UserId == "")
            {
                $this->UserId = strtoupper($this->UserSession->UserLogin);
            }
        $this->FOCM->CREATED_ON = $this->FOCM->sysDate();
            $this->FOCM->SALES_USER =  strtoupper($this->UserId);
        $this->FOCM->IS_PARTNER = $this->IS_PARTY;
        $this->FOCM->SALES_ID = $this->SALES_ID;
        $this->FOCM->OPPO_ID = $this->OPPO_ID;
        $this->FOCM->PARTY_ID = $this->SFA_PARTY_ID;
        $this->FOCM->PARTY_NAME = str_replace("'","''",$this->PARTY_NAME);
        $this->FOCM->PARTY_NUMBER = $this->PARTY_NUMBER;
            $this->FOCM->OPPO_NUMBER = $this->OPPO_NO;
        $this->FOCM->STATUS = 'Y';
        $this->FOCM->OSC_PARTY_ID = $this->OSC_PARTY_ID;
        $this->FOCM->insert();
        }else
        {
            $SfaParty = DB::ExecuteQuery("select  focm_id from fus_osc_cust_master ss where ss.sales_id is not null and ss.OPPO_ID ='$this->OPPO_ID'");
            $FOCM_ID = isset($SfaParty[0]["FOCM_ID"])?$SfaParty[0]["FOCM_ID"]:"";
            if($this->UserId == "")
            {
                $this->UserId = strtoupper($this->UserSession->UserLogin);
            }
            $FOCM = new FUS_OSC_CUST_MASTER($FOCM_ID);
            $FOCM->CREATED_ON = $this->FOCM->sysDate();
            $FOCM->SALES_USER =  strtoupper($this->UserId);
            $FOCM->IS_PARTNER = $this->IS_PARTY;
            $FOCM->SALES_ID = $this->SALES_ID;
            $FOCM->OPPO_ID = $this->OPPO_ID;
            $FOCM->PARTY_ID = $this->SFA_PARTY_ID;
            $FOCM->PARTY_NAME = $this->PARTY_NAME;
            $FOCM->PARTY_NUMBER = $this->PARTY_NUMBER;
            $FOCM->OPPO_NUMBER = $this->OPPO_NO;
            $FOCM->STATUS = 'Y';
            $FOCM->OSC_PARTY_ID = $this->OSC_PARTY_ID;
            if($FOCM_ID !='')
            {
                $FOCM->update();
            }else
            {
                $FOCM->insert();
            }
        }
        return 0;
    }
    function getPartyNumber($OSC_Party_ID)
    {
        $party = DB::ExecuteQuery("select distinct party_number  from fus_osc_cust_master where osc_party_id ='$OSC_Party_ID' and party_number is not null and status = 'Y'");
        return isset($party[0]["PARTY_NUMBER"])?$party[0]["PARTY_NUMBER"]:"";
    }
    function getPartyName($OSC_Party_ID)
    {
        $party = DB::ExecuteQuery("select PARTY_NAME from fus_osc_cust_master where osc_party_id ='$OSC_Party_ID' and party_number is not null order by focm_id desc");
        return isset($party[0]["PARTY_NAME"])?$party[0]["PARTY_NAME"]:"";
    }
    
}