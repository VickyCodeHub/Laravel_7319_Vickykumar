<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class Lab9Controller extends Controller
{
    public function index()
    {
        $sampleText = 'welcome to laravel framework practical';
        $productCount = 3;

        // Laravel String helper examples
        $stringExamples = [
            'Original Text' => $sampleText,
            'Uppercase (Str::upper)' => Str::upper($sampleText),
            'Lowercase (Str::lower)' => Str::lower('LARAVEL FRAMEWORK'),
            'Title Case (Str::title)' => Str::title($sampleText),
            'Slug (Str::slug)' => Str::slug('Laravel Framework Practical'),
            'Limited Text (Str::limit)' => Str::limit($sampleText, 20),
            'Word Limit (Str::words)' => Str::words($sampleText, 3, '...'),
            'Length (Str::length)' => (string) Str::length($sampleText),
        ];

        return view('lab9.index', compact('stringExamples', 'productCount'));
    }

    public function submit(Request $request)
    {
        // Create a named validation message bag: profileForm
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:10', 'max:300'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('lab9.index')
                ->withErrors($validator, 'profileForm')
                ->withInput();
        }

        // Flash message remains available for the next request.
        return redirect()
            ->route('lab9.index')
            ->with('success', 'Your form was submitted successfully!');
    }
}
