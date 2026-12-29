<?
/*## Core AMI Functions ##*/
function AMgrConnect () {
        $Socket = stream_socket_client("tcp://127.0.0.1:5038", $errno, $errorMessage);
        if ($Socket === false) {
                return false;
        } else {
                fwrite($Socket, "Action: Login\r\n");
                fwrite($Socket, "UserName: admin\r\n");
                fwrite($Socket, "Secret: NSS%Admin\r\n\r\n");
		AMgrPurgeSocket($Socket,"message:",0);
print ("END OF CONNECT\n");
                return $Socket;
        }
}

function AMgrDisconnect ($P_Socket) {
        fwrite($P_Socket, "Action: Logoff\r\n\r\n");
        AMgrPurgeSocket($P_Socket,"message:",0);
print ("END OF DISCONNECT\n");
        fclose($P_Socket);
}

function AMgrPurgeSocket ($P_Socket,$P_Str_Match,$P_Print) {
	$Failsafe=1;
	stream_set_blocking ($P_Socket,FALSE);
        for (;;) {
		$Failsafe++;
                $Junk = fgets($P_Socket);
print "$Junk";
                if (preg_match("/$P_Str_Match/i","end")) {
			if ($Junk == "\r\n") {
				$Junk = fgets($P_Socket);
				break;
			}
		}
                if ($Failsafe > 10000) {
                        break;
                }
                if ($Junk == "\r\n\r\n") {
                        break;  
                }       
                if (preg_match("/$P_Str_Match/i",$Junk)) {
                        $Junk = fgets($P_Socket);
                        break;
		} else if (preg_match("/Response: +error/i",$Junk)) {
			break;
                } else {
                        if ($P_Print) {
                                print "$Junk";
                        }
                }
		usleep(500);
        }
}

function AMgrSIPShowPeer ($P_Ext) {
	

	$Socket = AMgrConnect();

		if ($Socket != false) {
			fwrite($Socket, "Action: SIPshowpeer\r\n");
			fwrite($Socket, "Peer: $P_Ext\r\n\r\n");
			$Failsafe=1;
			$Begin=0;
			for (;;) {
				$Failsafe++;
				$Junk = fgets($Socket);
				if ($Begin) {
					if (preg_match("/voicemailbox *: +([0-9a-z]+@.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Mailbox"] = trim($Parse[1]);
					} else if (preg_match("/callerid *: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Callerid"] = trim($Parse[1]);
					} else if (preg_match("/context *: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Context"] = trim($Parse[1]);
					} else if (preg_match("/Address-IP *: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["IP"] = trim($Parse[1]);
					} else if (preg_match("/Address-Port *: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Port"] = trim($Parse[1]);
					} else if (preg_match("/codecorder *: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Codecs"] = trim($Parse[1]);
					} else if ($Junk == "\r\n") {
						$Junk = fgets($Socket);
						break;
					}
print "FAIL: $Failsafe\n";
				} else if (preg_match("/Response: +error/i",$Junk)) {
					break;
				} else {
					if (preg_match("/response *: +success/i",$Junk)) {
						$Begin = 1;
					}
				}
				if ($Failsafe > 10000) {
					break;
				}
				if ($Junk == "\r\n\r\n") {
					break;
				}
				usleep(500);
			}
		}

	AMgrDisconnect($Socket);

}

?>
