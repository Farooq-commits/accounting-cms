<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerImport;
use Illuminate\Support\Facades\Storage;


class CustomerImportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = CustomerImport::all();
        return view('customer.customer-files.index', compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('customer.customer-files.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string|max:255',
            // 'type' => 'required|in:Csv,Docs,Excel', 
            'file' => 'required|file|mimes:csv,doc,docx,xls,xlsx,jpeg,png|max:2048', // Add more allowed file types as needed
        ]);
    
        // Store the uploaded file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $path = $file->store('customer_documents', 'public');
    
            // Create a new customer document record
            $document = new CustomerImport([
                'name' => $request->input('name'),
                // 'type' => $request->input('type'),
                'file_name' => $fileName, // Use the original file name
                'file_path' => $path,
            ]);
    
            $document->save();
    
            return redirect()->route('customer-import.create')
                ->with('message', 'File uploaded successfully.');
        }
    
        return redirect()->route('customer-import.create')
            ->with('error', 'Failed to upload the file.');
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
    try {
        $document = CustomerImport::findOrFail($id); // Find the document by ID

        // Delete the file from storage
        Storage::disk('public')->delete($document->file_path);

        // Delete the document record from the database
        $document->delete();

        return redirect()->route('customer-import.index')
            ->with('message', 'Document deleted successfully');
    } catch (\Exception $e) {
        return redirect()->route('customer-import.index')
            ->with('error', 'Failed to delete document');
    }
}

}
