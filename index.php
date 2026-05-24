<?php

// USER IP
$ip = $_SERVER['REMOTE_ADDR'];

// USER AGENT
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

// ANDROID + MOBILE DETECTION
$isAndroid = stripos($userAgent, 'Android') !== false;
$isMobile  = preg_match('/Mobile|Android/i', $userAgent);

// COUNTRY DETECTION
$country = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? '';

// BACKUP API
if (empty($country) || $country === 'XX') {

    $api = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}"));
    $country = $api->countryCode ?? 'XX';

}

// BROWSER DETECTION
$isFacebook = stripos($userAgent, 'FBAN') !== false || 
              stripos($userAgent, 'FBAV') !== false;

$isInstagram = stripos($userAgent, 'Instagram') !== false;

$isChrome = stripos($userAgent, 'Chrome') !== false &&
            stripos($userAgent, 'Edg') === false;

// CONDITIONS

// INDIA + ANDROID + MOBILE + FB/INSTA/CHROME
if (
    $country === 'IN' &&
    $isAndroid &&
    $isMobile &&
    ($isFacebook || $isInstagram || $isChrome)
) {

    // OFFER PAGE
    header("Location: offer.php");
    exit;

} else {

    // ALL OTHER USERS
    header("Location: site.php");
    exit;

}

?>
