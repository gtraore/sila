<?php
class ReCaptchaValidator {
    public static function validate($response) {
        $ch = curl_init();
        $secret = RECAPTCHA_SECRET;
        curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "secret=".$secret."&response=".$response);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CAINFO, $_SERVER["DOCUMENT_ROOT"] . "\\cacert.pem");
        $result = curl_exec($ch);
        curl_close ($ch);
        return $result;
    }
}
?>
