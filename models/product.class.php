<?php
/**
 *  Clase Entidad:Product
 * 
 * 
 */

class Product{

private int $id;
private string $description;
private float $price;


//constructor
public function __construct(int $id,string $description,float $price) {
        $this->id = $id;
        $this->description = $description;
        $this->setPrice($price); //pasaje de precio y validacion
    }



//Getters

public function getId():int{
return  $this->id;
}

public function getDescription():string{
return $this->description;
}


public function getPrice():float{
return $this->price;
}


//Setters

public function setId(int $id): void
{
        $this->id = $id;
}

public function setDescription(string $description): void
{
				$this->description = $description;
}

//metodo que valida y asigna valores
public function setPrice(float $price): void
{
    //validacion
        if ($price < 0) {
            throw new InvalidArgumentException("El precio no puede ser negativo");
        }
				$this->price = $price;
}
}



?>
