<html>
    <body>
        <h1>Welcome to my website!</h1>

        <?php
        class person {
            public $name;
            public $age;
            function setName($name){
                $this->name = $name;
            }
            function setAge($age){
                $this->age = $age;
            }
            function getName(){
                return $this->name;
            }
            function getAge(){
                return $this->age;
            }
        }
$Amna = new person();
$age   = new person();
$Amna-> setName( 'Amna');
$age-> setAge('22');

echo $Amna->getName();
echo "<br>";

echo $age->getAge();
        ?>
    </body>
</html>
