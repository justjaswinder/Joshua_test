<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ActorController extends Controller
{
    public function index()
    {
        $actors = Actor::orderBy('created_at', 'desc')->get();
        return view('actors.index', compact('actors'));
    }

    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), Actor::validationRules());
        
        if ($validator->fails()) {
            
            return redirect()->back()
            ->withErrors($validator)
            ->withInput();
        }
        
        // try {
            $openAiResponse = $this->processWithOpenAI($request->description);
            
            if (!$openAiResponse) {
                return redirect()->back()
                    ->with('error', 'Failed to process description with OpenAI API')
                    ->withInput();
            }

            $actor = Actor::create([
                'email' => $request->email,
                'description' => $request->description,
                'first_name' => $openAiResponse['first_name'] ?? '',
                'last_name' => $openAiResponse['last_name'] ?? '',
                'address' => $openAiResponse['address'] ?? '',
                'height' => $openAiResponse['height'] ?? null,
                'weight' => $openAiResponse['weight'] ?? null,
                'gender' => $openAiResponse['gender'] ?? null,
                'age' => $openAiResponse['age'] ?? null,
            ]);

            return redirect()->route('actors.index')
                ->with('success', 'Actor information submitted successfully!');

        // } catch (\Exception $e) {
        //     return redirect()->back()
        //         ->with('error', 'An error occurred while processing your request: ' . $e->getMessage())
        //         ->withInput();
        // }
    }

    private function processWithOpenAI($description)
    {
        $apiKey = config('services.openai.api_key');
        if (!$apiKey) {
            throw new \Exception('OpenAI API key not configured');
        }

        $prompt = "Extract the following information from this actor description: First Name, Last Name, Address, Height, Weight, Gender, Age. 
        
        Description: {$description}
        
        Please respond with a JSON object containing these fields. If any information is not available, use null for that field. 
        If First Name, Last Name, or Address is missing, return an error message instead.
        
        Required format:
        {
            \"first_name\": \"string or null\",
            \"last_name\": \"string or null\", 
            \"address\": \"string or null\",
            \"height\": \"string or null\",
            \"weight\": \"string or null\",
            \"gender\": \"string or null\",
            \"age\": \"integer or null\"
        }";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 500,
            'temperature' => 0.1,
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }

        $responseData = $response->json();
        $content = $responseData['choices'][0]['message']['content'] ?? '';
        
        // Extract JSON from markdown code blocks if present
        if (preg_match('/```json\s*(\{.*?\})\s*```/s', $content, $matches)) {
            $jsonString = $matches[1];
        } else {
            $jsonString = $content;
        }
        
        $decodedContent = json_decode($jsonString, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response from OpenAI: ' . json_last_error_msg());
        }

        if (empty($decodedContent['first_name']) || empty($decodedContent['last_name']) || empty($decodedContent['address'])) {
            throw new \Exception('Please add first name, last name, and address to your description.');
        }

        return $decodedContent;
    }
}
