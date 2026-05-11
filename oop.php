<?php

// class Person{
//     public $name;
//     public $age;

//     public function __construct($name, $age){
//         $this->name = $name;
//         $this->age = $age;
//     }

//     //methods
//     public function greet(){
//         return "Hello, my name is " .$this->name. " and i am " .$this->age ." years old.";
//         exit();
//     }
// }

// $person1 = new Person("Taiwo", 8);
// echo $person1->name;  //Output: Taiwo
// // echo "<br>";
// echo $person1->age;  //Output: 8
// echo "<br>";
// echo $person1->greet();
// echo "<br>";


// $person2 = new Person("Samuel", 14);
// echo $person2->name;  //Output: Samuel
// // echo "<br>";
// echo $person2->age;  //Output: 14
// echo "<br>";
// echo $person2->greet();



// class Car{
//     public $maker;
//     public $model;
//     public $year;

//     public function __construct($maker, $model, $year){
//         $this->maker = $maker;
//         $this->model = $model;
//         $this->year = $year;
//     }

//     //methods
//     // public function cars(){
//     //     return "Hello, the maker of " .$this->maker. " and i am " .$this->model ." years old." .$this->year;
//     //     exit();
//     // }
// }

// $car1 = new Car("Toyota", "supar", 1988);
// echo $car1->cars();


// Encapsulation

class Person{
    private $name;
    private $age;

    public function __construct($name, $age){
        $this->name = $name;
        $this->age = $age;
    }
    //setters and getters
    public function getName(){
        return $this->name;
    }

    public function getAge(){
        if($this->age < 0){
            return 0 ;
        }
        return $this->age;
        
    }
}

// Inheritance
class Car extends Person{
    private $maker;
    private $model;
    private $year;

    public function __construct(string $name, string $age, string $maker, string $model, string $year){
        parent::__construct($name, $age);
        $this->maker = $maker;
        $this->model = $model;
        $this->year = $year;

    }

    public function getDescription(){
        return "This car is a " .$this->year. " " .$this->maker ." " .$this->model .". Bought by " . $this->getName() ;
    }

}

// House class inheriting from Person
class House extends Person{
    private $address;
    private $rooms;
    private $bathrooms;
    private $price;

    public function __construct(string $name, string $age, string $address, int $rooms, int $bathrooms, float $price){
        parent::__construct($name, $age);
        $this->address = $address;
        $this->rooms = $rooms;
        $this->bathrooms = $bathrooms;
        $this->price = $price;
    }

    public function getDescription(){
        return "Owner: " . $this->getName() . " | Address: " . $this->address . " | Rooms: " . $this->rooms . " | Bathrooms: " . $this->bathrooms . " | Price: $" . $this->price;
    }
}

$car = new Car("Taiwo", 10, "Toyota", "Supar", "1988");
echo $car->getDescription();
echo "<br>";

$house = new House("Samuel", 45, "123 Main Street", 4, 2, 250000);
echo $house->getDescription();

?>