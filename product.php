<?php
class Product {
    public $name;
    public $price;
    public $description;
    public $image;
    function __construct($name ){
        $this->name=$name;
    }

    function uploadImage($imagepath){
        $this->image=$imagepath;
    }
    function CalcPrice(){
        return $this->price;
    }
}

class Book extends Product{
    private $publishers=[];
    public $writer;
    public $color;
    public $supplier;
    function setPublisher($pubName){
        $this->publishers[]=$pubName;
        return $pubName;
    }
    function choosePublisher(){
       $key=array_rand($this->publishers, 1);
       return $this->publishers[$key];
    }
    function showAllPublishers(){
            return $this->publishers;
    }
}
class Gift extends Product{
    
    function CalcPrice(){
        $this->price="Free";
        return $this->price;
    }
}
class BabyCar extends Product{
    public $age;
    public $weight;
    private $materials=[];
    private $specialTax;
    function __construct($name,$tax){
        parent::__construct($name);
        $this->specialTax=$tax;
    }
    function setMaterial($material){
        $this->materials[]=$material;
        return $material;
    }
    function displayMaterials(){
       return $this->materials;
    }
    function CalcPrice(){
        
        $finalPrice= $this->price+($this->specialTax * $this->price);
        return $finalPrice;

    }
    function getFinalPrice(){
        $finalPrice=$this->CalcPrice();
        return $finalPrice;
        
    }
}
$img1="upload/Teddy Bear.jpg";
$img2="upload/🎮 Lego Set.jpg";
$img3="upload/Harry Potter and the Philosopher’s Stone.jpg";
$img4= "upload/Harry Potter and the Chamber of Secrets.jpg";
$img5="upload/BabyCar (Baby Stroller).jpg";
$img6="upload/Baby Car Seat.jpg";
$img7="upload/5_d870d3b5-0a2e-492e-b2a6-16283ed09d08.webp";
$img8="upload/gift.webp";
$product1=new Product('Teddy Bear');
$product1->price=150;
$product1->description='Soft teddy bear for kids';
$product1->uploadImage($img1);
// echo $product1->CalcPrice();
// echo "<hr>";
$product2=new Product('Lego Set');
$product2->price=600;
$product2->description='The first book in the Harry Potter series introduces us to Harry, Hogwarts, and the wizarding world.';
$product2->uploadImage($img2);
// echo $product2->CalcPrice();
// echo "<hr>";
$products=[$product1,$product2];
$book1=new Book('Harry Potter and the Philosopher’s Stone');
$book1->price=350;
$book1->writer="J.K. Rowling";
$book1->color="Blue";
$book1->supplier="Book Store Egypt";
$book1->description='In his second year at Hogwarts, Harry faces new dangers as the Chamber of Secrets is opened.';
$book1->setPublisher("Bloomsbury");
$book1->setPublisher("Apress");
$book1->uploadImage($img3);
// echo $book1->CalcPrice();
// echo "<br>";
// echo $book1->choosePublisher();
// echo "<br>";
// echo $book1->showAllPublishers();
// echo "<hr>";
$book2=new Book('Harry Potter and the Chamber of Secrets');
$book2->price=200;
$book2->writer="J.K. Rowling";
$book2->color="Green";
$book2->supplier="Book Store Egypt";
$book2->description='Programming book for beginners';
$book2->setPublisher("O’Reilly");
$book2->setPublisher("Bloomsbury");
$book2->setPublisher("Pearson");
$book2->uploadImage($img4);
// echo $book2->CalcPrice();
// echo "<br>";
// echo $book2->choosePublisher();
// echo "<br>";
// echo $book2->showAllPublishers();
// echo "<hr>";
$books=[$book1,$book2];
$babyCar1=new BabyCar('Baby Stroller',.3);
$babyCar1->price=2500;
$babyCar1->description="Lightweight baby stroller with safety features";
$babyCar1->age=" 3 Years";
$babyCar1->weight="Up to 20kg";
$babyCar1->setMaterial("Aluminum");
$babyCar1->setMaterial("Plastic");
$babyCar1->setMaterial("Fabric");
$babyCar1->uploadImage($img5);
// echo "<br>";
// echo $babyCar1->displayMaterials();
// echo "<br>";
// echo $babyCar1->getFinalPrice();
$babyCar2=new BabyCar('Luxury Baby Car',.8);
$babyCar2->price=4200;
$babyCar2->description="Premium stroller with adjustable seating";
$babyCar2->age="Up to 5 years";
$babyCar2->weight="Up to 25kg";
$babyCar2->setMaterial("Steel");
$babyCar2->setMaterial("Leather");
$babyCar2->setMaterial("Fabric");
$babyCar2->uploadImage($img6);
// echo "<br>";
// echo $babyCar2->displayMaterials();
// echo "<br>";
// echo $babyCar2->getFinalPrice();
$babyCars=[$babyCar1,$babyCar2];
$gift1=new Gift('Arabia Madame');
$gift1->description='Perfume For Woman';
$gift1->uploadImage($img7);
$gift2=new Gift('Toy');
$gift2->description='Soft toy gift box';
$gift2->uploadImage($img8);
$gifts=[$gift1,$gift2];