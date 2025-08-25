<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, SEB 16 2009
# DESCRIPTION  : EMAL CLASS
############################################################################

include_once(ROOTPATH . "classes/email/phpxml/phpxml.php");
include_once(ROOTPATH . "classes/email/mime/htmlMimeMail.php");
include_once(ROOTPATH . "classes/email/mime/mimetype.php");

//directory to store attachments files, files will be deleted after mail has been sent
$uploaddir = ROOTPATH . "classes/email/attachment/";

class Mail extends DBObject {

    var $dblink;
    var $msg_data;
    var $db;
    var $dbConnection;

    function Mail() {
        $msg_data = array();
    }

    function ParseTemplate($TemplateName) {
        $template_content = array();
        $template_content = MakeXMLTree($TemplateName);

        return $template_content;
    }

    function InsertItem(&$MsgData, $VarName, $TableName = '', $FieldName = '', $PKName = '', $PKValue = '', $Value = '') {

        $MsgData = str_replace($VarName, $Value, $MsgData);
    }

    //CONNECTIVITY  EMAIL
    function SendMail($to, $from, $subject, $message, $filename = '', $cc = '', $bcc = '', $img = '', $format = 1, &$ConnObject = null, $dear = null, $regards = null) {


        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        if (2 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl_wel.htm");
        } else if (1 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl.htm");
        } else if (3 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl_common.htm");
        };

        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);

        $this->InsertItem($strMail, "{site_url}", "", "", "", "", LINK_PATH);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");

        $this->InsertItem($strMail, "{grey_image}", "", "", "", "", $custobj->CUSTOMER_NAME);
        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "{mail_footer_text}", "", "", "", "", "Copyright &#65533;2010. Sify Technologies Limited. All rights reserved.");
        $this->InsertItem($strMail, "#start_font#", "", "", "", "", "<font face='verdana' size='10px'>");
        $this->InsertItem($strMail, "#end_font#", "", "", "", "", "</font>");
        $this->InsertItem($strMail, "#start_dear#", "", "", "", "", "<span class='dear'>");
        $this->InsertItem($strMail, "#end_dear#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#start_regards#", "", "", "", "", "<span class='regards'>");
        $this->InsertItem($strMail, "#end_regards#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#site_name#", "", "", "", "", "Sify");
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br>");
        $this->InsertItem($strMail, "#tabStart#", "", "", "", "", '<table cellpadding="1" style= "font-size:9pt;font-family:Arial,Verdana;border:1px dotted #4280AF;color:#333333;" width="85%;" cellspacing="2" border="0">');
        $this->InsertItem($strMail, "#tabEnd#", "", "", "", "", '</table>');
        $this->InsertItem($strMail, "#trStart#", "", "", "", "", '<tr bgcolor="#eeeeee">');
        $this->InsertItem($strMail, "#trEnd#", "", "", "", "", '</tr>');
        $this->InsertItem($strMail, "#tdStart#", "", "", "", "", '<td width="50%">');
        $this->InsertItem($strMail, "#tdEnd#", "", "", "", "", '</td>');
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');

        if ($ConnObject != null) {

            $content = $this->ParseTemplate(ROOTPATH . "classes/email/alert_message.xml");

            $this->InsertItem($strMail, "#order_number#", "", "", "", "", $ConnObject->ORDER_NO);
            $this->InsertItem($strMail, "#clientName#", "", "", "", "", $ConnObject->CUSTOMER_NAME);
            $this->InsertItem($strMail, "#custID#", "", "", "", "", $ConnObject->CUSTOMER_NO);
            $this->InsertItem($strMail, "#linkID#", "", "", "", "", $ConnObject->LINK_ID);
            $this->InsertItem($strMail, "#implLoc#", "", "", "", "", $ConnObject->CUSTOMER_ADDRESS);
            $this->InsertItem($strMail, "#sitecode#", "", "", "", "", $ConnObject->SITECODE);
            $this->InsertItem($strMail, "#SerType#", "", "", "", "", $ConnObject->OPG_FORM_CONTEXT);
            $this->InsertItem($strMail, "#serCat#", "", "", "", "", $ConnObject->CUSTOMER_TYPE);
            $this->InsertItem($strMail, "#amendAct#", "", "", "", "", $ConnObject->ACTIVITY);
            $this->InsertItem($strMail, "#lastMail#", "", "", "", "", $ConnObject->LINK_LAST_MILE);
            $this->InsertItem($strMail, "#linkType#", "", "", "", "", $ConnObject->LINK_TYPE);
        }
        //return $mime_mail;
        //		$tm = microtime();
        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);



        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        //unlink($text_filepath);
        //unlink($html_filepath);



        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    function SendPOMail($to, $from, $subject, $message, $filename = '', $cc = '', $bcc = '', $img = '', $format = 1, &$ConnObject = null, $dear = null, $regards = null) {

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();
        //Set source address
        $mime_mail->setFrom($from);
        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);
        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }
        //Set message body
        if (2 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl_wel.htm");
        } else if (1 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl.htm");
        } else if (3 == $format) {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl_common.htm");
        };
        $strMail .= "<br> To Address: " . $to;
        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);

        $this->InsertItem($strMail, "{site_url}", "", "", "", "", LINK_PATH);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");

        $this->InsertItem($strMail, "{grey_image}", "", "", "", "", $custobj->CUSTOMER_NAME);
        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "{mail_footer_text}", "", "", "", "", "Copyright &#65533;2010. Sify Technologies Limited. All rights reserved.");
        $this->InsertItem($strMail, "#start_font#", "", "", "", "", "<font face='verdana' size='10px'>");
        $this->InsertItem($strMail, "#end_font#", "", "", "", "", "</font>");
        $this->InsertItem($strMail, "#start_dear#", "", "", "", "", "<span class='dear'>");
        $this->InsertItem($strMail, "#end_dear#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#start_regards#", "", "", "", "", "<span class='regards'>");
        $this->InsertItem($strMail, "#end_regards#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#site_name#", "", "", "", "", "Sify");
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br>");
        $this->InsertItem($strMail, "#tabStart#", "", "", "", "", '<table cellpadding="1" style= "font-size:9pt;font-family:Arial,Verdana;border:1px dotted #4280AF;color:#333333;" width="85%;" cellspacing="2" border="0">');
        $this->InsertItem($strMail, "#tabEnd#", "", "", "", "", '</table>');
        $this->InsertItem($strMail, "#trStart#", "", "", "", "", '<tr bgcolor="#eeeeee">');
        $this->InsertItem($strMail, "#trEnd#", "", "", "", "", '</tr>');
        $this->InsertItem($strMail, "#tdStart#", "", "", "", "", '<td width="50%">');
        $this->InsertItem($strMail, "#tdEnd#", "", "", "", "", '</td>');
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');

        if ($ConnObject != null) {

            $content = $this->ParseTemplate(ROOTPATH . "classes/email/alert_message.xml");

            $this->InsertItem($strMail, "#order_number#", "", "", "", "", $ConnObject->ORDER_NO);
            $this->InsertItem($strMail, "#clientName#", "", "", "", "", $ConnObject->CUSTOMER_NAME);
            $this->InsertItem($strMail, "#custID#", "", "", "", "", $ConnObject->CUSTOMER_NO);
            $this->InsertItem($strMail, "#linkID#", "", "", "", "", $ConnObject->LINK_ID);
            $this->InsertItem($strMail, "#implLoc#", "", "", "", "", $ConnObject->CUSTOMER_ADDRESS);
            $this->InsertItem($strMail, "#sitecode#", "", "", "", "", $ConnObject->SITECODE);
            $this->InsertItem($strMail, "#SerType#", "", "", "", "", $ConnObject->OPG_FORM_CONTEXT);
            $this->InsertItem($strMail, "#serCat#", "", "", "", "", $ConnObject->CUSTOMER_TYPE);
            $this->InsertItem($strMail, "#amendAct#", "", "", "", "", $ConnObject->ACTIVITY);
            $this->InsertItem($strMail, "#lastMail#", "", "", "", "", $ConnObject->LINK_LAST_MILE);
            $this->InsertItem($strMail, "#linkType#", "", "", "", "", $ConnObject->LINK_TYPE);
        }
//        //return $mime_mail;
//        //		$tm = microtime();
//        $hndl = fopen(ROOTPATH . "mailPO.html", "a+");
//        fwrite($hndl, $strMail);
//        fclose($hndl);
        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);
        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        //unlink($text_filepath);
        //unlink($html_filepath);



        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    //FEASIBILITY EMAIL
    function SendMailFeasi($to, $from, $subject, $message, $cc = '', &$custObj = null, &$connFeasObj = null) {


        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);



        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_tpl_feasi.htm");


        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);

        $this->InsertItem($strMail, "{site_url}", "", "", "", "", LINK_PATH);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");

        $this->InsertItem($strMail, "{grey_image}", "", "", "", "", $custobj->CUSTOMER_NAME);
        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "{mail_footer_text}", "", "", "", "", "Copyright &#65533;2010. Sify Technologies Limited. All rights reserved.");
        $this->InsertItem($strMail, "#start_font#", "", "", "", "", "<font face='verdana' size='10px'>");
        $this->InsertItem($strMail, "#end_font#", "", "", "", "", "</font>");
        $this->InsertItem($strMail, "#start_dear#", "", "", "", "", "<span class='dear'>");
        $this->InsertItem($strMail, "#end_dear#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#start_regards#", "", "", "", "", "<span class='regards'>");
        $this->InsertItem($strMail, "#end_regards#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#site_name#", "", "", "", "", "Sify");
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br>");
        $this->InsertItem($strMail, "#tabStart#", "", "", "", "", '<table cellpadding="1" width="750px;" cellspacing="2" border="0">');
        $this->InsertItem($strMail, "#tabEnd#", "", "", "", "", '</table>');
        $this->InsertItem($strMail, "#trStart#", "", "", "", "", '<tr bgcolor="#eeeeee">');
        $this->InsertItem($strMail, "#trEnd#", "", "", "", "", '</tr>');
        $this->InsertItem($strMail, "#tdStart#", "", "", "", "", '<td width="50%">');
        $this->InsertItem($strMail, "#tdEnd#", "", "", "", "", '</td>');
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');


        if ($connFeasObj != null) {

            $address = $connFeasObj->FCF_ADDRESS1 . ", " . $connFeasObj->FCF_ADDRESS2 . ", " . $connFeasObj->FCF_ADDRESS3;

            $this->InsertItem($strMail, "#feasibility_id#", "", "", "", "", $connFeasObj->FCF_FEASIBILITY_ID);
            $this->InsertItem($strMail, "#clientName#", "", "", "", "", $custObj->FCRC_CUST_NAME);
            $this->InsertItem($strMail, "#custID#", "", "", "", "", $custObj->FCRC_CUST_ID);
            $this->InsertItem($strMail, "#implLoc#", "", "", "", "", $address);
            $this->InsertItem($strMail, "#implState#", "", "", "", "", $connFeasObj->FCF_STATE);
            $this->InsertItem($strMail, "#implCity#", "", "", "", "", $connFeasObj->FCF_CITY);
            $this->InsertItem($strMail, "#SerType#", "", "", "", "", $connFeasObj->FCF_SERVICE_TYPE);
            $this->InsertItem($strMail, "#serCat#", "", "", "", "", $connFeasObj->FCF_SERVICE_CATEGORY);
            $this->InsertItem($strMail, "#amendAct#", "", "", "", "", $connFeasObj->FCF_PROVISION_TYPE);
            $this->InsertItem($strMail, "#personName#", "", "", "", "", $connFeasObj->FCF_CONT_NAME);
            $this->InsertItem($strMail, "#personPhone#", "", "", "", "", $connFeasObj->FCF_PHONE1);
            if ($connFeasObj->FCF_ORDER_STATUS == 'L1') {
                $wl = "L1 " . $connFeasObj->FCF_LOCALLOOP_TYPE;
            } else {
                $wl = $connFeasObj->FCF_LOCALLOOP_TYPE;
            }
			if ($connFeasObj->FCF_PROVISION_TYPE != 'New-Link') {
                $this->InsertItem($strMail, "#linkid#", "", "", "", "", $connFeasObj->FCF_LINK_ID);
            }else {
				$this->InsertItem($strMail, "#linkid#", "", "", "", "", "-");
			}
            $this->InsertItem($strMail, "#lastMail#", "", "", "", "", $wl . " | " . $connFeasObj->FCF_SIFYONNET_FIBER . " | 
			" . $connFeasObj->FCF_SIFYOFFNET_LL . " | " . $connFeasObj->FCF_SIFYOFFNET_WL);
            //$this->InsertItem($strMail, "#lastMail#", "", "", "", "",$connFeasObj->FCF_LOCALLOOP_TYPE ." | ".$connFeasObj->FCF_SIFYONNET_FIBER ." | ".$connFeasObj->FCF_SIFYOFFNET_LL." | ".$connFeasObj->FCF_SIFYOFFNET_WL);
            $this->InsertItem($strMail, "#bwType#", "", "", "", "", $connFeasObj->FCF_PORT_BW . "-" . $connFeasObj->FCF_PORT_BW_TYPE);
            $this->InsertItem($strMail, "#reqName#", "", "", "", "", $connFeasObj->FCF_CREATED_BY);
            $this->InsertItem($strMail, "#reqDate#", "", "", "", "", $connFeasObj->FCF_CREATED_ON);
        }

        //return $mime_mail;
        //		$tm = microtime();
        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);



        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);
        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        //unlink($text_filepath);
        //unlink($html_filepath);



        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    //DEMO CONNECTIVITY  EMAIL
    function SendDemoMail($to, $from, $subject, $message, $filename = '', $cc = '', $bcc = '', $img = '', $format = 1, &$ConnObject = null, $dear = null, $regards = null) {

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body

        $strMail = file_get_contents(ROOTPATH . "classes/email/email_demo_tpl.htm");


        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);

        $this->InsertItem($strMail, "{site_url}", "", "", "", "", LINK_PATH);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");

        $this->InsertItem($strMail, "{grey_image}", "", "", "", "", $custobj->CUSTOMER_NAME);
        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "{mail_footer_text}", "", "", "", "", "Copyright &#65533;2010. Sify Technologies Limited. All rights reserved.");
        $this->InsertItem($strMail, "#start_font#", "", "", "", "", "<font face='verdana' size='10px'>");
        $this->InsertItem($strMail, "#end_font#", "", "", "", "", "</font>");
        $this->InsertItem($strMail, "#start_dear#", "", "", "", "", "<span class='dear'>");
        $this->InsertItem($strMail, "#end_dear#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#start_regards#", "", "", "", "", "<span class='regards'>");
        $this->InsertItem($strMail, "#end_regards#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#site_name#", "", "", "", "", "Sify");
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br>");
        $this->InsertItem($strMail, "#tabStart#", "", "", "", "", '<table cellpadding="1" style= "font-size:9pt;font-family:Arial,Verdana;border:1px dotted #4280AF;color:#333333;" width="85%;" cellspacing="2" border="0">');
        $this->InsertItem($strMail, "#tabEnd#", "", "", "", "", '</table>');
        $this->InsertItem($strMail, "#trStart#", "", "", "", "", '<tr bgcolor="#D4FFD4">');
        $this->InsertItem($strMail, "#trEnd#", "", "", "", "", '</tr>');
        $this->InsertItem($strMail, "#tdStart#", "", "", "", "", '<td>');
        $this->InsertItem($strMail, "#tdEnd#", "", "", "", "", '</td>');
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');

        if ($ConnObject != null) {

            $this->InsertItem($strMail, "#demoID#", "", "", "", "", $ConnObject->FCF_FEASIBILITY_ID);
            $this->InsertItem($strMail, "#clientName#", "", "", "", "", $ConnObject->CUSTOMER_NAME);
            $this->InsertItem($strMail, "#custID#", "", "", "", "", $ConnObject->CUSTOMER_NO);
            //$this->InsertItem($strMail, "#linkID#", "", "", "", "",$ConnObject->LINK_ID);
            $this->InsertItem($strMail, "#implLoc#", "", "", "", "", $ConnObject->IMPL_ADDRESS);
            $this->InsertItem($strMail, "#city#", "", "", "", "", $ConnObject->CITY);
            $this->InsertItem($strMail, "#SerType#", "", "", "", "", $ConnObject->SERVICE_TYPE);
            //$this->InsertItem($strMail, "#serCat#", "", "", "", "",$ConnObject->CUSTOMER_TYPE);
            $this->InsertItem($strMail, "#amendAct#", "", "", "", "", $ConnObject->ACTIVITY);
            $this->InsertItem($strMail, "#lastMail#", "", "", "", "", $ConnObject->FCF_LOCALLOOP_TYPE);
            if (strtolower($ConnObject->ACTIVITY) == "bandwidth")
                $this->InsertItem($strMail, "#bandwidth#", "", "", "", "", $ConnObject->FCF_PORT_BW . "/" . $ConnObject->CURRENT_BW . "(Existing BW)");
            else
                $this->InsertItem($strMail, "#bandwidth#", "", "", "", "", $ConnObject->FCF_PORT_BW);
            $this->InsertItem($strMail, "#demoStart#", "", "", "", "", $ConnObject->FCF_DEMOSTART_DATE);
            $this->InsertItem($strMail, "#demoEnd#", "", "", "", "", $ConnObject->FCF_DEMOEND_DATE);
            $this->InsertItem($strMail, "#requestUser#", "", "", "", "", $ConnObject->FCF_CREATED_BY . " / " . $ConnObject->FCF_CREATED_ON);
        }

        //return $mime_mail;
        //		$tm = microtime();
        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);



        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, "mail");

        //unlink($text_filepath);
        //unlink($html_filepath);



        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    //DEMO CRON  EMAIL
    function SendCronMail($to, $from, $subject, $message, $filename = '', $cc = '', $bcc = '', $img = '', $format = 1, $dear = null, $regards = null) {

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body

        $strMail = file_get_contents(ROOTPATH . "classes/email/weekly_demo_alert_tpl.htm");
        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        //return $mime_mail;
        //		$tm = microtime();
        $hndl = fopen(ROOTPATH . "mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);
        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set CC
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, "mail");

        //unlink($text_filepath);
        //unlink($html_filepath);



        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    /**
      Send Mail to Sify Secure
      Modified By : M.B.JOHN:29-02-2012
     * */
    function SendMailSS($to, $from, $subject, $message, $cc = '', $bcc = '', $cusInfo = null, $logInfo = null, $dear = 'Team') {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        if ($logInfo != '') {
            $orderTable = "<tr bgcolor=\"#BED730\" ><td colspan=\"2\"><b>Logistics Information  :</b></td></tr> 
			<tr bgcolor=\"#eeeeee\"><td><b>Ordered Item</b></td><td>" . $logInfo['FSL_ORDER_ITEM'] . "</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td><b>Hardware Details</b></td><td>" . $cusInfo['CUSTOMER_JOB'] . "</td></tr>
			<tr bgcolor=\"#eeeeee\"><td><b>Serial Number</b></td><td>" . $logInfo['FSL_SERIAL_NO'] . "</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td><b>Invoice Number</b></td><td>" . $logInfo['FSL_INVOICE_NO'] . "</td></tr>
			<tr bgcolor=\"#eeeeee\"><td><b>Invoice Date</b></td><td>" . timestampToDate($logInfo['FSL_INVOICE_DATE']) . "</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td><b>Delivery Challan No.</b></td><td>" . $logInfo['FSL_CHALLAN_NO'] . "</td></tr>
			<tr bgcolor=\"#eeeeee\"><td><b>Warranty From</b></td><td>" . timestampToDate($logInfo['FSL_WARRANTY_FROM']) . "</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td><b>Warranty To</b></td><td>" . timestampToDate($logInfo['FSL_WARRANTY_TO']) . "</td></tr>
			<tr bgcolor=\"#eeeeee\"><td><b>Warranty With</b></td><td>" . $logInfo['FSL_WARRANTY_WITH'] . "</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td><b>Warranty Period</b></td><td>" . $logInfo['FSL_WARRANTY_PERIOD'] . " Year(s)</td></tr>
			<tr bgcolor=\"#eeeeee\"><td><b>Remarks</b></td><td>" . $logInfo['FSL_REMARKS'] . "</td></tr>";
        }
        $message .= "<table style=\"font-size:9pt;font-family:Arial,Verdana;border:1px solid #cccccc; color:#333333;\" cellpadding=\"2\" width=\"80%\" cellspacing=\"2\" border=\"0\">
		<tr bgcolor=\"#BED730\" ><td colspan=\"2\"><b>Customer Information:</b></td></tr> 
		<tr bgcolor=\"#D4FFD4\" width=\"20%\"><td><b>Order Number</b></td><td width=\"80%\">" . $cusInfo['ORDER_NO'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Customer Name</b></td><td>" . $cusInfo['CUSTOMER_NAME'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>Ordered Date</b></td><td>" . timestampToDate($cusInfo['DATE_ORDERED']) . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Address</b></td><td>" . $cusInfo['BILLING_ADDRESS'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>City</b></td><td>" . $cusInfo['CITY'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Site Code</b></td><td>" . $cusInfo['SITECODE'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>Region</b></td><td>" . $cusInfo['REGION_NAME'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>PO Number</b></td><td>" . $cusInfo['PO_NO'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>PO Date</b></td><td>" . timestampToDate($cusInfo['PO_DATE']) . "</td></tr>
		$orderTable
		</table>";


        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_ss_tpl.htm");
        $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br/>");
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');


        //return $mime_mail;
        //		$tm = microtime();
        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);
        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);
        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        //unlink($text_filepath);
        //unlink($html_filepath);

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    /**
      Send Mail to Video Conference
      Modified By : M.B.JOHN:29-07-2012
     * */
    function SendMailVideo($to, $from, $subject, $message, $cc = '', $bcc = '', $cusInfo = null, $dear = 'Team') {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        $message .= "Subject : $subject<br/><br/>
		<table style=\"font-size:9pt;font-family:Arial,Verdana;border:1px solid #cccccc; color:#333333;\" cellpadding=\"2\" width=\"80%\" cellspacing=\"2\" border=\"0\">
		<tr bgcolor=\"#BED730\" ><td colspan=\"2\"><b>Customer Information:</b></td></tr> 
		<tr bgcolor=\"#D4FFD4\" width=\"20%\"><td><b>Order Number</b></td><td width=\"80%\">" . $cusInfo['ORDER_NO'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Customer Name</b></td><td>" . $cusInfo['CUSTOMER_NAME'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>Ordered Date</b></td><td>" . timestampToDate($cusInfo['DATE_ORDERED']) . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Address</b></td><td>" . $cusInfo['BILLING_ADDRESS'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>City</b></td><td>" . $cusInfo['CITY'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>Site Code</b></td><td>" . $cusInfo['SITECODE'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>Region</b></td><td>" . $cusInfo['REGION_NAME'] . "</td></tr>
		<tr bgcolor=\"#eeeeee\"><td><b>PO Number</b></td><td>" . $cusInfo['PO_NO'] . "</td></tr>
		<tr bgcolor=\"#D4FFD4\"><td><b>PO Date</b></td><td>" . timestampToDate($cusInfo['PO_DATE']) . "</td></tr>
		</table>";


        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_video_tpl.htm");
        $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br/>");
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');


        //return $mime_mail;
        //		$tm = microtime();
        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */


        //$text = $mime_mail->getFile($text_filepath);
        //$html = $mime_mail->getFile($html_filepath);
        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);


        //$mime_mail->setText($message);
        //-- $mime_mail->setHtml($message);
        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        //$result = $mime_mail->send(array($to));
        //$result = $mime_mail->send($toArray,'smtp');

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        //unlink($text_filepath);
        //unlink($html_filepath);

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        return true;
        /* ----------------------------------------------------------------------------------------------------------- */
    }

    /**
     *
     * Send Mail to PRE/POC/Internal order mail for IT Services  
     * M.B.John : 14-03-2013 	
     *
     * */
    function SendPreOrderMail($fmsId, $user) {
        $dear = "Team";
        $subject = "";
        $obj_email = new FUS_MITS_SALES();
        $res = $obj_email->SelectRows("FMS_CUSTNAME,FMS_LOC,FMS_CUSTID,FMS_MODIFIED_BY,TO_CHAR(FMS_MODIFIED_ON, 'DD-MON-YYYY HH:MI:SS AM') as SR_DATE,FMS_SALESHEAD_NAME,TO_CHAR(FMS_SALESHEAD_MODIFIED_ON, 'DD-MON-YYYY HH:MI:SS AM') as P_DATE,FMS_SS_NAME, TO_CHAR(FMS_SS_MODIFIED_ON, 'DD-MON-YYYY HH:MI:SS AM') as SS_DATE,FMS_FLOW_STATUS, FMS_ORDER_STATUS, FMS_EIT_STATUS, FMS_TT_STATUS,FMS_TECHHEAD2_NAME,TO_CHAR(FMS_TECHHEAD_MODIFIED_ON, 'DD-MON-YYYY HH:MI:SS AM') as E_DATE, FMS_PRODUCT_STATUS, FMS_SS_STATUS, FMS_TRK_STATUS, FMS_SA_STATUS, FMS_AM_STATUS, FMS_ORDER_TYPE, FMS_OPG_MODIFIED_ON, FMS_OPG_BY", "FMS_ID='" . $fmsId . "' AND FMS_ACTIVE_STATUS = 'Y'");

        $FMS_ORDER_TYPE = $res[0]['FMS_ORDER_TYPE'];
        if ($FMS_ORDER_TYPE == 'INT')
            $ORDER_TYPE = 'Internal Order';
        elseif ($FMS_ORDER_TYPE == 'POC')
            $ORDER_TYPE = 'POC Order';
        else
            $ORDER_TYPE = 'Pre Order';
        //$subject = $ORDER_TYPE."-";

        $customer_name = $res[0]['FMS_CUSTNAME'];
        $customer_address = $res[0]['FMS_LOC'];
        if ($customer_address == "") {
            $customer_address = "NA";
        }
        $customer_id = $res[0]['FMS_CUSTID'];
        $date = $res[0]['FMS_TECHHEAD_MODIFIED_ON'];
        $app_name = $res[0]['FMS_TECHHEAD2_NAME'];
        $status = "";


        if ($res[0]['FMS_AM_STATUS'] == 505) {
            $raisedId = $res[0]['FMS_MODIFIED_BY'];
        } else if ($res[0]['FMS_SA_STATUS'] = 510) {
            $raisedId = $res[0]['FMS_MODIFIED_BY'];
        }

        $objGroup = new FUS_MAIL_CONFIG();
        $resGroup = $objGroup->LoadMails('Product Team');
        $pt_group_id = (count($resGroup) > 0 ) ? $resGroup[0]['FMC_MAILS'] : "";

        $resGroup = $objGroup->LoadMails('Sales Specialist');
        $ss_group_id = (count($resGroup) > 0 ) ? $resGroup[0]['FMC_MAILS'] : "";

        $resGroup = $objGroup->LoadMails('Transition Team');
        $tt_group_id = (count($resGroup) > 0 ) ? $resGroup[0]['FMC_MAILS'] : "";

        $resGroup = $objGroup->LoadMails('EIT');
        $eit_group_id = (count($resGroup) > 0 ) ? $resGroup[0]['FMC_MAILS'] : "";

        $resGroup = $objGroup->LoadMails('OPG');
        $opg_group_id = (count($resGroup) > 0 ) ? $resGroup[0]['FMC_MAILS'] : "";

        $from = "";
        $cc = "";
        if ($res[0]['FMS_ORDER_STATUS'] == "P") {
            $cat = "Project";
        } else if ($res[0]['FMS_ORDER_STATUS'] == "C") {
            $cat = "Product";
        }
        $cat = "";
        if ($FMS_ORDER_TYPE == 'INT') {
            $raised_team = "Internal Orders Product";
        } else if ($FMS_ORDER_TYPE == 'POC' || $res[0]['FMS_AM_STATUS'] != "") {
            $raised_team = "Sales Request";
        } else if ($res[0]['FMS_SA_STATUS'] != "") {
            $raised_team = "Solution Architect";
        }

        ################################## Sales Request & Solution Architech ###############################################
        if (($res[0]['FMS_FLOW_STATUS'] == 505 || $res[0]['FMS_FLOW_STATUS'] == 510) && $res[0]['FMS_PRODUCT_STATUS'] == "" && $res[0]['FMS_SS_STATUS'] == "") { //Sales Request			
            if ($FMS_ORDER_TYPE == 'INT') {
                $team = "Internal Orders Product";
            } else if ($FMS_ORDER_TYPE == 'POC' || $res[0]['FMS_AM_STATUS'] == 505) {
                $team = "Sales Request";
            } else if ($res[0]['FMS_SA_STATUS'] = 510) {
                $team = "Solution Architect";
            }

            $status = "Raised";
            $date = $res[0]['SR_DATE'];
            $app_name = $raisedId;
            $to = $pt_group_id . "," . $ss_group_id;
            $cc = $raisedId;
            $subject = "Pending with Product & Sales Specialist Team";
            $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $status . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $app_name . "&nbsp;</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Product</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>
			<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Sales Specialist</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>";
        }

        if ($res[0]['FMS_TRK_STATUS'] == 513 || $res[0]['FMS_TRK_STATUS'] == 523 || $res[0]['FMS_TRK_STATUS'] == 533 || $res[0]['FMS_TRK_STATUS'] == 556) { //Sales Request
            $status = "Raised";
            $date = $res[0]['SR_DATE'];
            $app_name = $res[0]['FMS_MODIFIED_BY'];
            $to = $pt_group_id . "," . $ss_group_id;
            $cc = $raisedId;
            $subject = "Pending with Product & Sales Specialist Team";
            $team = $raised_team;
            $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $raised_team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Re-Assigned</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $app_name . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Product</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Sales Specialist</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>";
        }
        ##################################### PT & SS & TT -> Reject ###############################################################
        if ($res[0]['FMS_TRK_STATUS'] == 512 || $res[0]['FMS_TRK_STATUS'] == 522 || $res[0]['FMS_TRK_STATUS'] == 532 || $res[0]['FMS_TRK_STATUS'] == 555) {
            if ($res[0]['FMS_TRK_STATUS'] == 512) {
                $status = "Rejected"; // product
                $date = $res[0]['P_DATE'];
                $app_name = $user;
                $to = $raisedId;
                $cc = $pt_group_id;
                $subject = "Pending with " . $raised_team . " Team";
                $dear = $raisedId;
                $team = "Product";
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $raised_team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Product</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Rejected</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $app_name . "&nbsp;</td></tr>";
            } else if ($res[0]['FMS_TRK_STATUS'] == 522) {
                $status = "Rejected"; // sp
                $date = $res[0]['SS_DATE'];
                $app_name = $user;
                $to = $raisedId;
                $cc = $ss_group_id;
                $subject = "Pending with " . $raised_team . " Team";
                $dear = $raisedId;
                $team = "Sales Specialist";
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $raised_team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Sales Specialist</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Rejected</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $app_name . "&nbsp;</td></tr>";
            } else if ($res[0]['FMS_TRK_STATUS'] == 532) {
                $status = "Rejected"; // tt
                $date = $res[0]['FMS_TECHHEAD_MODIFIED_ON'];
                $app_name = $user;
                $to = $raisedId;
                $cc = $tt_group_id;
                $subject = "Pending with " . $raised_team . " Team";
                $dear = $raisedId;
                $team = "Transition";
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $raised_team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>				
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Rejected</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>";
            } else if ($res[0]['FMS_TRK_STATUS'] == 555) {
                $status = "Rejected"; // tt
                $date = $res[0]['FMS_TECHHEAD_MODIFIED_ON'];
                $app_name = $user;
                $to = $raisedId;
                $cc = $opg_group_id;
                $subject = "Pending with " . $raised_team . " Team";
                $dear = $raisedId;
                $team = "OPG";
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $raised_team . " Team</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>				
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;OPG</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Rejected</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_OPG_MODIFIED_ON'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_OPG_BY'] . "&nbsp;</td></tr>";
            }
        }
        ##########################################################################

        if ($res[0]['FMS_TRK_STATUS'] == 516 || $res[0]['FMS_TRK_STATUS'] == 526) {
            $status = "Assigned"; // tt
            $app_name = $user;
            $to = $tt_group_id;
            $dear = $tt_group_id;
            $cc = $pt_group_id . ',' . $ss_group_id;
            $subject = "Clarifiction with Transition Team";
            if ($res[0]['FMS_TRK_STATUS'] == 516) {
                $team = "Product Team";
                $date = $res[0]['P_DATE'];
            } else {
                $team = "Sales Specialist Team";
                $date = $res[0]['SS_DATE'];
            }
            $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Assigned</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $app_name . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>				
				";
        }

        if ($res[0]['FMS_TRK_STATUS'] == 517 || $res[0]['FMS_TRK_STATUS'] == 527) {

            $status = "Assigned"; // tt
            $app_name = $user;
            $date = $res[0]['E_DATE'];
            $cc = $tt_group_id;
            if ($res[0]['FMS_TRK_STATUS'] == 517) {
                if ($res[0]['FMS_SS_STATUS'] == "") {
                    $team = "Product & Sales Specialist Team";
                    $subject = "Pending with Product & Sales Specialist Team";
                    $to = $pt_group_id . "," . $ss_group_id;
                } else {
                    $team = "Product Team";
                    $subject = "Pending with Product Team";
                    $to = $pt_group_id;
                }
            } else {
                if ($res[0]['FMS_PRODUCT_STATUS'] == "") {
                    $team = "Product & Sales Specialist Team";
                    $subject = "Pending with Product & Sales Specialist Team";
                    $to = $pt_group_id . "," . $ss_group_id;
                } else {
                    $team = "Sales Specialist Team";
                    $subject = "Pending with Sales Specialist Team";
                    $to = $ss_group_id;
                }
            }

            $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Assigned</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $date . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $app_name . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $team . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>				
				";
        }

        if ($res[0]['FMS_FLOW_STATUS'] == 530 && ($res[0]['FMS_TRK_STATUS'] == 530 || $res[0]['FMS_TRK_STATUS'] == 540 || $res[0]['FMS_TRK_STATUS'] == 543 || $res[0]['FMS_TRK_STATUS'] == 544 || $res[0]['FMS_TRK_STATUS'] == 545)) {
            if ($res[0]['FMS_TRK_STATUS'] == 530) {
                $status = "Approved";
                $cc = $pt_group_id . "," . $ss_group_id;
                $to = $raisedId;
                $subject = "Completed";
                $cc .= "," . $tt_group_id;
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Product</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['P_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_SALESHEAD_NAME'] . "&nbsp;</td></tr>
					<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Sales Specialist</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['SS_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_SS_NAME'] . "&nbsp;</td></tr>
					";
                if ($res[0]['FMS_ORDER_TYPE'] == 'PRE') {
                    $dear = $raised_team;
                    if ($res[0]['FMS_TT_STATUS'] != "") {
                        $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>";
                    }
                    if ($res[0]['FMS_EIT_STATUS'] != "") {
                        $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Eit</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>";
                    }
                } else {
                    $dear = $tt_group_id;
                    $to = $tt_group_id;
                    $subject = "Pending with Transition Team";
                    $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>";
                }
            } else if ($res[0]['FMS_TRK_STATUS'] == 543 || $res[0]['FMS_TRK_STATUS'] == 545) {
                $status = ($res[0]['FMS_TRK_STATUS'] == 543) ? "Rejected" : "Approved"; // eit
                $subject = "Pending with Transition Team";
                $to = $tt_group_id;
                $cc = $eit_group_id;
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Eit</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $status . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>";
            } else if ($res[0]['FMS_TRK_STATUS'] == 540 || $res[0]['FMS_TRK_STATUS'] == 544) {
                $status = ($res[0]['FMS_TRK_STATUS'] == 540) ? "Assigned" : "Re-Assigned";
                $subject = "Pending with Eit Team";
                $to = $eit_group_id;
                $cc = $tt_group_id;
                $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $status . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Eit</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>";
            }
        }
        if ($res[0]['FMS_TRK_STATUS'] == 550 & $res[0]['FMS_ORDER_TYPE'] != 'PRE') {
            $status = "Approved"; // tt
            $date = $res[0]['FMS_TECHHEAD_MODIFIED_ON'];
            $app_name = $user;
            $to = $opg_group_id;
            $cc = $tt_group_id;
            $subject = "Pending with opg Team";
            $dear = $opg_group_id;
            $team = "Transition";
            $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;OPG</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Pending</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;-</td></tr>
				";
        }


        if ($res[0]['FMS_TRK_STATUS'] == 560 && $res[0]['FMS_ORDER_TYPE'] != 'PRE') {
            $status = "Approved"; // tt
            $date = $res[0]['FMS_TECHHEAD_MODIFIED_ON'];
            $app_name = $user;
            $to = $raisedId;
            $cc = $tt_group_id . "," . $opg_group_id;
            $subject = "Completed";
            $dear = $raised_team;
            $team = "OPG";
            $row = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Product</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['P_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_SALESHEAD_NAME'] . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Sales Specialist</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['SS_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_SS_NAME'] . "&nbsp;</td></tr>
				<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>
				";
            if ($res[0]['FMS_EIT_STATUS'] != "") {
                $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Eit</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['E_DATE'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_TECHHEAD2_NAME'] . "&nbsp;</td></tr>";
            }

            $row .= "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;OPG</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;Approved</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_OPG_MODIFIED_ON'] . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">&nbsp;" . $res[0]['FMS_OPG_BY'] . "&nbsp;</td></tr>";
        }

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        if ($status != "") {
            $strMail = file_get_contents(ROOTPATH . "classes/email/email_pre_tpl.html");
        }
        $subject = "[" . $ORDER_TYPE . "][" . $subject . "]";
        $this->InsertItem($strMail, "{mail_header_text}", "", "", "", "", $subject);

        $this->InsertItem($strMail, "{site_url}", "", "", "", "", LINK_PATH);
        $this->InsertItem($strMail, "{header_image}", "", "", "", "", "images/com_logo.gif");

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "{mail_footer_text}", "", "", "", "", "Copyright ?2012. Sify Technologies Limited. All rights reserved.");
        $this->InsertItem($strMail, "#start_font#", "", "", "", "", "<font face='verdana' size='10px'>");
        $this->InsertItem($strMail, "#end_font#", "", "", "", "", "</font>");
        $this->InsertItem($strMail, "#start_dear#", "", "", "", "", "<span class='dear'>");
        $this->InsertItem($strMail, "#end_dear#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#start_regards#", "", "", "", "", "<span class='regards'>");
        $this->InsertItem($strMail, "#end_regards#", "", "", "", "", "</span>");
        $this->InsertItem($strMail, "#site_name#", "", "", "", "", "Sify");
        $this->InsertItem($strMail, "#br#", "", "", "", "", "<br>");
        $this->InsertItem($strMail, "#tabStart#", "", "", "", "", '<table cellpadding="1" style= "font-size:9pt;font-family:Arial,Verdana;border:1px dotted #4280AF;color:#333333;" width="85%;" cellspacing="2" border="0">');
        $this->InsertItem($strMail, "#tabEnd#", "", "", "", "", '</table>');
        $this->InsertItem($strMail, "#trStart#", "", "", "", "", '<tr bgcolor="#eeeeee">');
        $this->InsertItem($strMail, "#trEnd#", "", "", "", "", '</tr>');
        $this->InsertItem($strMail, "#tdStart#", "", "", "", "", '<td width="50%">');
        $this->InsertItem($strMail, "#tdEnd#", "", "", "", "", '</td>');
        $this->InsertItem($strMail, "#sb#", "", "", "", "", '<b>');
        $this->InsertItem($strMail, "#eb#", "", "", "", "", '</b>');

        $this->InsertItem($strMail, "#CUS_NAME#", "", "", "", "", $customer_name);
        $this->InsertItem($strMail, "#CUS_ID#", "", "", "", "", $customer_id);
        $this->InsertItem($strMail, "#CUS_ADD#", "", "", "", "", $customer_address);
        $this->InsertItem($strMail, "#ORDER_NO#", "", "", "", "", $fmsId);
        $this->InsertItem($strMail, "#ORDER_TYPE#", "", "", "", "", $ORDER_TYPE);

        $this->InsertItem($strMail, "#STATUS#", "", "", "", "", $status);
        $this->InsertItem($strMail, "#TEAM#", "", "", "", "", $team);
        $this->InsertItem($strMail, "#REQ_DATE#", "", "", "", "", $date);
        $this->InsertItem($strMail, "#APP_NAME#", "", "", "", "", $user);
        $this->InsertItem($strMail, "#ROW#", "", "", "", "", $row);
        $this->InsertItem($strMail, "#SUBJECT#", "", "", "", "", $subject);
        $this->InsertItem($strMail, "#TO#", "", "", "", "", $to);
        $this->InsertItem($strMail, "#CC#", "", "", "", "", $cc);
        $this->InsertItem($strMail, "#CATEGORY#", "", "", "", "", $cat);

        //return $mime_mail;
        //$hndl = fopen(ROOTPATH."mail.html", "a+");
        //fwrite($hndl, $strMail);
        //fclose($hndl);  

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');

        $obj_email_log = new FUS_MITS_MAILER_LOG();

        $obj_email_log->FMML_TO = $to;
        $obj_email_log->FMML_STATUS = $subject;
        $obj_email_log->FMML_CREATED_ON = $obj_email_log->sysdate();
        $obj_email_log->FMML_CREATED_BY = $user;
        $obj_email_log->FMML_CC = $cc;
        $obj_email_log->FMML_MODULE_NAME = $ORDER_TYPE;
        $obj_email_log->MITS_ID = $fmsId;
        $obj_email_log->FMML_TEAM_NAME = strtoupper($team);
        $obj_email_log->FMML_FLAG = 'N';

        $insert_id = $obj_email_log->Insert();

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */

        if (is_bool($result) === true) {
            $fields = array(
                "FMML_FLAG" => 'Y'
            );

            $resUpdate = $obj_email_log->UpdateRecord($fields, $fields, "FMML_ID='" . $insert_id . "'");
        }
        /* ----------------------------------------------------------------------------------------------------------- */
        return true;
    }

    //IT SERVICE DC ASSIGN EMAIL

    function SendDCAssignMail(
    $to, $from, $subject, $message,
    $orderno, $filename = '', $cc = '', $bcc = '', $img = '',
        $dear = null, $regards = null, $type = null, $team = null
) {



        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_delivery_owner.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        $this->InsertItem($strMail, "#order_number#", "", "", "", "", $orderno);

        //return $mime_mail;

        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }

        $mime_mail->setReturnPath("alert@sify.net");

        $result = $mime_mail->send($toArray, 'mail');


        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");

        $obj_email_log = new FUS_MITS_MAILER_LOG();

        $obj_email_log->FMML_TO = str_replace(',', ', ', $to);
        $obj_email_log->FMML_STATUS = $status;
        $obj_email_log->FMML_CREATED_ON = $obj_email_log->sysdate();
        $obj_email_log->FMML_CREATED_BY = $regards;
        $obj_email_log->FMML_CC = str_replace(',', ', ', $cc);
        $obj_email_log->FMML_MODULE_NAME = "POST_ORDER";
        $obj_email_log->MITS_ID = $orderno;
        $obj_email_log->FMML_TEAM_NAME = strtoupper($team);
        $obj_email_log->FMML_FLAG = 'N';

        $insert_id = $obj_email_log->Insert();

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */

        if (is_bool($result) === true) {
            $fields = array(
                "FMML_FLAG" => 'Y'
            );

            $resUpdate = $obj_email_log->UpdateRecord($fields, $fields, "FMML_ID='" . $insert_id . "'");
        }
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    //IT SERVICE POST ORDER EMAIL

    function SendPostOrderMail($to, $from, $subject, $message, $filename = '', $cc = '', $bcc = '', $img = '', &$ITserviceObj = null, $ITspocObj = null, $dear = null, $regards = null, $type = null, $team = null) {
        // Assigned Teams from DB
        $teamarr = array();
        foreach ($ITspocObj as $val) {
            $teamarr[] = $val['FMSO_TEAM_NAME'];
        }
        //print_pre($teamarr);

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom("sifyapp.alerts@sifycorp.com");

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_post_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        if ($ITserviceObj != null) {
            $this->InsertItem($strMail, "#order_number#", "", "", "", "", $ITserviceObj[0]['FMI_ORDER_NO']);
            $this->InsertItem($strMail, "#custName#", "", "", "", "", $ITserviceObj[0]['FMI_CUSTOMER_NAME']);
            $this->InsertItem($strMail, "#custAddr#", "", "", "", "", $ITserviceObj[0]['FMI_CUSTOMER_ADDRESS']);

            // Transition

            if ($ITserviceObj[0]['FMI_TRANS_FLOW_STATUS'] == 3 && $ITserviceObj[0]['FMI_ORDER_STATUS'] != 3) {

                $TRANstatus = 'Approved';
                if ($ITserviceObj[0]['FMI_EIT_FLOW_STATUS'] == NULL && $ITserviceObj[0]['FMI_EIT_STATUS'] == 'R') {
                    $TRANstatus = 'Re-approved to EIT';
                } else if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == NULL && $ITserviceObj[0]['FMI_SPOC_STATUS'] == 'R') {
                    $TRANstatus = 'Re-approved to SPOC';
                }
            } else if ($ITserviceObj[0]['FMI_TRANS_FLOW_STATUS'] == 3 && $ITserviceObj[0]['FMI_ORDER_STATUS'] == 3) {
                $TRANstatus = 'IR Uploaded';
            }

            $TRANmodifyBy = $ITserviceObj[0]['FMI_TRANS_MODIFIED_BY'];
            $TRANmodifyOn = $ITserviceObj[0]['FMI_TRANS_MODIFIED_DATE'];
            $TRANmodifyOn = substr($TRANmodifyOn, 0, 18) . ' ' . substr($TRANmodifyOn, -2);

            $TRANmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Transition</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $TRANstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $TRANmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $TRANmodifyBy . "&nbsp;</td></tr>";

            $this->InsertItem($strMail, "#Transition#", "", "", "", "", $TRANmsg);


            // EIT			

            if ($ITserviceObj[0]['FMI_EIT_FLOW_STATUS'] == NULL) {
                if ($ITserviceObj[0]['FMI_EIT_STATUS'] == NULL) {
                    $EITstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_EIT_STATUS'] == 'R') {
                    $EITstatus = 'Re-assigned';
                }
            } else if ($ITserviceObj[0]['FMI_EIT_FLOW_STATUS'] == 1) {
                $EITstatus = 'Rejected';
            } else if ($ITserviceObj[0]['FMI_EIT_FLOW_STATUS'] == 3) {

                $EITstatus = 'Assigned to SPOC';
                if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == NULL && $ITserviceObj[0]['FMI_SPOC_STATUS'] == 'R') {
                    $EITstatus = 'Re-assigned';
                }
                if ($type == 2 && $team == 'EIT') {
                    $EITstatus = 'SPOC Re-assignment';
                }
            }
            $EITmodifyBy = $ITserviceObj[0]['FMI_EIT_MODIFIED_BY'];
            $EITmodifyOn = $ITserviceObj[0]['FMI_EIT_MODIFIED_DATE'];
            $EITmodifyOn = substr($EITmodifyOn, 0, 18) . ' ' . substr($EITmodifyOn, -2);

            $EITmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">EIT</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $EITstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $EITmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $EITmodifyBy . "&nbsp;</td></tr>";

            $this->InsertItem($strMail, "#EIT#", "", "", "", "", $EITmsg);


            // SPOC
            if ($ITserviceObj[0]['FMI_EIT_FLOW_STATUS'] == 3) {

                if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == NULL) {
                    if ($ITserviceObj[0]['FMI_SPOC_STATUS'] == NULL) {
                        $SPOCstatus = 'Assigned';
                    } else if ($ITserviceObj[0]['FMI_SPOC_STATUS'] == 'R') {
                        $SPOCstatus = 'Re-assigned';
                    }
                } else if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == 1) {
                    $SPOCstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == 3) {
                    $SPOCstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_SPOC_FLOW_STATUS'] == 5) {
                    $SPOCstatus = 'In-Progress';
                    if ($team == 'SPOC' && $type == 2) {
                        $SPOCstatus = 'Re-submitted';
                    } else if ($team == 'SPOC' && $type == 5) {
                        $SPOCstatus = 'Clarified and Re-submitted';
                    } else {
                        $SPOCstatus = $SPOCstatus;
                    }
                }
                $SPOCmodifyBy = $ITserviceObj[0]['FMI_SPOC_MODIFIED_BY'];
                $SPOCmodifyOn = $ITserviceObj[0]['FMI_SPOC_MODIFIED_DATE'];
                $SPOCmodifyOn = substr($SPOCmodifyOn, 0, 18) . ' ' . substr($SPOCmodifyOn, -2);

                $SPOCmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">SPOC</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SPOCstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SPOCmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SPOCmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#SPOC#", "", "", "", "", $SPOCmsg);
            } else {
                $this->InsertItem($strMail, "#SPOC#", "", "", "", "", '');
            }

            // SECURITY
            if (in_array('SECURITY', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_SECURITY_FLOW_STATUS'] == NULL) {
                    $SECstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_SECURITY_FLOW_STATUS'] == 1) {
                    $SECstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_SECURITY_FLOW_STATUS'] == 2) {
                    $SECstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_SECURITY_FLOW_STATUS'] == 3) {
                    $SECstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_SECURITY_FLOW_STATUS'] == 5) {
                    $SECstatus = 'In-Progress';
                }
                $SECmodifyBy = $ITserviceObj[0]['FMI_SECURITY_MODIFIED_BY'];
                $SECmodifyOn = $ITserviceObj[0]['FMI_SECURITY_MODIFIED_DATE'];
                $SECmodifyOn = substr($SECmodifyOn, 0, 18) . ' ' . substr($SECmodifyOn, -2);

                $SECmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Security</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SECstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SECmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $SECmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Security#", "", "", "", "", $SECmsg);
            } else {
                $this->InsertItem($strMail, "#Security#", "", "", "", "", '');
            }

            // NETWORK
            if (in_array('NETWORK', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_NETWORK_FLOW_STATUS'] == NULL) {
                    $NWstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_NETWORK_FLOW_STATUS'] == 1) {
                    $NWstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_NETWORK_FLOW_STATUS'] == 2) {
                    $NWstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_NETWORK_FLOW_STATUS'] == 3) {
                    $NWstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_NETWORK_FLOW_STATUS'] == 5) {
                    $NWstatus = 'In-Progress';
                }
                $NWmodifyBy = $ITserviceObj[0]['FMI_NETWORK_MODIFIED_BY'];
                $NWmodifyOn = $ITserviceObj[0]['FMI_NETWORK_MODIFIED_DATE'];
                $NWmodifyOn = substr($NWmodifyOn, 0, 18) . ' ' . substr($NWmodifyOn, -2);

                $NWmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Network</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $NWstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $NWmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $NWmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Network#", "", "", "", "", $NWmsg);
            } else {
                $this->InsertItem($strMail, "#Network#", "", "", "", "", '');
            }

            // DATABASE
            if (in_array('DATABASE', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_DB_FLOW_STATUS'] == NULL) {
                    $DBstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_DB_FLOW_STATUS'] == 1) {
                    $DBstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_DB_FLOW_STATUS'] == 2) {
                    $DBstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_DB_FLOW_STATUS'] == 3) {
                    $DBstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_DB_FLOW_STATUS'] == 5) {
                    $DBstatus = 'In-Progress';
                }
                $DBmodifyBy = $ITserviceObj[0]['FMI_DB_MODIFIED_BY'];
                $DBmodifyOn = $ITserviceObj[0]['FMI_DB_MODIFIED_DATE'];
                $DBmodifyOn = substr($DBmodifyOn, 0, 18) . ' ' . substr($DBmodifyOn, -2);

                $DBmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Database</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DBstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DBmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DBmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Database#", "", "", "", "", $DBmsg);
            } else {
                $this->InsertItem($strMail, "#Database#", "", "", "", "", '');
            }

            // OS(Windows)
            if (in_array('OS - WINDOWS', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_WINDOWS_FLOW_STATUS'] == NULL) {
                    $WINstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_WINDOWS_FLOW_STATUS'] == 1) {
                    $WINstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_WINDOWS_FLOW_STATUS'] == 2) {
                    $WINstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_WINDOWS_FLOW_STATUS'] == 3) {
                    $WINstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_WINDOWS_FLOW_STATUS'] == 5) {
                    $WINstatus = 'In-Progress';
                }
                $WINmodifyBy = $ITserviceObj[0]['FMI_WINDOWS_MODIFIED_BY'];
                $WINmodifyOn = $ITserviceObj[0]['FMI_WINDOWS_MODIFIED_DATE'];
                $WINmodifyOn = substr($WINmodifyOn, 0, 18) . ' ' . substr($WINmodifyOn, -2);

                $WINmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">OS(Windows)</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $WINstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $WINmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $WINmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#OSWindows#", "", "", "", "", $WINmsg);
            } else {
                $this->InsertItem($strMail, "#OSWindows#", "", "", "", "", '');
            }

            // OS(LINUX)
            if (in_array('OS - LINUX', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_LINUX_FLOW_STATUS'] == NULL) {
                    $LINstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_LINUX_FLOW_STATUS'] == 1) {
                    $LINstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_LINUX_FLOW_STATUS'] == 2) {
                    $LINstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_LINUX_FLOW_STATUS'] == 3) {
                    $LINstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_LINUX_FLOW_STATUS'] == 5) {
                    $LINstatus = 'In-Progress';
                }
                $LINmodifyBy = $ITserviceObj[0]['FMI_LINUX_MODIFIED_BY'];
                $LINmodifyOn = $ITserviceObj[0]['FMI_LINUX_MODIFIED_DATE'];
                $LINmodifyOn = substr($LINmodifyOn, 0, 18) . ' ' . substr($LINmodifyOn, -2);

                $LINmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">OS(Linux)</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $LINstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $LINmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $LINmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#OSLinux#", "", "", "", "", $LINmsg);
            } else {
                $this->InsertItem($strMail, "#OSLinux#", "", "", "", "", '');
            }

            // STORAGE
            if (in_array('STORAGE', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_STORAGE_FLOW_STATUS'] == NULL) {
                    $STOstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_STORAGE_FLOW_STATUS'] == 1) {
                    $STOstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_STORAGE_FLOW_STATUS'] == 2) {
                    $STOstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_STORAGE_FLOW_STATUS'] == 3) {
                    $STOstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_STORAGE_FLOW_STATUS'] == 5) {
                    $STOstatus = 'In-Progress';
                }
                $STOmodifyBy = $ITserviceObj[0]['FMI_STORAGE_MODIFIED_BY'];
                $STOmodifyOn = $ITserviceObj[0]['FMI_STORAGE_MODIFIED_DATE'];
                $STOmodifyOn = substr($STOmodifyOn, 0, 18) . ' ' . substr($STOmodifyOn, -2);

                $STOmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Storage</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $STOstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $STOmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $STOmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Storage#", "", "", "", "", $STOmsg);
            } else {
                $this->InsertItem($strMail, "#Storage#", "", "", "", "", '');
            }

            // CLOUD
            if (in_array('CLOUD', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_CLOUD_FLOW_STATUS'] == NULL) {
                    $CLOstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_CLOUD_FLOW_STATUS'] == 1) {
                    $CLOstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_CLOUD_FLOW_STATUS'] == 2) {
                    $CLOstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_CLOUD_FLOW_STATUS'] == 3) {
                    $CLOstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_CLOUD_FLOW_STATUS'] == 5) {
                    $CLOstatus = 'In-Progress';
                }
                $CLOmodifyBy = $ITserviceObj[0]['FMI_CLOUD_MODIFIED_BY'];
                $CLOmodifyOn = $ITserviceObj[0]['FMI_CLOUD_MODIFIED_DATE'];
                $CLOmodifyOn = substr($CLOmodifyOn, 0, 18) . ' ' . substr($CLOmodifyOn, -2);

                $CLOmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Cloud</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $CLOstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $CLOmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $CLOmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Cloud#", "", "", "", "", $CLOmsg);
            } else {
                $this->InsertItem($strMail, "#Cloud#", "", "", "", "", '');
            }

            // BACKUP
            if (in_array('BACKUP', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_BACKUP_FLOW_STATUS'] == NULL) {
                    $BACstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_BACKUP_FLOW_STATUS'] == 1) {
                    $BACstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_BACKUP_FLOW_STATUS'] == 2) {
                    $BACstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_BACKUP_FLOW_STATUS'] == 3) {
                    $BACstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_BACKUP_FLOW_STATUS'] == 5) {
                    $BACstatus = 'In-Progress';
                }
                $BACmodifyBy = $ITserviceObj[0]['FMI_BACKUP_MODIFIED_BY'];
                $BACmodifyOn = $ITserviceObj[0]['FMI_BACKUP_MODIFIED_DATE'];
                $BACmodifyOn = substr($BACmodifyOn, 0, 18) . ' ' . substr($BACmodifyOn, -2);

                $BACmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">Backup</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $BACstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $BACmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $BACmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#Backup#", "", "", "", "", $BACmsg);
            } else {
                $this->InsertItem($strMail, "#Backup#", "", "", "", "", '');
            }

            // DC
            if (in_array('DC', $teamarr) == true) {

                if ($ITserviceObj[0]['FMI_DC_FLOW_STATUS'] == NULL) {
                    $DCstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_DC_FLOW_STATUS'] == 1) {
                    $DCstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_DC_FLOW_STATUS'] == 2) {
                    $DCstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_DC_FLOW_STATUS'] == 3) {
                    $DCstatus = 'Completed';
                } else if ($ITserviceObj[0]['FMI_DC_FLOW_STATUS'] == 5) {
                    $DCstatus = 'In-Progress';
                }
                $DCmodifyBy = $ITserviceObj[0]['FMI_DC_MODIFIED_BY'];
                $DCmodifyOn = $ITserviceObj[0]['FMI_DC_MODIFIED_DATE'];
                $DCmodifyOn = substr($DCmodifyOn, 0, 18) . ' ' . substr($DCmodifyOn, -2);

                $DCmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">DC</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DCstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DCmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $DCmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#DC#", "", "", "", "", $DCmsg);
            } else {
                $this->InsertItem($strMail, "#DC#", "", "", "", "", '');
            }

            // OPG			
            if ($ITserviceObj[0]['FMI_ORDER_STATUS'] == 3) {

                if ($ITserviceObj[0]['FMI_OPG_FLOW_STATUS'] == NULL) {
                    $OPGstatus = 'Assigned';
                } else if ($ITserviceObj[0]['FMI_OPG_FLOW_STATUS'] == 1) {
                    $OPGstatus = 'Rejected';
                } else if ($ITserviceObj[0]['FMI_OPG_FLOW_STATUS'] == 2) {
                    $OPGstatus = 'Re-assigned';
                } else if ($ITserviceObj[0]['FMI_OPG_FLOW_STATUS'] == 3) {
                    $OPGstatus = 'Accepted';
                }
                $OPGmodifyBy = $ITserviceObj[0]['FMI_OPG_MODIFIED_BY'];
                $OPGmodifyOn = $ITserviceObj[0]['FMI_OPG_MODIFIED_ON'];
                $OPGmodifyOn = substr($OPGmodifyOn, 0, 18) . ' ' . substr($OPGmodifyOn, -2);

                $OPGmsg = "<tr bgcolor=\"#D4FFD4\"><td width=\"15%\" style=\"border:1px solid #cccccc\">OPG</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $OPGstatus . "</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $OPGmodifyOn . "&nbsp;</td><td width=\"15%\" style=\"border:1px solid #cccccc\">" . $OPGmodifyBy . "&nbsp;</td></tr>";

                $this->InsertItem($strMail, "#OPG#", "", "", "", "", $OPGmsg);
            } else {
                $this->InsertItem($strMail, "#OPG#", "", "", "", "", '');
            }
        }

        //return $mime_mail;

        /* $hndl = fopen(ROOTPATH."mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            if (strstr(trim($cc), ",")) {
                $result = explode(',', trim($cc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $cc_result .= $res . "@sifycorp.com,";
                    }
                    $cc_result = rtrim($cc_result, ',');
                }
            } else {
                $cc_result = $cc . "@sifycorp.com";
            }

            $mime_mail->setCc($cc_result);
        }

        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            if (strstr(trim($bcc), ",")) {
                $result = explode(',', trim($bcc));
                if (count($result) > 0) {
                    foreach ($result as $res) {
                        $bcc_result .= $res . "@sifycorp.com,";
                    }
                    $bcc_result = rtrim($bcc_result, ',');
                }
            } else {
                $bcc_result = $bcc . "@sifycorp.com";
            }

            $mime_mail->setBcc($bcc_result);
        }

        //Send mail
        if (isset($to) && "" != trim($to)) {
            if (strstr(trim($to), ",")) {
                $result = explode(',', trim($to));
                for ($i = 0; $i < count($result); $i++) {
                    $toArray[$i] = $result[$i] . "@sifycorp.com";
                }
            } else {
                $toArray = array($to . "@sifycorp.com");
            }
        }
        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray);


        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");

        $obj_email_log = new FUS_MITS_MAILER_LOG();

        $obj_email_log->FMML_TO = str_replace(',', ', ', $to);
        $obj_email_log->FMML_STATUS = $status;
        $obj_email_log->FMML_CREATED_ON = $obj_email_log->sysdate();
        $obj_email_log->FMML_CREATED_BY = $regards;
        $obj_email_log->FMML_CC = str_replace(',', ', ', $cc);
        $obj_email_log->FMML_MODULE_NAME = "POST_ORDER";
        $obj_email_log->MITS_ID = $ITserviceObj[0]['FMI_ORDER_NO'];
        $obj_email_log->FMML_TEAM_NAME = strtoupper($team);
        $obj_email_log->FMML_FLAG = 'N';

        $insert_id = $obj_email_log->Insert();

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php

        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html); */

        if (is_bool($result) === true) {
            $fields = array(
                "FMML_FLAG" => 'Y'
            );

            $resUpdate = $obj_email_log->UpdateRecord($fields, $fields, "FMML_ID='" . $insert_id . "'");
        }
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendStaleMail($to, $from, $subject, $message,$table, $filename = '', $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }
        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_stale_tpl.html");
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        //return $mime_mail;

        /* $hndl = fopen(ROOTPATH . "stale_mail.html", "a+");
          fwrite($hndl, $strMail);
          fclose($hndl); */

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray, 'mail');

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        /* if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html);
          echo $m_result;
         */
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendBwIssueMail($to, $from, $subject, $message, $cc = '', $bcc = '') {
//        echo $to. $from. $subject. $message.  $cc; die;
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);
        $mime_mail->setSubject($subject);

        //Set message body
        $mime_mail->setHtml($message, null, FUSIONPAGE::$imagePath);

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }
        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray, 'mail');

        return true;
    }

    function SendDisconnMail($to, $from, $subject, $message, $table, $filename = '', $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        //exit;
        $regards = "prabu";
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }
        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_disconn_tpl.html");
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "disconn_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray, 'mail');

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        //echo $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendMddosMail($to, $from, $subject, $message,$table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_mddos_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "mddos_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                //for($i=0; $i<count($val); $i++)
                //{  
                if ("" != trim($val['filename'])) {
                    if (file_exists($val['file'])) {
                        $attachment = $mime_mail->getFile($val['file']);
                        $mime_mail->addAttachment($attachment, $val['filename'], $mime_type->getType($val['filename']));
                    } else {
                        echo "Error: File doesn't exist.<br>";
                    }
                }
                //}
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray, 'mail');

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        //if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html);
        //echo "result".$m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendOrdCompletionMail($to, $from, $subject, $message, $table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_order_comp_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "order_completion_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                //for($i=0; $i<count($val); $i++)
                //{  
                if ("" != trim($val['filename'])) {
                    if (file_exists($val['file'])) {
                        $attachment = $mime_mail->getFile($val['file']);
                        $mime_mail->addAttachment($attachment, $val['filename'], $mime_type->getType($val['filename']));
                    } else {
                        echo "Error: File doesn't exist.<br>";
                    }
                }
                //}
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $mime_mail->setReturnPath("alert@sify.net");
        $result = $mime_mail->send($toArray, 'mail');

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        //if($mime_mail->html) $m_result = SendMailByDB($subject,$to,$from,$cc,$mime_mail->html);
        //echo "result".$m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendCpmFacIdMail($to, $from, $subject, $message, $table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {

        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_cpm_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "cpm_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val['filename'])) {
                        if (file_exists($val['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo "result" . $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendOtMail($to, $from, $subject, $message,$table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
       
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_ot.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "ot_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val['filename'])) {
                        if (file_exists($val['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo "result" . $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function SendWelcomeMail($to, $from, $subject, $message, $table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
       
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_ot.html");

        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "disconn_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val['filename'])) {
                        if (file_exists($val['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        //echo "result" . $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }
    
     function SendT2wifiTeam($to, $from, $subject, $message, $table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_ot.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;


        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val['filename'])) {
                        if (file_exists($val['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo "result" . $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

    function Permanent_disconnection($to, $from, $subject, $message, $table, $filename, $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_ot.html");

        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $message);

        if ($dear != null)
           $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{bcc}", "", "", "", "", $bcc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;


        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val['filename'])) {
                        if (file_exists($val['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);

        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo "result" . $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

   function SendNmlMail($to, $from, $subject, $message, $table, $filename = '', $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $regards = "";
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_nml_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "stale_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);


        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
        $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo  $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }
 function SendCrackMail($to, $from, $subject, $message, $table, $filename = '', $cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $regards = "";
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }

        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_crack_tpl.html");

        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);

        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "stale_mail.html", "a+");
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath);

        if ('' != $filename) {
            foreach ($filename as $val) {
                for ($i = 0; $i < count($val); $i++) {
                    if ("" != trim($val[$i]['filename'])) {
                        if (file_exists($val[$i]['file'])) {
                            $attachment = $mime_mail->getFile($val[$i]['file']);
                            $mime_mail->addAttachment($attachment, $val[$i]['filename'], $mime_type->getType($val[$i]['filename']));
                        } else {
                            echo "Error: File doesn't exist.<br>";
                        }
                    }
                }
            }
        }

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);


        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");

        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
        $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        echo  $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }
    function SendMailWlan($to, $from, $subject, $message, $table,$cc = '', $bcc = '', $img = '', $dear = null, $regards = null, $type = null, $team = null) {
        $regards = "";
        $mime_mail = new htmlMimeMail();
        $mime_type = new MimeType();

        //Set source address
        $mime_mail->setFrom($from);

        //Set subject
        $this->InsertItem($subject, "#site_name#", "", "", "", "", "Fusion");
        $mime_mail->setSubject($subject);

        if ('' != $img) {
            $img_FileName = $mime_mail->getFile($img);
            $mime_mail->addHtmlImage($img_FileName, basename($img));
        }
        //Set message body
        $strMail = file_get_contents(ROOTPATH . "classes/email/email_wlan_tpl.html");
        $this->InsertItem($strMail, "{mail_message}", "", "", "", "", $message);  

        if ($dear != null)
            $this->InsertItem($strMail, "{dear}", "", "", "", "", $dear);
        $this->InsertItem($strMail, "{to}", "", "", "", "", $to);  // --- test
        $this->InsertItem($strMail, "{from}", "", "", "", "", $from); // --- test
        $this->InsertItem($strMail, "{cc}", "", "", "", "", $cc); // --- test
        $this->InsertItem($strMail, "{subject}", "", "", "", "", $subject);
        $this->InsertItem($strMail, "{body_mes}", "", "", "", "", $table);
        if ($regards != null)
            $this->InsertItem($strMail, "{regards}", "", "", "", "", $regards);
        //return $mime_mail;

        $hndl = fopen(ROOTPATH . "stale_mail.html", "a+");       
        fwrite($hndl, $strMail);
        fclose($hndl);

        $mime_mail->setHtml($strMail, null, FUSIONPAGE::$imagePath); 

        //Set cc
        if (isset($cc) && "" != trim($cc)) {
            $mime_mail->setCc($cc);
        }
        //Set bcc
        if (isset($bcc) && "" != trim($bcc)) {
            $mime_mail->setBcc($bcc);
        }

        //Send mail
        $toArray = explode(",", trim($to));
        if (0 == count($toArray)) {
            $toArray = array($to);
        }

        $result = $mime_mail->send($toArray);


        // mail log
        $strVal1 = strstr($subject, "][");
        $strVal2 = str_replace("][", " - ", $strVal1);
        $strVal3 = str_replace("]", "", $strVal2);
        $status = substr($strVal3, "2");
        /* ----------------------------------------------------------------------------------------------------------- */
        // FUNCTION IMPLEMENTED IN COMMON FUNCTION CLASS fus_common_function.php
        if ($mime_mail->html)
            $m_result = SendMailByDB($subject, $to, $from, $cc, $mime_mail->html);
        //echo $m_result;
        /* ----------------------------------------------------------------------------------------------------------- */

        return true;
    }

}

//end class Mail
?>