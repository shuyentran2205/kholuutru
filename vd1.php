<?php
class Student {
    public $id;
    public $name;
    private $phone;
    function setInfo($id,$name,$phone){     //tham số ở ngoài (2)
        $this->id = $id;    //truy xuất đến id, còn $id là tham số ở ngoài truyền vào (1)
        $this->name = $name;
        $this->phone = $phone;
    }

    public getInfo(){
    echo "<hr>" ;
    echo "ID: = {$this->id} <br>"; //bên trong dấu nháy kép, truyền, in nội dung thì phải dùng {xyz} (3)
    echo "Name:= {$this->name} <br>";
    echo "Phone: = {$this->phone} <br>";
    }
}
$o1= new Student; $o1->setInfo('10','Nguyễn Văn A','0909030201'); print_r($o1);
$o1->getInfo(); //in một cách bài bảng hơn (4)
