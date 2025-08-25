<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 18-02-2015
# DESCRIPTION  : FUS_USER_LOG
############################################################################
class logsession {  
    
    private $savePath ; 
    var $FUS_USER_LOG;
    var $LifeTime; 
    function open($savePath, $sessionName)
    {
        //session log Path
        $this->savePath = ROOTPATH."upload/sessionList/";
        if (!is_dir($this->savePath)) {
            mkdir($this->savePath, 0777);
        }
        $this->FUS_USER_LOG = new FUS_USER_LOG();
        $this->LifeTime =  2*60*60;
        return true;
    }
    function get_user_browser() {
        $u_agent = $_SERVER['HTTP_USER_AGENT'];
        $ub = 'OPT';
        if (preg_match('/MSIE/i', $u_agent)) {
            $ub = "IE";
        } elseif (preg_match('/Firefox/i', $u_agent)) {
            $ub = "Firefox";
        } elseif (preg_match('/Chrome/i', $u_agent)) {
            $ub = "Chrome";
        } elseif (preg_match('/Safari/i', $u_agent)) {
            $ub = "Safari";
        } elseif (preg_match('/Flock/i', $u_agent)) {
            $ub = "Flock";
        } elseif (preg_match('/Opera/i', $u_agent)) {
            $ub = "Opera";
        }
        return $ub;
    }
    function close()
    {
        return true;
    }
    function read($id)
    {
        return (string)@file_get_contents($this->savePath."sess_".$id);
    } 
    function write($id, $data)
    { 
        $this->FUS_USER_LOG = new FUS_USER_LOG();
        $newExp = time() + $this->LifeTime;
        $SessionQuery = $this->FUS_USER_LOG->SelectRows("count(FUA_USERID) as Total","FUl_SESSION_ID='".$id."' and FUL_ACTIVE_STATUS = 'Y'");
        $SessionCount = isset($SessionQuery[0]["TOTAL"])?$SessionQuery[0]["TOTAL"]:0;
        if($SessionCount == 0 || $SessionCount =="")
        { 
            $UserSession = HttpRequest::GetSessionParm("USER_SESSION");
            if($UserSession->UserId)
            { 
                $this->RemoveOld($UserSession->UserId);
                $Browser = $this->get_user_browser();                     
                $FUL =DB::ExecuteQuery("select  fus_user_log_seq.nextval as FUL_ID from dual");
                $FUL_ID = isset($FUL[0]["FUL_ID"])?$FUL[0]["FUL_ID"]:"";
                $Query = "insert into FUS_USER_LOG (FUL_ID,FUA_USERID,FUl_LOGIN_IP,FUl_LOGIN_BROWSER,FUl_LOGIN_TIME,FUl_SESSION_ID,FUL_ACTIVE_STATUS,FUL_SESSION_EXPIRE) 
                    values('".$FUL_ID."','".$UserSession->UserId."','".$_SERVER["REMOTE_ADDR"]."','".$Browser."',to_date('".$this->FUS_USER_LOG->timeStamp()."', 'dd-mon-yy hh:mi:ss AM'),'".$id."','Y','".$newExp."' )";
                 DB::ExecuteQuery($Query); 
            } 
        }
//echo $this->savePath."sess_".$id ;exit; 
        return file_put_contents($this->savePath."sess_".$id, $data) === false ? false : true; 
    }

    function destroy($id)
    { 
        $Query = "Update FUS_USER_LOG set FUl_LOGOUT_TIME = to_date('".$this->FUS_USER_LOG->timeStamp()."', 'dd-mon-yy hh:mi:ss AM'), FUL_ACTIVE_STATUS = 'C' where FUl_SESSION_ID = '".$id."'" ;
        DB::ExecuteQuery($Query);  
        $file = $this->savePath."sess_".$id;
        if (file_exists($file)) {
            unlink($file);
        }
        return true;
    }

    function gc($maxlifetime)
    {        
        /*echo "life:".$maxlifetime;  
        foreach (glob($this->savePath."sess_*") as $file) {
            if (filemtime($file) + $this->LifeTime < time() && file_exists($file)) {
                unlink($file);
                $List = explode("_",str_replace($this->savePath,"",$file));
                $id = isset($List[1])?$List[1]:"";
                if($id !="")
                {
                    $Query = "Update FUS_USER_LOG set FUl_LOGOUT_TIME = to_date('".$this->FUS_USER_LOG->timeStamp()."', 'dd-mon-yy hh:mi:ss AM'), FUL_ACTIVE_STATUS = 'C' where FUl_SESSION_ID = '".$id."'" ;
                    DB::ExecuteQuery($Query); 
                }                
            }
        }*/
    //        $Query = "Update FUS_USER_LOG set FUl_LOGOUT_TIME = to_date('".$this->FUS_USER_LOG->timeStamp()."', 'dd-mon-yy hh:mi:ss AM'), FUL_ACTIVE_STATUS = 'C' where FUL_SESSION_EXPIRE < '".time()."'" ;
    //        DB::ExecuteQuery($Query); 
        return true;
    }
    function RemoveOld($UserID) 
    {
        $Browser = $this->get_user_browser();
        // Old query
        // $SessionQuery = $this->FUS_USER_LOG->SelectRows("FUl_SESSION_ID as ID","FUA_USERID='".$UserID."'  and FUl_LOGIN_BROWSER='".$Browser."' and FUl_LOGIN_IP='".$_SERVER["REMOTE_ADDR"]."' and FUL_ACTIVE_STATUS = 'Y'");

        $SessionQuery = $this->FUS_USER_LOG->SelectRows("FUl_SESSION_ID as ID","FUA_USERID='".$UserID."'  and FUl_LOGIN_BROWSER='".$Browser."' and FUl_LOGIN_IP='".$_SERVER["REMOTE_ADDR"]."'");
        //$Data = DB::ExecuteQuery($SessionQuery);
        if(count($SessionQuery) !=0)
        {
            $Query = "Update FUS_USER_LOG set FUl_LOGOUT_TIME = to_date('".$this->FUS_USER_LOG->timeStamp()."', 'dd-mon-yy hh:mi:ss AM'), FUL_ACTIVE_STATUS = 'R' where FUl_LOGIN_BROWSER='".$Browser."' and FUl_LOGIN_IP='".$_SERVER["REMOTE_ADDR"]."' and FUL_ACTIVE_STATUS = 'Y'" ;
            $status = DB::ExecuteQuery($Query);  
        } 
        foreach ($SessionQuery as $Files)
        {
            $file = $this->savePath."sess_".$Files["ID"];  
            if (file_exists($file)) {
                @unlink($file);
            }
        }
    }
} 
?>
