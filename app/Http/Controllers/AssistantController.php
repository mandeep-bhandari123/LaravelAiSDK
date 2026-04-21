<?php

namespace App\Http\Controllers;

use App\Ai\Agents\PersonalAssistant;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    //1. Validating Request
    public function chat(Request $request){
      $request -> validate(
        ['message'=>'required|string|max:1000']
      );

      // Run the agent
      $response  = (new PersonalAssistant)->prompt($request->message);

      return response()->json([
        'reply' => $response->text,
      ]);

    }
}
