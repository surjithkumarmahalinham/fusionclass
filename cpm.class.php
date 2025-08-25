<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON S
# DATE         : 20-Oct-15
# DESCRIPTION  : Class for CPM Management system - Which includes the basic procedure calls 
############################################################################

class cpm {

    var $arr_tier1 = array("T1", "T2", "T3", "T4");
    var $arr_tier2 = array("B0", "B1", "B2", "B3", "B4", "C3","IN");
    var $arr_tier3 = array("H0", "H1", "H2", "H3", "H4", "H5", "H6");
    var $arr_module = array("Manage Region" => "1", "Manage State" => "2");
    var $varOrConnection;
    var $OPR_MODE = 'L';

    function __construct() {
        $HTTP_HOST = $_SERVER['HTTP_HOST'];

        if ($this->OPR_MODE === 'L') {

            $varOracleHostName = CPM_ORA_HOST;
            /* IP Changed during CM activity. CM ID: 19408 */

            $varOracleUserName = CPM_ORA_CHNUSR;
//$varOraclePassword = CPM_ORA_CHNUSR;
            $varOraclePassword = CPM_ORA_CHNPWD;
            $varOracleDbName = CPM_ORA_CHNDB;
            $varOracleSid = CPM_ORA_CHNDB;
            $varOraclePort = CPM_ORA_PORT;

            /* Oracle Connection */
            $varOrParameters = "(DESCRIPTION =
      (ADDRESS =
         (PROTOCOL = TCP)
         (HOST = $varOracleHostName)
         (PORT = $varOraclePort)
      )
    (CONNECT_DATA = (SID = $varOracleSid)) 
  )";

            $this->varOrConnection = ocilogon($varOracleUserName, $varOraclePassword, $varOrParameters) or die("Could not connect to Oracle database!") or die(ocierror());
//echo "Inside ajac".$this->varOrConnection;
        } else if ($HTTP_HOST == '202.191.128.195') {
            $varOracleHostName = CPM_ORA_HOST;
            $varOracleUserName = CPM_ORA_CHNUSR;
            $varOraclePassword = CPM_ORA_CHNPWD;
            $varOracleDbName = CPM_ORA_CHNDB;
            $varOracleSid = CPM_ORA_CHNDB;
            $varOraclePort = CPM_ORA_PORT;

            /* Oracle Connection */
            $varOrParameters = "(DESCRIPTION =
      (ADDRESS =
         (PROTOCOL = TCP)
         (HOST = $varOracleHostName)
         (PORT = $varOraclePort)
      )
    (CONNECT_DATA = (SID = $varOracleSid)) 
  )";
            $this->varOrConnection = ocilogon($varOracleUserName, $varOraclePassword, $varOrParameters) or die("Could not connect to Oracle database!") or die(ocierror());
        }
    }

    function getAuthByUserAndMod($uniqueid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $uniqueid = $_SESSION['useruniqid'];
        $moduleval = $_SESSION['modulename'];
        //echo "err->".$moduleval." - ".$uniqueid;
        $sql_procCall = "BEGIN CPM.CPM_GETAUTHBYUSERANDMOD(:userid, :ResultSet, :ErrorMessage, :ErrorCode); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":userid", $uniqueid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        //echo "<pre>";print_r($curs);
        return($curs);
    }

    function parse($query) {
        $result = ociparse($this->varOrConnection, $query);
        return $result;
    }

    function getMenuNameById($type, $menuid, $menuname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETMENUNAMEBYID( :type, :menuid, :menuname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":type", $type, 500);
        ocibindbyname($res_procCall, ":menuid", $menuid, 500);
        ocibindbyname($res_procCall, ":menuname", $menuname, 500);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $arrcurs['curRes'] = $curs;
        return($arrcurs);
    }

    function getUserByName($user, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETUSERBYNAME( :username, :mode, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":username", $user, 500);
        ocibindbyname($res_procCall, ":mode", $mode, 500);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $arrcurs['curRes'] = $curs;
        return($arrcurs);
    }

    function getState($regionid) {
        $this->varOrConnection;
        if ($regionid != '')
            $sql_reg = "SELECT state_code,state_id,state_name from CPM_STATE_MASTER WHERE region_id = '$regionid'";
        else
            $sql_reg = "SELECT state_code,state_id,state_name from CPM_STATE_MASTER";
        $res_reg = ociparse($this->varOrConnection, $sql_reg) or die('Can not Execute statment');
        ociexecute($res_reg) or die('Can not Execute statment');
        //echo $res_reg;
        /* while( $res = OCIFetchinto($res_reg,$result,OCI_BOTH )){
          $result[] = $res;
          } */
        return($res_reg);
    }

    function getCity($stateid) {
        $this->varOrConnection;
        if ($stateid != '')
            $sql_state = "SELECT city_code,city_id,city_name from CPM_CITY_MASTER WHERE state_id = '$stateid'";
        else
            $sql_state = "SELECT city_code,city_id,city_name from CPM_CITY_MASTER";
        $res_state = ociparse($this->varOrConnection, $sql_state) or die('Can not Execute statment');
        ociexecute($res_state) or die('Can not Execute statment');
        return($res_state);
    }

    function savePopToService($popid, $servid, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_MAPPOPSERVICE(:popid, :servid, :username, :mode, :ErrorMessage, :ErrorCode); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popid", $popid, 50);
        ocibindbyname($res_procCall, ":servid", $servid, 50);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 32);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function savePopToPop($popid, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_MAPPOPSERVICE(:popid, :servid, :username, :mode, :ErrorMessage, :ErrorCode); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popid", $popid, 32);
        ocibindbyname($res_procCall, ":username", $username, 32);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 32);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getMappedPopByPopId($popid1) {
        $this->varOrConnection;
        //echo 'pop=>'.$popid;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETMAPPEDPOPBYPOPID(:popid, :ResultSet, :ErrorMessage, :ErrorCode); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popid", $popid1, 32);
        ocibindbyname($res_procCall, ":ResultSet", $ResultSet, 32);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 32);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getAllNodeNames($nodename, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo "inside fun".$nodename."<br>";
        $sql_procCall = "BEGIN CPM.CPM_GETALLNODENAMES(:nodename, :mode, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":nodename", $nodename, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllRegionNames($regname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLREGIONNAMES( :regname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regname", $regname, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllStateNames($statename) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLSTATENAMES( :statename, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":statename", $statename, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllCityNames($cityname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLCITYNAMES( :cityname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":cityname", $cityname, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllColoNames($coloname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLCOLONAMES( :coloname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":coloname", $coloname, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getAllPopNames($popname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLPOPNAMES( :popname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popname", $popname, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllPopTypeNames($poptypename) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLPOPTYPENAMES( :poptypename, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":poptypename", $poptypename, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_ASSOC)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getAllServiceNames($servname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETALLSERVICENAMES( :servname, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":servname", $servname, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_ASSOC)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getNodeById($nodeid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETNODEBYID( :nodeid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":nodeid", $nodeid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $arrcurs['curRes'] = $curs;
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_ASSOC)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getPopById($popid) {
        //echo "pop ".$popid."<br>";
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $cursRes = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETPOPBYID( :popid, :ResultSet, :Res, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popid", $popid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":Res", $cursRes, -1, OCI_B_CURSOR);
        //ocibindbyname($res_procCall, ":ResultSetServ", $cursServ, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        ociexecute($cursRes);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_ASSOC)) {
            $res[] = $ResultSet;
        }
        $ser = array();
        while (OCIFetchInto($cursRes, $ResultSet, OCI_ASSOC)) {
            $ser[] = $ResultSet;
        }
        return array('res' => $res, 'services' => $ser);
    }

    function getRegionById($regionid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETREGIONBYID( :regionid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionid", $regionid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getColoById($coloid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETCOLOBYID( :coloid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":coloid", $coloid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getServiceById($serviceid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETSERVICEBYID( :serviceid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":serviceid", $serviceid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getPoptypeById($poptypeid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETPOPTYPEBYID( :poptypeid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":poptypeid", $poptypeid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getStateById($stateid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETSTATEBYID( :stateid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":stateid", $stateid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getCityById($cityid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETCITYBYID( :cityid, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":cityid", $cityid, 100);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getNodeListByNameAndCode($nodecode, $nodename, $pageno, $statusmode) {
        $this->varOrConnection;
        //echo 'name'.$nodename."<br>";
        if ($statusmode == '')
            $statusmode = null;
        //echo 'code '.$nodecode."<br>".$pageno." - ".$statusmode;

        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETNODELISTBYNAMEANDDESC( :nodecode, :nodename, :StatusMode, :PageNo, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":nodecode", $nodecode, 50);
        ocibindbyname($res_procCall, ":nodename", $nodename, 50);
        ocibindbyname($res_procCall, ":StatusMode", $statusmode, 50);
        ocibindbyname($res_procCall, ":PageNo", $pageno, 50);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getPopListByNameAndCode($popname, $popdesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETPOPLISTBYNAMEANDDESC( :popname, :popdesc, :PageNo, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popname", $popname, 100);
        ocibindbyname($res_procCall, ":popdesc", $popdesc, 400);
        ocibindbyname($res_procCall, ":PageNo", $pageno, 50);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getRegionListByNameAndCode($regionname, $regiondesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETREGIONLISTBYNAMEANDDESC( :regionname, :regiondesc, :pageno, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionname", $regionname, 50);
        ocibindbyname($res_procCall, ":regiondesc", $regiondesc, 400);
        ocibindbyname($res_procCall, ":pageno", $pageno, 100);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getColoListByNameAndCode($coloname, $colodesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETCOLOLISTBYNAMEANDDESC( :coloname, :colodesc, :pageno, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":coloname", $coloname, 50);
        ocibindbyname($res_procCall, ":colodesc", $colodesc, 400);
        ocibindbyname($res_procCall, ":pageno", $pageno, 100);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getPoptypeListByNameAndCode($poptypename, $poptypedesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $poptypename." - ".$poptypedesc." - ".$pageno;
        $sql_procCall = "BEGIN CPM.CPM_GETPOPTYLISTBYNAMEANDDESC( :poptypename, :poptypedesc, :pageno, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":poptypename", $poptypename, 50);
        ocibindbyname($res_procCall, ":poptypedesc", $poptypedesc, 400);
        ocibindbyname($res_procCall, ":pageno", $pageno, 100);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getServiceListByNameAndCode($servicename, $servicedesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETSERVLISTBYNAMEANDDESC( :servicename, :servicedesc, :pageno, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":servicename", $servicename, 50);
        ocibindbyname($res_procCall, ":servicedesc", $servicedesc, 400);
        ocibindbyname($res_procCall, ":pageno", $pageno, 100);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function getStateListByNameAndCode($regionid, $statename, $statedesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $regionid." - ".$statename." - ".$statedesc." - ".$pageno;
        $sql_procCall = "BEGIN CPM.CPM_GETSTATELISTBYNAMEANDDESC( :regionid, :statename, :statedesc, :PageNo, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":statename", $statename, 50);
        ocibindbyname($res_procCall, ":regionid", $regionid, 100);
        ocibindbyname($res_procCall, ":statedesc", $statedesc, 400);
        ocibindbyname($res_procCall, ":PageNo", $pageno, 400);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 400);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        return($curs);
    }

    function getCityListByNameAndCode($stateid, $cityname, $citydesc, $pageno) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $stateid." - ".$cityname." - ".$citydesc." - ".$pageno;
        $sql_procCall = "BEGIN CPM.CPM_GETCITYLISTBYNAMEANDDESC(:stateid, :cityname, :citydesc, :pageno, :PageReturn, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":stateid", $stateid, 100);
        ocibindbyname($res_procCall, ":cityname", $cityname, 50);
        ocibindbyname($res_procCall, ":citydesc", $citydesc, 400);
        ocibindbyname($res_procCall, ":pageno", $pageno, 100);
        ocibindbyname($res_procCall, ":PageReturn", $PageReturn, 50);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['curRes'] = $curs;
        $arrcurs['PageReturn'] = $PageReturn;
        return($arrcurs);
    }

    function saveRegion($regioncode, $regionname, $regiondesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $regioncode.' - '.$regionname." - ".$regiondesc." - ".$username." - ".$mode;
        $sql_procCall = "BEGIN CPM.CPM_SAVEREGION(:regioncode, :regionname, :regiondesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regioncode", $regioncode, 50);
        ocibindbyname($res_procCall, ":regionname", $regionname, 60);
        ocibindbyname($res_procCall, ":regiondesc", $regiondesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function saveService($servicecode, $servicename, $servicedesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $regioncode.' - '.$regionname." - ".$regiondesc." - ".$username." - ".$mode;
        $sql_procCall = "BEGIN CPM.CPM_SAVESERVICE(:servicecode, :servicename, :servicedesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":servicecode", $servicecode, 50);
        ocibindbyname($res_procCall, ":servicename", $servicename, 60);
        ocibindbyname($res_procCall, ":servicedesc", $servicedesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function savePoptype($poptypecode, $poptypename, $poptypedesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $poptypecode.' - '.$poptypename." - ".$poptypedesc." - ".$username." - ".$mode;
        $sql_procCall = "BEGIN CPM.CPM_SAVEPOPTYPE(:poptypecode, :poptypename, :poptypedesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":poptypecode", $poptypecode, 50);
        ocibindbyname($res_procCall, ":poptypename", $poptypename, 60);
        ocibindbyname($res_procCall, ":poptypedesc", $poptypedesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function saveColo($colocode, $coloname, $colodesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $regioncode.' - '.$regionname." - ".$regiondesc." - ".$username." - ".$mode;
        $sql_procCall = "BEGIN CPM.CPM_SAVECOLO(:colocode, :coloname, :colodesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":colocode", $colocode, 50);
        ocibindbyname($res_procCall, ":coloname", $coloname, 60);
        ocibindbyname($res_procCall, ":colodesc", $colodesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function saveState($regionid, $statecode, $statename, $statedesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        if ($regionid == '0')
            $regionid = null;
        //echo $regionid." - ".$statecode.' - '.$statename." - ".$statedesc." - ".$username." - ".$mode; 
        $sql_procCall = "BEGIN CPM.CPM_SAVESTATE(:regionid, :statecode, :statename, :statedesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionid", $regionid, 100);
        ocibindbyname($res_procCall, ":statecode", $statecode, 50);
        ocibindbyname($res_procCall, ":statename", $statename, 50);
        ocibindbyname($res_procCall, ":statedesc", $statedesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function saveCity($stateid, $citycode, $cityname, $citydesc, $username, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        if ($stateid == '0')
            $stateid = null;
        //echo $stateid." - ".$citycode.' - '.$cityname." - ".$citydesc." - ".$username." - ".$mode; 
        $sql_procCall = "BEGIN CPM.CPM_SAVECITY(:stateid, :citycode, :cityname, :citydesc, :username, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":stateid", $stateid, 100);
        ocibindbyname($res_procCall, ":citycode", $citycode, 50);
        ocibindbyname($res_procCall, ":cityname", $cityname, 50);
        ocibindbyname($res_procCall, ":citydesc", $citydesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function saveNode($nodecode, $nodename, $address1, $address2, $address3, $city, $pincode, $colo, $lattitude, $latdec, $latdeg, $longitude, $londec, $londeg, $username, $nodeid, $mode) {
        $this->varOrConnection;
        //echo $nodecode." - ".$nodename." - ".$address1." - ".$address2." - ". $address3." - ". $city." - ". $pincode." - ". $colo." - ". $lattitude." - ". $latdec." - ". $longitude." - ". $londec." - ". $username." - ". $mode;
        //exit;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_SAVENODE( :nodecode, :nodename, :address1, :address2, :address3, :city, :pincode, :colo, :lattitude, :latdec, :latdeg, :longitude, :londec, :londeg, :username,:nodeid, :mode, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":nodecode", $nodecode, 50);
        ocibindbyname($res_procCall, ":nodename", $nodename, 50);
        ocibindbyname($res_procCall, ":address1", $address1, 400);
        ocibindbyname($res_procCall, ":address2", $address2, 400);
        ocibindbyname($res_procCall, ":address3", $address3, 400);
        ocibindbyname($res_procCall, ":city", $city, 32);
        ocibindbyname($res_procCall, ":pincode", $pincode, 32);
        ocibindbyname($res_procCall, ":colo", $colo, 32);
        ocibindbyname($res_procCall, ":lattitude", $lattitude, 32);
        ocibindbyname($res_procCall, ":latdec", $latdec, 32);
        ocibindbyname($res_procCall, ":latdeg", $latdeg, 32);
        ocibindbyname($res_procCall, ":longitude", $longitude, 32);
        ocibindbyname($res_procCall, ":londec", $londec, 32);
        ocibindbyname($res_procCall, ":londeg", $londeg, 32);
        ocibindbyname($res_procCall, ":username", $username, 50);
        ocibindbyname($res_procCall, ":nodeid", $nodeid, 18);
        ocibindbyname($res_procCall, ":mode", $mode, 32);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        //echo 'in fun-> '.$ErrorMessage."<br>";
        //echo 'in fun-> '.$ErrorCode;
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function savePop($request_id, $loc_id, $popid, $poptype, $nodename, $sloclass, $tierstatus, $commissiondate, $decommissiondate, $buildinght, $towerht, $popdesc, $username, $upstreampop, $servid, $mode, $facility) {
        $this->varOrConnection;
        //echo $popid." - ".$poptype." - ".$nodename." - ". $sloclass." - ". $tierstatus." - ". $commissiondate." - ".$buildinght ." - ". $towerht ." - ". $popdesc." - ". $username." - ". $upstreampop ." - ". $servid. " - ". $mode."<br>";
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_SAVEPOP(:request_id, :loc_id, :popid, :poptype, :nodename, :sloclass, :tierstatus, :commissiondate, :decommissiondate, :buildinght, :towerht, :popdesc, :username, :upstreampop, :servid, :mode, :facility, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":request_id", $request_id, 15);
        ocibindbyname($res_procCall, ":loc_id", $loc_id, 15);
        ocibindbyname($res_procCall, ":popid", $popid, 100);
        ocibindbyname($res_procCall, ":poptype", $poptype, 100);
        ocibindbyname($res_procCall, ":nodename", $nodename, 50);
        ocibindbyname($res_procCall, ":sloclass", $sloclass, 50);
        ocibindbyname($res_procCall, ":tierstatus", $tierstatus, 50);
        //ocibindbyname($res_procCall, ":facilityid", $facilityid,32);
        ocibindbyname($res_procCall, ":commissiondate", $commissiondate, 50);
        ocibindbyname($res_procCall, ":decommissiondate", $decommissiondate, 50);
        ocibindbyname($res_procCall, ":buildinght", $buildinght, 50);
        ocibindbyname($res_procCall, ":towerht", $towerht, 50);
        ocibindbyname($res_procCall, ":popdesc", $popdesc, 400);
        ocibindbyname($res_procCall, ":username", $username, 50);
        //ocibindbyname($res_procCall, ":servloop", $servloop,32);
        ocibindbyname($res_procCall, ":upstreampop", $upstreampop, 1000);
        ocibindbyname($res_procCall, ":servid", $servid, 1000);
        ocibindbyname($res_procCall, ":mode", $mode, 50);
        ocibindbyname($res_procCall, ":facility", $facility, 1000);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        //echo '<pre>';print_r($res_procCall);
        //echo $popcode." - ".$popname." - ".$poptype." - ".$node." - ". $ups." - ". $sloclass." - ". $tierstatus." - ". $commissiondate." - ". $popdesc." - ". $username." - ". $poptopopid ." - ". $servid. " - " .$mode;
        ociexecute($res_procCall) or die("Cannot execute");
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['ErrMessage'] = $ErrorMessage;
        $arrcurs['ErrCode'] = $ErrorCode;
        $arrcurs['Facility'] = $facility;
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return $arrcurs;
        }
    }

    function getNodeReportByRSCP($regionid, $stateid, $cityid, $popid, $pageno, $mode) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $regionid." - ".$stateid." - ".$cityid." - ".$popid." - ".$pageno." - ".$mode;
        $sql_procCall = "BEGIN CPM.CPM_GETNODEREPORTBYRSCP( :regionid, :stateid, :cityid, :popid, :StatusMode, :ResultSet, :ErrorCode, :ErrorMessage); END;";

        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionid", $regionid, 100);
        ocibindbyname($res_procCall, ":stateid", $stateid, 400);
        ocibindbyname($res_procCall, ":cityid", $cityid, 400);
        ocibindbyname($res_procCall, ":popid", $popid, 400);
        ocibindbyname($res_procCall, ":StatusMode", $mode, 400);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        /* $arrcurs = array();
          $arrcurs['curRes'] = $curs;
          $arrcurs['ErrorMessage'] = $ErrorMessage;
          $arrcurs['ErrorCode'] = $ErrorCode;
          return($arrcurs); */
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function getRegionClassWiseReport() {
        $this->varOrConnection;
        $cursClass = OCINewCursor($this->varOrConnection);
        $cursReg = OCINewCursor($this->varOrConnection);
        $cursRes = OCINewCursor($this->varOrConnection);
        $cursTot = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_GETREGIONCLASSWISEREPORT( :ClassResultSet, :RegionResultSet, :ResultSet, :TotResultSet, :ErrorCode, :ErrorMessage); END;";

        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":ClassResultSet", $cursClass, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":RegionResultSet", $cursReg, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ResultSet", $cursRes, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":TotResultSet", $cursTot, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($cursClass);
        ociexecute($cursReg);
        ociexecute($cursRes);
        ociexecute($cursTot);
        $arrcurs = array();
        $arrcurs['curClass'] = $cursClass;
        $arrcurs['curReg'] = $cursReg;
        $arrcurs['curRes'] = $cursRes;
        $arrcurs['curTot'] = $cursTot;
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $res = array();
        while (OCIFetchInto($cursClass, $ResultSet, OCI_ASSOC)) {
            $res['cursClass'][] = $ResultSet;
        }
        while (OCIFetchInto($cursReg, $ResultSet, OCI_ASSOC)) {
            $res['curReg'][] = $ResultSet;
        }
        while (OCIFetchInto($cursRes, $ResultSet, OCI_ASSOC)) {
            $res['curRes'][] = $ResultSet;
        }
        while (OCIFetchInto($cursTot, $ResultSet, OCI_ASSOC)) {
            $res['curTot'][] = $ResultSet;
        }
        return($res);
    }

    function getAllNodeAndPop($regionname, $classname) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        if ($classname == '')
            $classname = null;
        if ($regionname == '')
            $regionname = null;
        //echo $regionname.' - '. $classname;
        $sql_procCall = "BEGIN CPM.CPM_GETALLNODEANDPOP( :regionname, :sloclass, :ResultSet, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionname", $regionname, 400);
        ocibindbyname($res_procCall, ":sloclass", $classname, 2000);
        ocibindbyname($res_procCall, ":ResultSet", $curs, -1, OCI_B_CURSOR);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $res = array();
        while (OCIFetchInto($curs, $ResultSet, OCI_BOTH)) {
            $res[] = $ResultSet;
        }
        return($res);
    }

    function deleteNodeById($nodeid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETENODEBYID(:nodeid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":nodeid", $nodeid, 100);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs = array();
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $arrcurs['curRes'] = $curs;
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deletePopById($popid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETEPOPBYID(:popid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":popid", $popid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        $arrcurs['ErrorMessage'] = $ErrorMessage;
        $arrcurs['ErrorCode'] = $ErrorCode;
        $arrcurs['curRes'] = $curs;
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deleteRegionById($regionid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETEREGIONBYID(:regionid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":regionid", $regionid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deleteServiceById($serviceid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETESERVICEBYID(:serviceid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":serviceid", $serviceid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deletePoptypeById($poptypeid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETEPOPTYPEBYID(:poptypeid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":poptypeid", $poptypeid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deleteColoById($coloid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        $sql_procCall = "BEGIN CPM.CPM_DELETECOLOBYID(:coloid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":coloid", $coloid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deleteStateById($stateid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $stateid;
        $sql_procCall = "BEGIN CPM.CPM_DELETESTATEBYID(:stateid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":stateid", $stateid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

    function deleteCityById($cityid) {
        $this->varOrConnection;
        $curs = OCINewCursor($this->varOrConnection);
        //echo $stateid;
        $sql_procCall = "BEGIN CPM.CPM_DELETECITYBYID(:cityid, :ErrorCode, :ErrorMessage); END;";
        $res_procCall = ociparse($this->varOrConnection, $sql_procCall) or die('Can not Execute statment');
        ocibindbyname($res_procCall, ":cityid", $cityid, 100);
        ocibindbyname($res_procCall, ":ErrorMessage", $ErrorMessage, 2000);
        ocibindbyname($res_procCall, ":ErrorCode", $ErrorCode, 100);
        ociexecute($res_procCall) or die('Can not Execute statment');
        ociexecute($curs);
        if ($ErrorCode) {
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($ErrorMessage) . ", Error Query: " . $sql_procCall . "\n";
            fwrite($handle, $data);
            fclose($handle);
            return $arrcurs;
        } else {
            return true;
        }
    }

}
