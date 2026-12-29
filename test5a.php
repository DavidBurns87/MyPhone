<?php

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
        
function AMgrGetQueueInfo ($P_Queue) {
                
        $AgentCNT = 0;
        $Info = array();
                
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueueStatus\r\n");
		fwrite($Socket, "Queue: $P_Queue\r\n\r\n");
               
		$Failsafe = 1; 
		for (;;) {
			$Failsafe++;
			$Junk = fgets($Socket);

			if (preg_match("/event: +queueparams/i",$Junk)) {
				for (;;) {
					if (preg_match("/calls: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["inqueue"] = $Parse[1];
					} elseif (preg_match("/holdtime: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["holdtime"] = $Parse[1];
					} elseif (preg_match("/completed: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["completed"] = $Parse[1];
					} elseif (preg_match("/abandoned: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["abandoned"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queuemember/i",$Junk)) {
				for (;;) {
					if (preg_match("/name: +PJSIP\/([0-9]+)/i",$Junk,$Parse)) {
						$AgentNumber = $Parse[1];
					} elseif (preg_match("/callstaken: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["agent$AgentNumber"]["calls"] = $Parse[1];
					} elseif (preg_match("/incall: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["agent$AgentNumber"]["status"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queueentry/i",$Junk)) {
				for (;;) {
					if (preg_match("/position: +([0-9]+)/i",$Junk,$Parse)) {
						$Position = $Parse[1];
					} elseif (preg_match("/calleridnum: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridnum"] = trim(substr($Parse[1],-10));
					} elseif (preg_match("/calleridname: +([^$]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridname"] = trim(preg_replace("/^[^-]+-/i","",$Parse[1]));
					} elseif (preg_match("/wait: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["wait"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/Event: QueueStatusComplete/i",$Junk)) {
				break;
			}
			if ($Failsafe > 10000) {
				break;
			}
			usleep(500);
		}
		AMgrDisconnect($Socket);

		$Info["general"]["agentcnt"] = "Number of agents currently logged in to queue::".$AgentCNT;

		foreach ($Info as $Item => $InfoArray) {
			if ($Item == "general") {
				print "inqueue: ".$InfoArray["inqueue"]."\n";
				print "holdtime: ".$InfoArray["holdtime"]."\n";
				print "completed: ".$InfoArray["completed"]."\n";
				print "abandoned: ".$InfoArray["abandoned"]."\n";
			} elseif (preg_match("/agent/i",$Item)) {
				$Agent = preg_replace("/agent/i","",$Item);
				if ($InfoArray["status"] == 1) {
					$Status = "on call";
				} else {
					$Status = "idle";
				}
				print "agent ".$Agent."(".$Status.") answered: ".$InfoArray["calls"]." calls\n";
			} elseif (preg_match("/caller/i",$Item)) {
				$Position = preg_replace("/caller/i","",$Item);
				print "Caller: ".$InfoArray["calleridname"]."<".$InfoArray["calleridnum"]."> in queue position: ".$Position." for ".$InfoArray["wait"]."s \n";
			}
		}
	}

        return($Info);
}

?>
