<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AichatController extends Controller
{
    /**
     * Send a message (text or text+image) to OpenRouter AI.
     */
    public function openrouterai($text,$image_url)
    {


       


       $apiKey = env('OPENROUTER_API_KEY');

        

        // Build message content
        $messageContent = [
            [
                'type' => 'text',
                'text' => $text,
            ]
        ];

        if ($image_url) {
            $messageContent[] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => $image_url,
                ]
            ];
        }

        // Payload for OpenRouter API
        $payload = [
            'model' => 'google/gemini-2.5-flash-lite',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $messageContent,
                ]
            ]
        ];

        // Make request to OpenRouter
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => 'https://your-site.com',
            'X-Title' => 'My Chat App',
        ])->post('https://openrouter.ai/api/v1/chat/completions', $payload);

        // Handle failed API request
        if ($response->failed()) {
            return response()->json([
                'error' => 'API request failed',
                'details' => $response->body()
            ], 500);
        }

        // Extract and return assistant response only
        $responseData = $response->json();
  $responseText = '';
$responseImageUrl = null;

if (isset($responseData['choices'][0]['message']['content'])) {
    $contents = $responseData['choices'][0]['message']['content'];

    // If content is a string (text-only response)
    if (is_string($contents)) {
        $responseText = trim($contents);

        // Optional: Check for markdown image and extract it
        if (preg_match('/!

\[.*?\]

\((.*?)\)/', $contents, $matches)) {
            $responseImageUrl = $matches[1];
        }

    // If content is an array (structured response with types)
    } elseif (is_array($contents)) {
        foreach ($contents as $item) {
            if ($item['type'] === 'text') {
                $responseText .= $item['text'] . "\n";
            }

            if ($item['type'] === 'image_url' && isset($item['image_url']['url'])) {
                $responseImageUrl = $item['image_url']['url'];
            }
        }
    }

    return response()->json([
        'data' => [
            'text' => trim($responseText),
            'image_url' => $responseImageUrl
        ]
    ]);
}



        // Fallback if the format is unexpected
        return response()->json([
            'error' => 'Unexpected API response format',
            'raw' => $responseData
        ], 500); 
    }

    // Scaffolded methods
    public function send(Request $request)
    {
        $request->validate([
    'text' => ['required', 'string'],
    'image' => ['nullable', 'image', 'max:2048'],
      ]);

        // 


         if($request->image){
            $image = $request->file('image');
            $imageext = $image->extension();
            $imagename = time().uniqid().'.'.$imageext;
            $image->move(public_path('img'), $imagename);
            $image_url = env('APP_URL').'/img/'.$imagename;
           return  $this->openrouterai($request->text,$image_url);

        }
        $image = null;
        return  $this->openrouterai($request->text,$image);  
    }
  
}
