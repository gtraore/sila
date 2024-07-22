<?php
    include_once '../vendor/firebase/php-jwt/src/BeforeValidException.php';
    include_once '../vendor/firebase/php-jwt/src/ExpiredException.php';
    include_once '../vendor/firebase/php-jwt/src/SignatureInvalidException.php';
    include_once '../vendor/firebase/php-jwt/src/JWT.php';
    use \Firebase\JWT\JWT;

    define('SECRET', 'sila_secret');

    function encodeAccessToken($id, $userId, $userType, $userAccess, $universityId) {
        $result = array();
        $issuedAt = time();
        $expirationTime = $issuedAt + 14400; // jwt valid for 4 hour from the issued time
        $payload = array(
            'id' => $id,
            'userId' => $userId,
            'userAccess' => $userAccess, 
            'userType' => $userType,
            'universityId' => $universityId,
            'issuedAt' => $issuedAt,
            'expirationTime' => $expirationTime
        );
        $result['accessToken'] = JWT::encode($payload, SECRET, 'HS256');
        $result['expirationTime'] = $expirationTime;
        return $result;
    }

    function decodeAccessToken($accessToken) {
        $decoded = JWT::decode($accessToken, SECRET, array('HS256'));
        if (time() > $decoded->expirationTime) {
            throw new Exception('The access token is expired');
        }
        return $decoded;
    }

?>