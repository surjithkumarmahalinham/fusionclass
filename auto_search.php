<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 29/11/2011
# DESCRIPTION  : SIFY SECURE RSDM SEARCH
############################################################################

ob_start();
include_once("../../common.php");
FUSIONPAGE::$accessibleBy = array(USER_TYPE_USER);
FUSIONPAGE::Initialize(MEMBER_PAGE);

$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
$ID   			=  HttpRequest::GetRequestParm('ID');  
$custName   	=  HttpRequest::GetRequestParm('custName'); 
$orderNO	   	=  HttpRequest::GetRequestParm('orderNO'); 
$objectFSI		=	new FUS_SS_IMPL();
$res =	$objectFSI->RMView($ID,$custName,$orderNO);


//echo $query;
/*****************************************************************/
echo '{"ResultSet": {"Result":'.json_encode($res).'}}';
/******************************************************************/

ob_end_flush();
?>  