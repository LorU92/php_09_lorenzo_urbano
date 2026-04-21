<?php

// CLASSE CONTINENT
class Continent{

    // attributi pubblici
    public $nameContinent;

    // costruttore
    public function __construct($_nameContinent){
        $this->nameContinent = $_nameContinent;
    }

}

    // CLASSE COUNTRY   
    class Country extends Continent{

        // attributi pubblici
        public $nameCountry;

        // costruttore
        public function __construct($_nameContinent, $_nameCountry){
            parent::__construct($_nameContinent);
            $this->nameCountry = $_nameCountry;
        }
    }

        // CLASSE REGION
            class Region extends Country{

                // attributi pubblici
                public $nameRegion;

                // costruttore
                public function __construct($_nameContinent, $_nameCountry, $_nameRegion){
                    parent::__construct($_nameContinent, $_nameCountry);
                    $this->nameRegion = $_nameRegion;
                }
        }

            // CLASSE PROVINCE
                class Province extends Region{

                    // attributi pubblici
                    public $nameProvince;

                    // costruttore
                    public function __construct($_nameContinent, $_nameCountry, $_nameRegion, $_nameProvince){
                        parent::__construct($_nameContinent, $_nameCountry, $_nameRegion);
                        $this->nameProvince = $_nameProvince;
                    }
            }
      
                // CLASSE CITY
                    class City extends Province{

                        // attributi pubblici
                        public $nameCity;

                        // costruttore
                        public function __construct($_nameContinent, $_nameCountry, $_nameRegion, $_nameProvince, $_nameCity){
                            parent::__construct($_nameContinent, $_nameCountry, $_nameRegion, $_nameProvince);
                            $this->nameCity = $_nameCity;
                        }
                }
      
                    // CLASSE STREET
                        class Street extends City{

                            // attributi pubblici
                            public $nameStreet;

                            // costruttore
                            public function __construct($_nameContinent, $_nameCountry, $_nameRegion, $_nameProvince, $_nameCity, $_nameStreet){
                                parent::__construct($_nameContinent, $_nameCountry, $_nameRegion, $_nameProvince, $_nameCity);
                                $this->nameStreet = $_nameStreet;
                            }

                            // metodo
                            public function getMtCurrentLocation(){
                                echo "Mi trovo in $this->nameContinent, $this->nameCountry, $this->nameRegion, $this->nameProvince, $this->nameCity, $this->nameStreet. \n";
                            }
                    }


// ISTANZA  
$myLocation = new Street("Europa", "Italia", "Puglia", "BA", "Bari", "Strada San Giorgio Martire 2D");
$myLocation->getMtCurrentLocation();


?>