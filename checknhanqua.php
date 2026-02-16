<?php

$id = $_POST['idgamess'];

if(empty($id)){

    echo json_encode(array('error' => "ID Game: Kh\u00f4ng H\u1ee3p L\u1ec7", ));
}else{
    echo json_encode(array('error' => "ID $id Cần Nạp Thêm Ít Nhất 100.000d Để Nhận Quà", ));
   

}