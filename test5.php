<?php

include_once ("./GetQueueInfo2.php");

if ($argc > 1) {
        $MAC = $argv[1];
}

/*$Array = AMgrSIPShowPeer("3106");*/
AMgrGetQueueInfo ("acg");
/*AMgrQueuePause("0588");*/
/*AMgrQueueUnpause("0588");*/
/*AMgrGetQueueInfo("diatherix-clientsvc");*/

/*## Core AMI Functions ##*/
function AMgrConnect () {
        $Socket = stream_socket_client("tcp://127.0.0.1:5038", $errno, $errorMessage);
        if ($Socket === false) {
                return false;
        } else {
                fwrite($Socket, "Action: Login\r\n");
                fwrite($Socket, "UserName: admin2\r\n");
                fwrite($Socket, "Secret: NSS%Admin\r\n\r\n");
		AMgrPurgeSocket($Socket,"message:",0);
                return $Socket;
        }
}

function AMgrDisconnect ($P_Socket) {
        fwrite($P_Socket, "Action: Logoff\r\n\r\n");
        AMgrPurgeSocket($P_Socket,"message:",0);
        fclose($P_Socket);
}

function AMgrPurgeSocket ($P_Socket,$P_Str_Match,$P_Print) {
	$Failsafe=1;
	stream_set_blocking ($P_Socket,FALSE);
        for (;;) {
		$Failsafe++;
                $Junk = fgets($P_Socket);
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
	
/*	$Exts = GatherInfo($P_Ext);*/
	$EXTInfoArray = array();

	$Socket = AMgrConnect();
/*	while (list ($Ext, $EXTArray) = each ($Exts)) {*/
		$EXTInfoArray[$P_Ext]["UserAgent"] = "";
		$EXTInfoArray[$P_Ext]["IP"] = "";
		$EXTInfoArray[$P_Ext]["Port"] = "";
		$EXTInfoArray[$P_Ext]["Status"] = "";
		$Begin = 0;

		if ($Socket != false) {
			fwrite($Socket, "Action: PJSIPShowEndpoint\r\n");
			fwrite($Socket, "Endpoint: $P_Ext\r\n\r\n");
/*			fwrite($Socket, "Events: on\r\n\r\n");*/
			$Failsafe=1;
			for (;;) {
				$Failsafe++;
				$Junk = fgets($Socket);
				if ($Begin) {
					if (preg_match("/UserAgent: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$P_Ext]["UserAgent"] = trim($Parse[1]);
					} else if (preg_match("/Status: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$P_Ext]["Status"] = trim($Parse[1]);
					} else if (preg_match("/ViaAddress: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$P_Ext]["IP"] = trim($Parse[1]);
					} else if (preg_match("/ListItems/i",$Junk)) {
						$Junk = fgets($Socket);
						break;
					}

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

/*	}*/
	AMgrDisconnect($Socket);

	return($EXTInfoArray);

}

function AMgrQueuePause ($P_Agent) {
	
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueuePause\r\n");
		fwrite($Socket, "Interface: SIP/$P_Agent\r\n");
		fwrite($Socket, "Paused: 1\r\n\r\n");
		AMgrPurgeSocket($Socket,"end",0);
		AMgrDisconnect($Socket);
	}

}

function AMgrQueueUnpause ($P_Agent) {
	
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueuePause\r\n");
		fwrite($Socket, "Interface: SIP/$P_Agent\r\n");
		fwrite($Socket, "Paused: 0\r\n\r\n");
		AMgrPurgeSocket($Socket,"end",0);
		AMgrDisconnect($Socket);
	}

}

?>
