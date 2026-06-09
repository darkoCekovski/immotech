<?php
return [
    'supported_locales' => [
        'en' => ['name' => 'English',    'native' => 'English',      'country_code' => 'gb'],
        'de' => ['name' => 'German',     'native' => 'Deutsch',       'country_code' => 'de'],
        'mk' => ['name' => 'Macedonian', 'native' => 'Македонски',   'country_code' => 'mk'],
        'sr' => ['name' => 'Serbian',    'native' => 'Srpski',        'country_code' => 'rs'],
        'hr' => ['name' => 'Croatian',   'native' => 'Hrvatski',      'country_code' => 'hr'],
        'sl' => ['name' => 'Slovenian',  'native' => 'Slovenščina',  'country_code' => 'si'],
        'bg' => ['name' => 'Bulgarian',  'native' => 'Български',    'country_code' => 'bg'],
        'el' => ['name' => 'Greek',      'native' => 'Ελληνικά',     'country_code' => 'gr'],
        'sq' => ['name' => 'Albanian',   'native' => 'Shqip',         'country_code' => 'al'],
    ],

    'balkan_countries' => [
        'Macedonia'   => 'Macedonia',
        'Greece'      => 'Greece',
        'Serbia'      => 'Serbia',
        'Croatia'     => 'Croatia',
        'Bulgaria'    => 'Bulgaria',
        'Albania'     => 'Albania',
        'Montenegro'  => 'Montenegro',
        'Slovenia'    => 'Slovenia',
        'Bosnia'      => 'Bosnia & Herzegovina',
    ],

    // country → city → zip
    'cities_by_country' => [
        'Macedonia' => [
            'Skopje'    => '1000', 'Bitola'    => '7000', 'Ohrid'    => '6000',
            'Tetovo'    => '1200', 'Kumanovo'  => '1300', 'Struga'   => '6330',
            'Strumica'  => '2400', 'Veles'     => '1400', 'Gevgelija'=> '1480',
            'Kičevo'    => '6250', 'Gostivar'  => '1230', 'Štip'     => '2000',
        ],
        'Greece' => [
            'Athens'       => '10431', 'Thessaloniki' => '54630', 'Patras'   => '26221',
            'Heraklion'    => '71201', 'Larissa'      => '41223', 'Volos'    => '38221',
            'Rhodes'       => '85100', 'Ioannina'     => '45221', 'Kavala'   => '65403',
            'Chania'       => '73100', 'Nafplio'      => '21100', 'Corfu'    => '49100',
        ],
        'Serbia' => [
            'Belgrade'   => '11000', 'Novi Sad'   => '21000', 'Niš'        => '18000',
            'Kragujevac' => '34000', 'Subotica'   => '24000', 'Zrenjanin'  => '23000',
            'Pančevo'    => '26000', 'Čačak'      => '32000', 'Novi Pazar' => '36300',
            'Kruševac'   => '37000', 'Vranje'     => '17500', 'Šabac'      => '15000',
        ],
        'Croatia' => [
            'Zagreb'    => '10000', 'Split'     => '21000', 'Rijeka'    => '51000',
            'Osijek'    => '31000', 'Zadar'     => '23000', 'Pula'      => '52100',
            'Dubrovnik' => '20000', 'Varaždin'  => '42000', 'Šibenik'   => '22000',
            'Karlovac'  => '47000', 'Rovinj'    => '52210', 'Makarska'  => '21300',
        ],
        'Bulgaria' => [
            'Sofia'        => '1000', 'Plovdiv'     => '4000', 'Varna'       => '9000',
            'Burgas'       => '8000', 'Ruse'        => '7000', 'Stara Zagora'=> '6000',
            'Pleven'       => '5800', 'Sliven'      => '8800', 'Dobrich'     => '9300',
            'Shumen'       => '9700', 'Blagoevgrad' => '2700', 'Sunny Beach' => '8240',
        ],
        'Albania' => [
            'Tirana'   => '1001', 'Durrës'   => '2001', 'Vlorë'    => '9401',
            'Shkodër'  => '4001', 'Fier'     => '9301', 'Korçë'    => '7001',
            'Berat'    => '5001', 'Sarandë'  => '9701', 'Pogradec' => '7201',
            'Lushnjë'  => '9001', 'Gjirokastër' => '6001', 'Kavajë' => '2201',
        ],
        'Montenegro' => [
            'Podgorica'   => '81000', 'Nikšić'       => '81400', 'Herceg Novi' => '85340',
            'Bar'         => '85000', 'Budva'         => '85310', 'Cetinje'     => '81250',
            'Bijelo Polje'=> '84000', 'Ulcinj'        => '85360', 'Tivat'       => '85320',
            'Kotor'       => '85330', 'Berane'        => '84300', 'Pljevlja'    => '84210',
        ],
        'Slovenia' => [
            'Ljubljana' => '1000', 'Maribor'    => '2000', 'Celje'      => '3000',
            'Kranj'     => '4000', 'Velenje'    => '3320', 'Koper'      => '6000',
            'Novo Mesto'=> '8000', 'Ptuj'       => '2250', 'Trbovlje'   => '1420',
            'Kamnik'    => '1241', 'Murska Sobota' => '9000', 'Nova Gorica' => '5000',
        ],
        'Bosnia' => [
            'Sarajevo'   => '71000', 'Banja Luka' => '78000', 'Mostar'   => '88000',
            'Tuzla'      => '75000', 'Zenica'     => '72000', 'Bijeljina'=> '76300',
            'Brčko'      => '76100', 'Cazin'      => '77220', 'Bihać'    => '77000',
            'Trebinje'   => '89101', 'Doboj'      => '74000', 'Konjic'   => '88400',
        ],
    ],

    'property_types' => ['apartment','house','villa','studio','commercial','land','office','warehouse'],
    'listing_types'  => ['sale','rental','purchase_request'],
    'energy_classes' => ['A','B','C','D','E','F','G'],
    'conditions'     => ['excellent','good','fair','needs_renovation'],
    'currencies'     => ['EUR','USD','GBP','CHF','MKD','RSD','HRK','BGN','ALL'],
    'default_currency' => 'EUR',
    'per_page' => 12,
    'features' => ['pool','garden','terrace','balcony','elevator','garage','cellar','furnished','sea_view','alarm','air_conditioning','heating'],
];