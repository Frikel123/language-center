<?php

namespace App\Http\Controllers;

use App\Jobs\SendNewsLetterJob;
use App\Models\NewsLetter;
use Illuminate\Http\Request;

class NewsLetterController extends Controller
{

    public function index()
    {
        $newsLetters = NewsLetter::orderBy('created_at', 'desc')->paginate(config('app.max_number_of_pagination'));
        return view('newsLetter.index', compact('newsLetters'));
    }


    public function destroy(Request $request)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:news_letters,id'
        ]);

        $deletedCount = NewsLetter::destroy($validatedData['ids']);



        return response()->json([
            'message' => 'Records deleted successfully',
            'deleted_count' => $deletedCount
        ], 201);
    }


    public function sendEmailsToNewsLetter(Request $request)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:news_letters,id',
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        if (count($validatedData['ids']) === 1) {
            $newsLetter = NewsLetter::find($validatedData['ids'][0]);
            if ($newsLetter) {
                SendNewsLetterJob::dispatch($newsLetter->email, $validatedData['subject'], $validatedData['message']);
                return response()->json([
                    'message' => 'Email is being sent'
                ], 201);
            }
            return response()->json([
                'message' => 'Recipient not found'
            ], 404);
        }

        $newsLetters = NewsLetter::whereIn('id', $validatedData['ids'])->pluck('email');
        foreach ($newsLetters as $email) {
            SendNewsLetterJob::dispatch($email, $validatedData['subject'], $validatedData['message']);
        }

        return response()->json([
            'message' => 'Emails are being sent'
        ], 201);
    }
}
