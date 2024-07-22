<?php
class Logger {

    public static function logError($message) {
		if (!file_exists('C:\\Collaborator\\Sila\\Log')) {
			mkdir('C:\\Collaborator\\Sila\\Log', 0777, true);
		}
        error_log(date('m/d/Y h:i:s a', time())."|$message"."\n", 3, "C:\\Collaborator\\Sila\\Log\\SilaAPI_errors_".date('d-m-Y', time()).".log");
    }

    public static function logInfo($message) {
		if (!file_exists('C:\\Collaborator\\Sila\\Log')) {
			mkdir('C:\\Collaborator\\Sila\\Log', 0777, true);
		}
        error_log(date('m/d/Y h:i:s a', time())."|$message"."\n", 3, "C:\\Collaborator\\Sila\\Log\\SilaAPI_info_".date('d-m-Y', time()).".log");
    }

    public static function obtenirAdresseIP() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
           $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
}

?>