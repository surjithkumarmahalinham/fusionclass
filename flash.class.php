<?php

class flash {

    function flash() {
        if (!array_key_exists('flash_messages', $_SESSION))
            $_SESSION['flash_messages'] = array();
    }

    /*
     * @param $type is the type of error values are - _success or _error
     */

    public static function add($type, $msg, $time = NULL) {

        if (!array_key_exists($type, $_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'][$type] = $msg;
        }
        if (!empty($time)) {
            $_SESSION['flash-time'] = (int) $time;
        }
    }

    public static function display() {
        $return = array();
        $time = !empty($_SESSION['flash-time'])?"<script type='text/javascript'>setTimeout(function() {   jQuery('#flash-msg').fadeOut('slow');  }, ".$_SESSION['flash-time'].");</script>":'';
        if (!empty($_SESSION['flash_messages']['_success'])) {
            $return['_success'] = '<span id="flash-msg" style="width:100px; border:1px solid; color:green; font-weight:bold; padding:15px; background-color:#E4F7BD; border-color:#BED731;"><img src="' . IMGPATH . '/tick.png" alt="">' . $_SESSION['flash_messages']['_success'] . '</span>'
                    . $time;
            unset($_SESSION['flash_messages']['_success']);
            if (!empty($_SESSION['flash-time']))
                unset($_SESSION['flash-time']);
        }
        if (!empty($_SESSION['flash_messages']['_error'])) {
            $return['_error'] = '<span id="flash-msg" style="width:100px; border:1px solid; padding:15px; color:red; background-color:#FBEFF2; font-weight:bold;"><img src="' . IMGPATH . '/flash_error.png" align="middle" alt="">' . $_SESSION['flash_messages']['_error'] . '</span>'
                    . $time;
            unset($_SESSION['flash_messages']['_error']);
            if (!empty($_SESSION['flash-time']))
                unset($_SESSION['flash-time']);
        }
        return $return;
    }

}

?>