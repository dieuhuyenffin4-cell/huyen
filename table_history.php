<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

function compact_string($string, $length=4, $replace='****') {
    return substr($string, 0, $length) . $replace;
}

function time_ago($seconds) {
    if ($seconds < 60) {
        return "Vừa xong";
    } elseif ($seconds < 3600) {
        return floor($seconds / 60) . " phút trước";
    } else {
        return floor($seconds / 3600) . " giờ trước";
    }
}

$rand_qua = ["3.000","14.000","30.000","50.000","53.000","67.000","80.000","91.000"];
?>

<table class="table table-bordered text-center">
<thead style="background:#f2f2f2;font-weight:bold;">
<tr>
<th>THỜI GIAN</th>
<th>ID GAME</th>
<th>VẬT PHẨM</th>
<th>TRẠNG THÁI</th>
</tr>
</thead>
<tbody>

<?php
for($i = 0; $i < 5; $i++) {

    $seconds_ago = rand(60, 600);
    $id = compact_string(mt_rand(1000,9999));
    $item = $rand_qua[array_rand($rand_qua)];
    $status = rand(0,1);

    if($status == 1){
        $badge = '<span style="background:#28a745;color:#fff;padding:5px 12px;border-radius:20px;font-size:13px;">Thành Công</span>';
    } else {
        $badge = '<span style="background:#6c757d;color:#fff;padding:5px 12px;border-radius:20px;font-size:13px;">Thất Bại</span>';
    }
?>

<tr>
<td style="font-size:14px;"><?php echo time_ago($seconds_ago); ?></td>

<td style="font-size:14px;"><?php echo $id; ?></td>

<td>
<span style="font-weight:700; font-size:15px; color:#333;">
+<?php echo $item; ?>
</span>
<img src="point.png" width="18">
</td>

<td><?php echo $badge; ?></td>
</tr>

<?php } ?>

</tbody>
</table>
