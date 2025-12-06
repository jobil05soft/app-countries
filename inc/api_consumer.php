<?php

class ApiComsumer
{

    // fields=name,flags,region,subregion,population,area",
    private function api_response($endpoint, $method = 'GET', $fields = [])
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://restcountries.com/v3.1/$endpoint",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                "Accept: */*",
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
            die(0);
        } else {
            return json_decode($response, true);
        }
    }

    // ===============================================================================
    public function get_all_countries()
    {
        $fields = 'name';
        // get all countries data
        $results = $this->api_response("all?fields=$fields");
        $countries = [];
        foreach ($results as $result) {
            $countries[] = $result['name']['common'];
        }
        sort($countries);
        return $countries;
    }


    // ===============================================================================
    public function get_country($country)
    {
        $fields = "name,capital,flags,region,subregion,population,area,currencies,languages,timezones,maps";

        // tratamento de espaço na url
        $country_encoded = rawurlencode($country);

        // return $rawurlencode;
        // get a espefic country
        return $this->api_response("name/$country_encoded?fields=$fields");
    }
}
