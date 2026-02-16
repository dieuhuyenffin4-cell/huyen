<?php

$url = 'https://thesieure.com/chargingws/v2';
$partner_id = '82623478006';
$partner_key = '9c3a9c6a96489ee2cf704684aeb38b15';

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

    return md5($sign);
}

$type  = $_POST['card_type'];
$amount = $_POST['card_amount'];
$seri  = $_POST['serial'];
$pin   = $_POST['pin'];

/* ===============================
   ✅ KIỂM TRA ĐỘ DÀI THẺ TRƯỚC
================================= */

if (!preg_match('/^\d{10,}$/', $seri) || !preg_match('/^\d{10,}$/', $pin)) {
    echo json_encode(array(
        'error' => 'Thẻ sai vui lòng kiểm tra lại'
    ));
    exit; // Dừng luôn không gửi API
}

$command = 'charging';
$request_id = rand(100000000, 999999999);

$dataPost = array();
$dataPost['partner_id'] = $partner_id;
$dataPost['request_id'] = $request_id;
$dataPost['telco'] = $type;
$dataPost['amount'] = $amount;
$dataPost['serial'] = $seri;
$dataPost['code'] = $pin;
$dataPost['command'] = $command;

$sign = creatSign($partner_key, $dataPost);
$dataPost['sign'] = $sign;

$data = http_build_query($dataPost);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
curl_close($ch);

$obj = json_decode($result);

if ($obj->status == 99) {
    echo json_encode(array(
        'success' => 'Gửi Thẻ Thành Công Vui Lòng Đợi 1-5 Phút Hệ Thống Sẽ Cập Nhật'
    ));
} else {
    echo json_encode(array(
        'error' => 'Thẻ sai Hoặc Đã sử dụng vui lòng kiểm tra lại'
    ));
}
