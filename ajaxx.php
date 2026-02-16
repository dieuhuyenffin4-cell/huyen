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

			$type = $_POST['card_type'];
			$amount = $_POST['card_amount'];
			$seri = $_POST['serial'];
			$pin = $_POST['pin'];

			
			$command = 'charging';  // Nap the
			$request_id = rand(100000000, 999999999); /// Order id của bạn, ví dụ này lấy ngẫu nhiên để test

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
            $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            curl_setopt($ch, CURLOPT_REFERER, $actual_link);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            curl_close($ch);

            $obj = json_decode($result);
				
			if ($obj->status == 99) {
                echo json_encode(array('success' =>'Gửi Thẻ Cào Thành Công Vui Lòng Đợi 1-5 Phút Để Hệ Thống Cập Nhật', ));

			} else {	
				echo json_encode(array('error' =>'Thẻ Đã Được Sử Dụng Hoặc Không Đúng Vui Lòng Kiểm Tra Lại', ));
			}