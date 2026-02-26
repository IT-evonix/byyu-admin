<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import DB facade

class TapController extends Controller
{
   
   
public function store_customer(Request $request)
{
   
    // Customer data for Tap API
    $customerData = [
        'email' => "marutikadam.evonix@gmail.com",
        'first_name' => "Maruti Kadam",
        'phone' => "9923274675"
    ];


    // Initialize cURL
    $curl = curl_init();

    // Set cURL options
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.tap.company/v2/customers",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($customerData),
        CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer " . env('TAP_API_KEY') . "",
            "Content-Type: application/json"
        ),
    ));

    // Execute cURL request
    $response = curl_exec($curl);
    $err = curl_error($curl);

    // Close cURL
    curl_close($curl);

    // Handle cURL errors
    if ($err) {
        return redirect()->back()->with('error', "cURL Error #: $err");
    } else {
        // Parse response from Tap API
        $customer = json_decode($response, true);


        // Check if customer creation was successful
        if(isset($customer['id'])) {

            try {
                // Insert the new customer into the customers table along with their Tap ID
                // $customerId = DB::table('customers')->insert([
                //     'name' => $validatedData['name'],
                //     'email' => $validatedData['email'],
                //     'phone' => $validatedData['phone'],
                //     'tapcustomer_id' => $customer['id'] // Storing Tap ID in the database
                // ]);
                 echo "<pre>";print_r($customer);exit;


                // Redirect to the add-card route with success message
              //  return redirect()->route('tap.add_card')->with('success', 'Customer added successfully');
            } catch (\Exception $e) {
                // Handle any database errors
                return redirect()->back()->with('error', 'Failed to add customer to database: ' . $e->getMessage());
            }
        } else {
            // Handle Tap API response errors
            return redirect()->back()->with('error', 'Failed to create customer on Tap API');
        }
    }
}





public function store(Request $request)
{
    // Validate the incoming request data
    // $validatedData = $request->validate([
    //     'card_number' => 'required|numeric',
    //     'expiry_month' => 'required|numeric',
    //     'expiry_year' => 'required|numeric',
    //     'cvc' => 'required|numeric',
    // ]);
    // $existingCard = DB::table('cards')
    // ->where('card_number', $validatedData['card_number'])
    // ->where('expiry_month', $validatedData['expiry_month'])
    // ->where('expiry_year', $validatedData['expiry_year'])
    // ->where('cvc', $validatedData['cvc'])
    // ->first();

// If the card details already exist, return an error response
// if ($existingCard) {
//     return response()->json(['error' => 'Card details already exist'], 400);
// }


    // Call the saveCard method to tokenize and store the card
    
    
    $validatedData = [
    'card_number' => "4242424242424242",
    'expiry_month' => "09",
    'expiry_year' => "2025",
    'cvc'=>"123"
    ];
    
    $token = $this->saveCard($validatedData);


   print_r($token);die();
    // If the card tokenization was successful
    if ($token) {
        try {
            // Get the tapcustomer_id from the customers table where id=1
            // $tapCustomerId = DB::table('customers')->where('id', 1)->value('tapcustomer_id');

            // Insert the card details along with the tapcustomer_id into the cards table
            // DB::table('cards')->insert([
            //     'card_number' => $validatedData['card_number'],
            //     'expiry_month' => $validatedData['expiry_month'],
            //     'expiry_year' => $validatedData['expiry_year'],
            //     'cvc' => $validatedData['cvc'],
            //     'customer_id' => $tapCustomerId,
            //     'token'=>$token,
            // ]);

            // Return the token in the API response
            return response()->json(['token' => $token]);
        } catch (\Exception $e) {
            // Handle any database errors
            return response()->json(['error' => 'Failed to store card data: ' . $e->getMessage()], 500);
        }
    } else {
        // If card tokenization failed, return an error response
        return response()->json(['error' => 'Failed to tokenize card data'], 500);
    }
}

    protected function saveCard($cardDetails)
    {
        $customerId = 1; // Example customer ID

        // $tapCustomerId = DB::table('customers')->where('id', 1)->value('tapcustomer_id');


        $cardData = [
            'number' => $cardDetails['card_number'],
            'exp_month' => $cardDetails['expiry_month'],
            'exp_year' => $cardDetails['expiry_year'],
            'cvc' => $cardDetails['cvc']
        ];


        $tokenizationData = array(
        'card' => $cardData,
        'customer' => [
        //'id' => $tapCustomerId // Pass the customer ID directly
        'id' => "cus_TS06A1720240830s2RH0403026" // Pass the customer ID directly
        ]
        );


        // Perform the cURL request to tokenize the card
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.tap.company/v2/tokens",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($tokenizationData),
            CURLOPT_HTTPHEADER => array(
                "authorization: Bearer " . env('TAP_API_KEY') . "", // Replace with your API key
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        // Check for cURL errors
        if ($err) {
            // Handle cURL error
            return response()->json(['error' => "cURL Error #:" . $err], 500);
        } else {
            // Extract the token from the response

            $token = json_decode($response)->id;

            // Store $token securely in your database (you should implement this)

            return $token;
        }
    }



    public function payment(Request $request)
    {
        // Fetch the card from the database
        // $card = DB::table('cards')->where('id', 2)->first();

        // Check if the card exists
        // if ($card) {
            // Retrieve token and customer_id
            // $token = $card->token;
            // $customer_id = $card->customer_id;
            
            $token = "tok_SZbq3324545Q9CY47n2W186";
            $customer_id = "gg";

            // Check if customer_id is available
            if ($customer_id) {
                // Define the payment data
                $payment = [
                    "amount" => 1,
                    "description" => 'Hello please pay and confirm your order. Thanks For made order.',
                    "currency" => "AED",
                    "receipt" => [
                        "email" => true,
                        "sms" => true
                    ],
                    // "customer_id" => $customer_id,
                    "customer"=> [
                        "first_name"=> "maruti",
                        "last_name"=> "kadam",
                        "email"=> "marutikadam.evonix@gmail.com",
                        "phone"=> [
                            "country_code" => 'IN',
                            "number" => "9923274675"
                        ]
                    ],
                    "source" => [
                        "id" => $token
                    ],
                    "redirect" => [
                        "url" => route('tap.callback')
                    ]
                ];

                // Make a POST request to create the charge
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => "https://api.tap.company/v2/charges",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => json_encode($payment),
                    CURLOPT_HTTPHEADER => array(
                        "authorization: Bearer " . env('TAP_API_KEY') . "",
                        "content-type: application/json"
                    ),
                ));

                $response = curl_exec($curl);
                $err = curl_error($curl);

                curl_close($curl);

                $response = json_decode($response);
                // echo "ab";

                // print_r($response);exit;
                // Check for errors
                if ($err) {
                    return response()->json(['error' => "cURL Error #:" . $err], 500);
                } else {
                    return redirect($response->transaction->url);
                }
            } else {
                return response()->json(['error' => 'Customer ID is missing'], 500);
            }
        // } else {
        //     return response()->json(['error' => 'Card not found'], 404);
        // }
    }

    public function callback(Request $request)
    {
        $input = $request->all();


        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.tap.company/v2/charges/".$input['tap_id'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_POSTFIELDS => "{}",
        CURLOPT_HTTPHEADER => array(
                "authorization: Bearer " . env('TAP_API_KEY') . "" // SECRET API KEY
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        $responseTap = json_decode($response);

        if ($responseTap->status == 'CAPTURED') {

            echo 'success','Payment Successfully Made.';
        }

        echo 'Something Went Wrong';
    }
}


