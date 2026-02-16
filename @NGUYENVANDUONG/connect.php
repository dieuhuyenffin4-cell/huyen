<?php

$url = 'https://thesieure.com/chargingws/v2';
$partner_id = '5386507461';
$partner_key = '7d2e78e3dd016765753a7e206c3948c0';

function creatSign($partner_key, $params)
{
	$data = array();
	$data['request_id'] = $params['request_id'];
	$data['code'] = $params['code'];
	$data['partner_id'] = $params['partner_id'];
	$data['serial'] = $params['serial'];
	$data['telco'] = $params['telco'];
	$data['command'] = $params['command'];
	ksort($data);
	$sign = $partner_key;
	foreach ($data as $item) {
		$sign .= $item;
	}
	
	//return $sign;

	return md5($sign);
}

?> 