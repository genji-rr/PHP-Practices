<?php

class Person {
    private $name;
    private $dob;

    public function __construct($name, $dob){
        $this->name = $name;
        $this->dob = $dob;
    }

    public function get_name(){
        return $this->name;
    }

    public function get_dob(){
        return $this->dob;
    }

    public function get_age(){
        $today = new DateTime(date('Y-m-d'));
        $dob = new DateTime($this->dob);
        $age = $today->diff($dob);
        return $age->y;
    }
}

function compare_ages($person1, $person2){
    if ($person1->get_age() > $person2->get_age()){
        return $person1->get_name() . ' is older than ' . $person2->get_name() . '.';
    } else if ($person1->get_age() < $person2->get_age()){
        return $person1->get_name() . ' is younger than ' . $person2->get_name() . '.';
    } else {
        return $person1->get_name() . ' and ' . $person2->get_name() . ' are the same age.';
    }
}

$joe = new Person('Joe', '1990-05-15');
$erin = new Person('Erin', '1985-10-30');
$teresa = new Person('Teresa', '2000-01-01');
$louis = new Person('Louis', '1995-07-20');

echo $joe->get_name() . ' is ' . $joe->get_age() . '<br/>';
echo $erin->get_name() . ' is ' . $erin->get_age() . '<br/>';
echo $teresa->get_name() . ' is ' . $teresa->get_age() . '<br/>';
echo $louis->get_name() . ' is ' . $louis->get_age();

echo '<br/>';
echo compare_ages($joe, $erin);
echo '<br/>';
echo compare_ages($teresa, $louis);
echo '<br/>';
echo compare_ages($joe, $teresa);
?>