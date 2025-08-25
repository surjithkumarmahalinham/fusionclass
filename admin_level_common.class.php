<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M 
# DATE         : 02-MAR-2017
# DESCRIPTION  : ADMIN LEVEL COMMON FUNCTIONS
############################################################################

class ADMIN_LEVEL_COMMON {

    var $User_Session;
    var $ES_MATRIX;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        $this->ES_MATRIX = new ESCALATION_MATRIX();
    }

    public function get_matrix_details($condition = '') {
        $selectquery = "select EM_ID, EM_LEVEL,case
         when EM_LEVEL = 1 then 'First Level'
         when EM_LEVEL = 2 then 'Second Level'
         when EM_LEVEL = 3 then 'Third Level'
         else 'Others'
       End as LEVELS,
       case
         when EM_STATUS = 'Y' then 'Active'
         else
          'In Active'
       End as EM_STATUS,
       EM_NAME,
       EM_REGION_NAME,
       em_mobile_no,
       em_email_id
  from ESCALATION_MATRIX where EM_STATUS='Y'$condition ";
        $results = DB :: ExecuteQuery($selectquery);
        return $results;
    }

    public function get_matrix_check($condition = '') {
          $selectquery = "select EM_ID, EM_LEVEL,case
         when EM_LEVEL = 1 then 'First Level'
         when EM_LEVEL = 2 then 'Second Level'
         when EM_LEVEL = 3 then 'Third Level'
         else 'Others'
       End as LEVELS,
       case
         when EM_STATUS = 'Y' then 'Active'
         else
          'In Active'
       End as EM_STATUS,
       EM_NAME,
       EM_REGION_NAME,
       em_mobile_no,
       em_email_id
  from ESCALATION_MATRIX where EM_STATUS='Y'$condition ";
        $results = DB :: ExecuteQuery($selectquery);
        return $results;
    }

}
