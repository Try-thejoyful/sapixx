<?php
// +----------------------------------------------------------------------
// | Error code definitions (English-first)
// +----------------------------------------------------------------------
return [
    200 => 'Success',
    202 => 'Success',
    204 => 'Success',
    302 => 'Redirect',
    401 => 'Unauthorized',
    403 => 'Forbidden',
    404 => 'Not Found',

    // 10001-10999 system errors
    10000 => 'No error',
    10001 => 'System error',
    10002 => 'Missing parameter',
    10003 => 'Missing configuration',
    10004 => 'Content not found',
    10005 => 'Save failed',
    10006 => 'Delete failed',

    // 11001-11999 API auth / app validation
    11001 => 'AppID does not exist or is not connected',
    11002 => 'Missing AppID parameter',
    11003 => 'Missing signature parameter',
    11004 => 'API signature verification failed',
    11005 => 'Application not found or disabled',

    11101 => 'Login information not found',
    11102 => 'Login session expired, please sign in again',
    11103 => 'Signed in on another device',
    11104 => 'User does not exist',
    11105 => 'Incorrect account or password',
];
